(() => {
    const form=document.getElementById('wa-form');
    if(!form) return;
    const status=document.getElementById('wa-status'), result=document.getElementById('wa-result'), qr=document.getElementById('wa-qr'), link=document.getElementById('wa-link');
    form.addEventListener('submit',event=>{
        event.preventDefault();
        const raw=document.getElementById('wa-phone').value.trim(), phone=raw.replace(/[+()\s-]/g,'');
        if(!/^[+()\d\s-]+$/.test(raw) || !/^[1-9]\d{6,14}$/.test(phone)) { status.textContent='Enter 7–15 digits including the country code, without a domestic leading zero.'; return; }
        if(typeof QRCode==='undefined') { status.textContent='The QR library could not load. Please refresh or try again later.'; return; }
        const message=document.getElementById('wa-message').value.trim();
        const destination='https://wa.me/'+phone+(message?'?text='+encodeURIComponent(message):'');
        try {
            qr.replaceChildren();
            new QRCode(qr,{text:destination,width:280,height:280,colorDark:'#111111',colorLight:'#ffffff',correctLevel:QRCode.CorrectLevel.M});
            link.value=destination; document.getElementById('wa-open').href=destination;
            result.hidden=false; status.textContent='Ready. Test the chat link and scan the code before printing.';
        } catch(error) { result.hidden=true; status.textContent='Unable to create this QR code. Try a shorter message.'; }
    });
    document.getElementById('wa-copy').addEventListener('click',async()=>{
        try { await navigator.clipboard.writeText(link.value); status.textContent='Chat link copied.'; }
        catch(error) { link.select(); status.textContent='Select and copy the chat link manually.'; }
    });
    document.getElementById('wa-download').addEventListener('click',()=>{
        const canvas=qr.querySelector('canvas');
        if(!canvas) { status.textContent='Create a QR code first.'; return; }
        const output=document.createElement('canvas'); output.width=output.height=312;
        const ctx=output.getContext('2d'); ctx.fillStyle='#fff'; ctx.fillRect(0,0,312,312); ctx.drawImage(canvas,16,16);
        const download=document.createElement('a'); download.download='tinyurls-whatsapp-qr.png'; download.href=output.toDataURL('image/png'); download.click();
    });
})();
