const formatRupiah = (amount) => {
    const num = Number(amount) || 0;
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(num));
};

// Sesuai PRD §7.1: sisa 0-5 bulan dibulatkan ke bawah, sisa 6-11 bulan dibulatkan ke atas.
const roundYearsFromMonths = (totalMonths) => {
    const months = Math.max(0, Number(totalMonths) || 0);
    const fullYears = Math.floor(months / 12);
    const remainingMonths = months % 12;
    return remainingMonths >= 6 ? fullYears + 1 : fullYears;
};

const diffMonthsInclusive = (startStr, endStr) => {
    if (!startStr || !endStr) return null;
    const start = new Date(startStr);
    const end = new Date(endStr);
    if (Number.isNaN(start.getTime()) || Number.isNaN(end.getTime()) || end < start) {
        return null;
    }
    return (end.getFullYear() - start.getFullYear()) * 12 + (end.getMonth() - start.getMonth());
};

// Sesuai PRD §7.3: pencarian aturan memakai (masa_kerja_bulat * 12) dan cek masa berlaku [mulai, sampai].
const findRuleForRoundedMonths = (rules, roundedMonths, calcDate) => {
    const activeRules = rules.filter((r) => {
        if (!calcDate) return true;
        const afterStart = !r.mulai || calcDate >= r.mulai;
        const beforeEnd = !r.sampai || calcDate <= r.sampai;
        return afterStart && beforeEnd;
    });

    return activeRules.find((r) => {
        const minOk = roundedMonths >= Number(r.min_bulan);
        const maxOk = r.max_bulan === null || r.max_bulan === '' || roundedMonths < Number(r.max_bulan);
        return minOk && maxOk;
    }) || null;
};

const initPerhitunganCalculator = () => {
    const wrapper = document.querySelector('[data-perhitungan-page]');
    if (!wrapper) {
        return;
    }

    const selectNip = wrapper.querySelector('[data-calc-select]');
    const inputIdGaji = wrapper.querySelector('[data-calc-id-gaji]');
    const inputJabatan = wrapper.querySelector('[data-calc-jabatan]');
    const inputPokok = wrapper.querySelector('[data-calc-pokok]');
    const inputTunjangan = wrapper.querySelector('[data-calc-tunjangan]');
    const inputTotalUpah = wrapper.querySelector('[data-calc-total-upah]');
    const inputTglMasuk = wrapper.querySelector('[data-calc-tgl-masuk]');
    const inputTglPensiun = wrapper.querySelector('[data-calc-tgl-pensiun]');
    const inputTanggal = wrapper.querySelector('[data-calc-tanggal]');
    const inputMasaKerja = wrapper.querySelector('[data-calc-masa-kerja]');
    const inputMasaBulat = wrapper.querySelector('[data-calc-masa-bulat]');
    const inputAturanId = wrapper.querySelector('[data-calc-aturan-id]');
    const inputBulanUp = wrapper.querySelector('[data-calc-bulan-up]');
    const inputBulanUpmk = wrapper.querySelector('[data-calc-bulan-upmk]');
    const inputFaktorUp = wrapper.querySelector('[data-calc-faktor-up]');
    const inputFaktorUpmk = wrapper.querySelector('[data-calc-faktor-upmk]');

    const previewName = wrapper.querySelector('[data-preview-name]');
    const previewMeta = wrapper.querySelector('[data-preview-meta]');
    const previewTier = wrapper.querySelector('[data-preview-tier]');
    const previewUpah = wrapper.querySelector('[data-preview-upah]');
    const previewUpFormula = wrapper.querySelector('[data-preview-up-formula]');
    const previewUp = wrapper.querySelector('[data-preview-up]');
    const previewUpmkFormula = wrapper.querySelector('[data-preview-upmk-formula]');
    const previewUpmk = wrapper.querySelector('[data-preview-upmk]');
    const previewTotal = wrapper.querySelector('[data-preview-total]');
    const resetBtn = wrapper.querySelector('[data-calc-reset]');

    let rules = [];
    try {
        rules = JSON.parse(wrapper.dataset.rules || '[]');
    } catch {
        rules = [];
    }

    const recalculate = () => {
        const upah = Number(inputTotalUpah?.value || 0);
        const bulanUp = Number(inputBulanUp?.value || 0);
        const bulanUpmk = Number(inputBulanUpmk?.value || 0);
        const faktorUp = Number(inputFaktorUp?.value || 2);
        const faktorUpmk = Number(inputFaktorUpmk?.value || 1);

        const up = upah * bulanUp * faktorUp;
        const upmk = upah * bulanUpmk * faktorUpmk;
        const total = up + upmk;

        if (previewUpah) previewUpah.textContent = formatRupiah(upah);
        if (previewUpFormula) previewUpFormula.textContent = `${formatRupiah(upah)} × ${bulanUp} bln × ${faktorUp.toFixed(2)}`;
        if (previewUp) previewUp.textContent = formatRupiah(up);
        if (previewUpmkFormula) previewUpmkFormula.textContent = `${formatRupiah(upah)} × ${bulanUpmk} bln × ${faktorUpmk.toFixed(2)}`;
        if (previewUpmk) previewUpmk.textContent = formatRupiah(upmk);
        if (previewTotal) previewTotal.textContent = formatRupiah(total);
    };

    const syncRuleAndTenure = (masaBulan, nama, nip, golongan) => {
        const masaTahun = roundYearsFromMonths(masaBulan);
        const roundedMonthsForLookup = masaTahun * 12;

        if (inputMasaKerja) inputMasaKerja.value = masaBulan;
        if (inputMasaBulat) inputMasaBulat.value = masaTahun;

        const calcDate = inputTanggal?.value || '';
        const matchedRule = findRuleForRoundedMonths(rules, roundedMonthsForLookup, calcDate);
        if (matchedRule) {
            if (inputAturanId) inputAturanId.value = matchedRule.id_aturan;
            if (inputBulanUp) inputBulanUp.value = matchedRule.bulan_up;
            if (inputBulanUpmk) inputBulanUpmk.value = matchedRule.bulan_upmk;
            if (inputFaktorUp) inputFaktorUp.value = matchedRule.faktor_up;
            if (inputFaktorUpmk) inputFaktorUpmk.value = matchedRule.faktor_upmk;
            if (previewTier) {
                const maxLabel = matchedRule.max_bulan ? `${matchedRule.max_bulan} bln` : 'ke atas';
                previewTier.textContent = `Aturan #${matchedRule.id_aturan} (${matchedRule.min_bulan}–${maxLabel})`;
            }
        } else if (previewTier) {
            previewTier.textContent = 'Aturan tidak berlaku pada tanggal ini';
        }

        if (previewName) previewName.textContent = nama;
        if (previewMeta) {
            previewMeta.textContent = `NIP ${nip} · Gol. ${golongan} · Aktual ${masaBulan} bln → Bulat ${masaTahun} thn (${roundedMonthsForLookup} bln)`;
        }

        recalculate();
    };

    const applySelectedEmployee = () => {
        if (!selectNip) return;
        const opt = selectNip.options[selectNip.selectedIndex];
        if (!opt || !opt.value) return;

        const nama = opt.dataset.nama || '-';
        const golongan = opt.dataset.golongan || '-';
        const jabatan = opt.dataset.jabatan || '-';
        const idGaji = opt.dataset.idGaji || '';
        const pokok = Number(opt.dataset.pokok || 0);
        const tunjangan = Number(opt.dataset.tunjangan || 0);
        const totalUpah = Number(opt.dataset.totalUpah || (pokok + tunjangan));
        const tglMasuk = opt.dataset.tglMasuk || '';
        const tglPensiun = opt.dataset.tglPensiun || '';
        const computedMonths = diffMonthsInclusive(tglMasuk, tglPensiun);
        const masaBulan = computedMonths !== null ? computedMonths : Number(opt.dataset.masaKerja || 0);

        if (inputIdGaji) inputIdGaji.value = idGaji;
        if (inputJabatan) inputJabatan.value = jabatan;
        if (inputPokok) inputPokok.value = formatRupiah(pokok);
        if (inputTunjangan) inputTunjangan.value = formatRupiah(tunjangan);
        if (inputTotalUpah) inputTotalUpah.value = totalUpah;
        if (inputTglMasuk) inputTglMasuk.value = tglMasuk;
        if (inputTglPensiun) inputTglPensiun.value = tglPensiun;

        syncRuleAndTenure(masaBulan, nama, opt.value, golongan);
    };

    if (selectNip) {
        selectNip.addEventListener('change', applySelectedEmployee);
        applySelectedEmployee();
    }

    inputTanggal?.addEventListener('change', applySelectedEmployee);

    [inputTotalUpah, inputBulanUp, inputBulanUpmk, inputFaktorUp, inputFaktorUpmk].forEach((el) => {
        el?.addEventListener('input', recalculate);
    });

    if (resetBtn && selectNip) {
        resetBtn.addEventListener('click', () => {
            selectNip.selectedIndex = 0;
            applySelectedEmployee();
        });
    }

    wrapper.querySelectorAll('[data-calc-fill]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const nip = btn.dataset.calcFill;
            if (!selectNip || !nip) return;
            selectNip.value = nip;
            applySelectedEmployee();
            selectNip.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });
};

const initTableFilter = () => {
    const filterRoot = document.querySelector('[data-table-filter]');
    if (!filterRoot) {
        return;
    }

    const searchInput = filterRoot.querySelector('[data-filter-search]');
    const statusSelect = filterRoot.querySelector('[data-filter-status]');
    const rows = filterRoot.querySelectorAll('[data-filter-row]');
    const emptyRow = filterRoot.querySelector('[data-filter-empty]');

    const applyFilter = () => {
        const keyword = (searchInput?.value || '').trim().toLowerCase();
        const status = (statusSelect?.value || 'all').toLowerCase();
        let visibleCount = 0;

        rows.forEach((row) => {
            const textMatch = !keyword || (row.dataset.searchText || '').toLowerCase().includes(keyword);
            const statusMatch = status === 'all' || (row.dataset.status || '').toLowerCase() === status;
            const visible = textMatch && statusMatch;
            row.classList.toggle('d-none', !visible);
            if (visible) visibleCount += 1;
        });

        if (emptyRow) {
            emptyRow.classList.toggle('d-none', visibleCount > 0);
        }
    };

    searchInput?.addEventListener('input', applyFilter);
    statusSelect?.addEventListener('change', applyFilter);
};

export const initPerhitungan = () => {
    initPerhitunganCalculator();
    initTableFilter();
};
