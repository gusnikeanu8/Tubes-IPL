const syncReportExportHref = (exportLink, params) => {
    if (!exportLink) return;
    const baseHref = exportLink.dataset.baseHref || exportLink.getAttribute('href') || '#';
    const url = new URL(baseHref, window.location.origin);

    Object.entries(params).forEach(([key, value]) => {
        if (value && value !== 'all') {
            url.searchParams.set(key, value);
        } else {
            url.searchParams.delete(key);
        }
    });

    exportLink.setAttribute('href', url.pathname + url.search);
};

const initHistoriPage = () => {
    const page = document.querySelector('[data-histori-page]');
    if (!page) {
        return;
    }

    const searchInput = page.querySelector('[data-report-search]');
    const periodeSelect = page.querySelector('[data-report-periode]');
    const statusSelect = page.querySelector('[data-report-status]');
    const bankSelect = page.querySelector('[data-report-bank]');
    const dateFrom = page.querySelector('[data-report-from]');
    const dateTo = page.querySelector('[data-report-to]');
    const resetBtn = page.querySelector('[data-report-reset]');
    const countLabel = page.querySelector('[data-report-count]');
    const exportLink = page.querySelector('[data-report-export-xlsx]');
    const rows = page.querySelectorAll('[data-report-row]');
    const emptyRow = page.querySelector('[data-report-empty]');
    const printBtn = page.querySelector('[data-print-report]');

    const applyFilter = () => {
        const keyword = (searchInput?.value || '').trim().toLowerCase();
        const periode = (periodeSelect?.value || 'all').toLowerCase();
        const status = (statusSelect?.value || 'all').toLowerCase();
        const bank = (bankSelect?.value || 'all').toLowerCase();
        const from = dateFrom?.value || '';
        const to = dateTo?.value || '';
        let visible = 0;

        rows.forEach((row) => {
            const textOk = !keyword || (row.dataset.searchText || '').toLowerCase().includes(keyword);
            const periodeOk = periode === 'all' || (row.dataset.periode || '').toLowerCase() === periode;
            const statusOk = status === 'all' || (row.dataset.status || '').toLowerCase() === status;
            const bankOk = bank === 'all' || (row.dataset.bank || '').toLowerCase() === bank;
            const rowDate = row.dataset.date || '';
            const fromOk = !from || rowDate >= from;
            const toOk = !to || rowDate <= to;

            const show = textOk && periodeOk && statusOk && bankOk && fromOk && toOk;
            row.classList.toggle('d-none', !show);
            if (show) visible += 1;
        });

        if (emptyRow) {
            emptyRow.classList.toggle('d-none', visible > 0);
        }
        if (countLabel) {
            countLabel.textContent = `Menampilkan ${visible} dari ${rows.length} data`;
        }

        syncReportExportHref(exportLink, {
            periode: periodeSelect?.value || 'all',
            status: statusSelect?.value || 'all',
            bank: bankSelect?.value || 'all',
        });
    };

    [searchInput, periodeSelect, statusSelect, bankSelect, dateFrom, dateTo].forEach((el) => {
        el?.addEventListener('input', applyFilter);
        el?.addEventListener('change', applyFilter);
    });

    resetBtn?.addEventListener('click', () => {
        if (searchInput) searchInput.value = '';
        if (periodeSelect) periodeSelect.value = 'all';
        if (statusSelect) statusSelect.value = 'all';
        if (bankSelect) bankSelect.value = 'all';
        if (dateFrom) dateFrom.value = '';
        if (dateTo) dateTo.value = '';
        applyFilter();
    });

    printBtn?.addEventListener('click', () => window.print());
    applyFilter();
};

const initReceiptModal = () => {
    const modal = document.querySelector('[data-receipt-modal]');
    const triggers = document.querySelectorAll('[data-receipt-open]');
    if (!modal || triggers.length === 0) return;

    const closeButtons = modal.querySelectorAll('[data-receipt-close]');
    const fields = {
        periode: modal.querySelector('[data-receipt-periode]'),
        date: modal.querySelector('[data-receipt-date]'),
        ekspor: modal.querySelector('[data-receipt-ekspor]'),
        nama: modal.querySelector('[data-receipt-nama]'),
        nip: modal.querySelector('[data-receipt-nip]'),
        bank: modal.querySelector('[data-receipt-bank]'),
        rek: modal.querySelector('[data-receipt-rek]'),
        petugas: modal.querySelector('[data-receipt-petugas]'),
        status: modal.querySelector('[data-receipt-status]'),
        jumlah: modal.querySelector('[data-receipt-jumlah]'),
    };

    const closeModal = () => modal.classList.add('d-none');

    triggers.forEach((btn) => {
        btn.addEventListener('click', () => {
            const row = btn.closest('[data-report-row]');
            if (!row) return;

            if (fields.periode) fields.periode.textContent = row.dataset.periode || '-';
            if (fields.date) fields.date.textContent = row.dataset.dateLabel || '-';
            if (fields.ekspor) fields.ekspor.textContent = row.dataset.eksporLabel || '-';
            if (fields.nama) fields.nama.textContent = row.dataset.nama || '-';
            if (fields.nip) fields.nip.textContent = row.dataset.nip || '-';
            if (fields.bank) fields.bank.textContent = row.dataset.bank || '-';
            if (fields.rek) fields.rek.textContent = row.dataset.rek || '-';
            if (fields.petugas) fields.petugas.textContent = row.dataset.petugas || '-';
            if (fields.status) fields.status.textContent = row.dataset.statusLabel || '-';
            if (fields.jumlah) fields.jumlah.textContent = row.dataset.jumlahFmt || '-';

            modal.classList.remove('d-none');
        });
    });

    closeButtons.forEach((btn) => btn.addEventListener('click', closeModal));
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('d-none')) {
            closeModal();
        }
    });
};

export const initHistori = () => {
    initHistoriPage();
    initReceiptModal();
};
