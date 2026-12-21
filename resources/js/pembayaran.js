const formatRupiah = (amount) => {
    const num = Number(amount) || 0;
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(num));
};

const syncExportHref = (exportLink, params) => {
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

const initPembayaranList = () => {
    const root = document.querySelector('[data-pembayaran-list]');
    if (!root) {
        return;
    }

    const searchInput = root.querySelector('[data-pay-list-search]');
    const periodeSelect = root.querySelector('[data-pay-list-periode]');
    const statusSelect = root.querySelector('[data-pay-list-status]');
    const resetBtn = root.querySelector('[data-pay-list-reset]');
    const countEl = root.querySelector('[data-pay-list-count]');
    const exportLink = root.querySelector('[data-pay-export-xlsx]');
    const rows = root.querySelectorAll('[data-pay-list-row]');
    const emptyRow = root.querySelector('[data-pay-list-empty]');

    const applyFilter = () => {
        const keyword = (searchInput?.value || '').trim().toLowerCase();
        const periode = (periodeSelect?.value || 'all').toLowerCase();
        const status = (statusSelect?.value || 'all').toLowerCase();
        let visible = 0;

        rows.forEach((row) => {
            const textOk = !keyword || (row.dataset.searchText || '').toLowerCase().includes(keyword);
            const periodeOk = periode === 'all' || (row.dataset.periode || '').toLowerCase() === periode;
            const statusOk = status === 'all' || (row.dataset.status || '').toLowerCase() === status;
            const show = textOk && periodeOk && statusOk;

            row.classList.toggle('d-none', !show);
            if (show) visible += 1;
        });

        if (emptyRow) emptyRow.classList.toggle('d-none', visible > 0);
        if (countEl) countEl.textContent = `Menampilkan ${visible} dari ${rows.length} data`;

        syncExportHref(exportLink, {
            periode: periodeSelect?.value || 'all',
            status: statusSelect?.value || 'all',
        });
    };

    [searchInput, periodeSelect, statusSelect].forEach((el) => {
        el?.addEventListener('input', applyFilter);
        el?.addEventListener('change', applyFilter);
    });

    resetBtn?.addEventListener('click', () => {
        if (searchInput) searchInput.value = '';
        if (periodeSelect) periodeSelect.value = 'all';
        if (statusSelect) statusSelect.value = 'all';
        applyFilter();
    });

    applyFilter();
};

const initBuatPembayaran = () => {
    const page = document.querySelector('[data-buat-pembayaran-page]');
    if (!page) {
        return;
    }

    const selectEl = page.querySelector('[data-create-select]');
    const hiddenCalcId = page.querySelector('[data-create-id-perhitungan]');
    const infoRek = page.querySelector('[data-create-rekening]');
    const infoUp = page.querySelector('[data-create-up]');
    const infoUpmk = page.querySelector('[data-create-upmk]');
    const inputJumlah = page.querySelector('[data-create-jumlah]');
    const useTotalBtn = page.querySelector('[data-create-use-total]');

    let currentTotal = 0;

    const syncFromOption = (overwriteFields = true) => {
        if (!selectEl) return;
        const opt = selectEl.options[selectEl.selectedIndex];
        if (!opt || !opt.value) return;

        currentTotal = Number(opt.dataset.total || 0);
        if (hiddenCalcId) hiddenCalcId.value = opt.dataset.idPerhitungan || '';
        if (infoRek) {
            infoRek.textContent = `${opt.dataset.bank || '-'} · ${opt.dataset.rek || '-'} (${opt.dataset.pemilik || '-'})`;
        }
        if (infoUp) infoUp.textContent = formatRupiah(opt.dataset.up || 0);
        if (infoUpmk) infoUpmk.textContent = formatRupiah(opt.dataset.upmk || 0);
        if (inputJumlah && (overwriteFields || !inputJumlah.value)) {
            inputJumlah.value = currentTotal;
        }
    };

    if (selectEl) {
        selectEl.addEventListener('change', () => syncFromOption(true));
        syncFromOption(false);
    }

    useTotalBtn?.addEventListener('click', () => {
        if (inputJumlah) inputJumlah.value = currentTotal;
    });
};

export const initPembayaran = () => {
    initPembayaranList();
    initBuatPembayaran();
};
