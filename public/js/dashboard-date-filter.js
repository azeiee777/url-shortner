(() => {
    document.querySelectorAll('.dashboard-date-filter').forEach(form => {
        const period = form.querySelector('[name="period"]');
        const start = form.querySelector('[name="start_date"]');
        const end = form.querySelector('[name="end_date"]');
        if (!period || !start || !end) return;
        function sync() {
            start.required = end.required = period.value === 'custom';
            end.min = start.value;
        }
        [start, end].forEach(input => input.addEventListener('change', () => {
            period.value = 'custom';
            sync();
        }));
        period.addEventListener('change', () => {
            if (period.value !== 'custom') {
                const option = period.selectedOptions[0];
                start.value = option.dataset.start || '';
                end.value = start.value ? option.dataset.end : '';
            }
            sync();
            if (period.value !== 'custom') form.requestSubmit();
        });
        sync();
    });
})();
