(() => {
    const root = document.querySelector('.aa');
    if (!root) return;
    root.querySelectorAll('[data-explorer]').forEach(explorer => {
        const rows = [...explorer.querySelectorAll('[data-row]')];
        const body = explorer.querySelector('tbody');
        const search = explorer.querySelector('[data-search]');
        const sort = explorer.querySelector('[data-sort]');
        const size = Number(explorer.dataset.pageSize);
        const prev = explorer.querySelector('[data-prev]'), next = explorer.querySelector('[data-next]');
        let page = 1;
        function render() {
            const term = search.value.trim().toLocaleLowerCase();
            const matches = rows.filter(row => row.dataset.name.includes(term)).sort((a,b) => {
                const alpha = a.dataset.name.localeCompare(b.dataset.name);
                if (sort.value === 'name') return alpha;
                return (Number(a.dataset.count) - Number(b.dataset.count)) * (sort.value === 'count-asc' ? 1 : -1) || alpha;
            });
            const pages = Math.max(1, Math.ceil(matches.length / size));
            page = Math.min(page, pages);
            rows.forEach(row => { row.hidden = true; });
            matches.slice((page-1)*size,page*size).forEach(row => { body.appendChild(row); row.hidden = false; });
            explorer.querySelector('[data-empty]').hidden = matches.length > 0;
            explorer.querySelector('[data-status]').textContent = matches.length ? `${(page-1)*size+1}–${Math.min(page*size,matches.length)} of ${matches.length} ${explorer.dataset.kind}` : `0 ${explorer.dataset.kind}`;
            explorer.querySelector('[data-page]').textContent = `${page} / ${pages}`;
            prev.disabled = page === 1; next.disabled = page === pages;
        }
        search.addEventListener('input', () => { page=1; render(); });
        sort.addEventListener('change', () => { page=1; render(); });
        prev.addEventListener('click', () => { page--; render(); });
        next.addEventListener('click', () => { page++; render(); });
        explorer.querySelector('[data-pager]').hidden = false;
        render();
    });
    const tabs = [...root.querySelectorAll('[role=tab]')];
    function select(tab) {
        tabs.forEach(item => {
            const active = item === tab;
            item.setAttribute('aria-selected',String(active)); item.tabIndex=active?0:-1;
            document.getElementById(item.getAttribute('aria-controls')).hidden = !active;
        });
    }
    tabs.forEach((tab,index) => {
        tab.addEventListener('click',()=>select(tab));
        tab.addEventListener('keydown',event=>{
            let next;
            if(event.key==='ArrowRight') next=(index+1)%tabs.length;
            if(event.key==='ArrowLeft') next=(index+tabs.length-1)%tabs.length;
            if(event.key==='Home') next=0;
            if(event.key==='End') next=tabs.length-1;
            if(next!==undefined) { event.preventDefault(); select(tabs[next]); tabs[next].focus(); }
        });
    });
    if(tabs.length) select(tabs[0]);
    const canvas=document.getElementById('adminTrafficChart');
    if(!canvas) return;
    if(typeof Chart==='undefined') { canvas.hidden=true; document.getElementById('aa-chart-fallback').hidden=false; return; }
    const series=JSON.parse(canvas.dataset.series);
    // The reporting range and daily table retain the year; compact axis labels fit phones.
    series.labels=series.labels.map(date=>date.slice(0,6));
    const ctx=canvas.getContext('2d'), gradient=ctx.createLinearGradient(0,0,0,270);
    gradient.addColorStop(0,'rgba(137,102,209,.19)'); gradient.addColorStop(1,'rgba(137,102,209,0)');
    new Chart(ctx,{type:'line',data:{labels:series.labels,datasets:[{label:'Clicks',data:series.counts,borderColor:'#8966d1',backgroundColor:gradient,fill:true,borderWidth:2,tension:.2,pointRadius:series.labels.length>31?0:2,pointHoverRadius:5,pointBackgroundColor:'#fff'}]},options:{responsive:true,maintainAspectRatio:false,animation:!window.matchMedia('(prefers-reduced-motion: reduce)').matches,interaction:{intersect:false,mode:'index'},plugins:{legend:{display:false},tooltip:{backgroundColor:'#2c233e',padding:12,displayColors:false}},scales:{y:{beginAtZero:true,border:{display:false},grid:{color:'#f0edf5'},ticks:{precision:0,maxTicksLimit:5,color:'#9a91a6',font:{size:10}}},x:{border:{display:false},grid:{display:false},ticks:{maxTicksLimit:7,maxRotation:0,color:'#9a91a6',font:{size:10}}}}}});
})();
