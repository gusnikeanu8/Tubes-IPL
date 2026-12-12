const openDialogSafely = (dialog) => {
    if (!dialog) return;
    if (typeof dialog.showModal === 'function') {
        if (!dialog.open) dialog.showModal();
        return;
    }
    dialog.setAttribute('open', 'open');
};

const closeDialogSafely = (dialog) => {
    if (!dialog) return;
    if (typeof dialog.close === 'function') {
        if (dialog.open) dialog.close();
        return;
    }
    dialog.removeAttribute('open');
};

const setFieldText = (root, selector, value) => {
    const el = root?.querySelector(selector);
    if (el) el.textContent = value || '-';
};

const setHiddenInput = (form, selector, value) => {
    const el = form?.querySelector(selector);
    if (el) el.value = value || '';
};

const setFieldValue = (form, fieldName, value) => {
    const el = form?.querySelector(`[data-field="${fieldName}"]`);
    if (el) el.value = !value || value === '-' ? '' : value;
};

const populateDetailDialog = (dialog, row) => {
    const d = row?.dataset;
    if (!dialog || !d) return;
    const fields = ['nama', 'nip', 'golongan', 'tanggal_label', 'status', 'nama_bank', 'nomor_rekening', 'nama_pemilik_rekening'];
    fields.forEach((key) => {
        const camel = key.replace(/_([a-z])/g, (_, ch) => ch.toUpperCase());
        setFieldText(dialog, `[data-detail-field="${key}"]`, d[camel]);
    });
};

const populateEditDialog = (dialog, row) => {
    const d = row?.dataset;
    const form = dialog?.querySelector('[data-edit-form]');
    if (!form || !d) return;
    form.setAttribute('action', d.updateUrl || '#');
    const actionBackup = form.querySelector('[data-edit-action-input]');
    if (actionBackup) actionBackup.value = d.updateUrl || '';
    ['nama', 'nip', 'golongan', 'status'].forEach((k) => setFieldValue(form, k, d[k]));
    setFieldValue(form, 'tanggal_pensiunan', d.tanggalPensiunan);
    setFieldValue(form, 'nama_bank', d.namaBank);
    setFieldValue(form, 'nomor_rekening', d.nomorRekening);
    setFieldValue(form, 'nama_pemilik_rekening', d.namaPemilikRekening);
};

const populateDeleteDialog = (dialog, row) => {
    const d = row?.dataset;
    const form = dialog?.querySelector('[data-delete-form]');
    if (!dialog || !d) return;
    setFieldText(dialog, '[data-delete-target-nama]', d.nama);
    setFieldText(dialog, '[data-delete-target-nip]', d.nip);
    if (form) form.setAttribute('action', d.destroyUrl || '#');
};

const populateStatusDialog = (dialog, trigger, row) => {
    const d = row?.dataset || {};
    const form = dialog?.querySelector('[data-status-form]');
    setFieldText(dialog, '[data-status-target-nama]', trigger.dataset.targetNama || d.nama || 'peserta');
    setFieldText(dialog, '[data-status-target-nip]', trigger.dataset.targetNip || d.nip || '-');
    if (form) form.setAttribute('action', trigger.dataset.targetAction || d.statusUrl || '#');
};

const populateRekeningDialog = (dialog, row) => {
    const d = row?.dataset;
    const form = dialog?.querySelector('[data-rekening-form]');
    if (!form || !d) return;
    form.setAttribute('action', d.rekeningUrl || '#');
    setFieldText(dialog, '[data-rekening-target-nama]', d.nama);
    setFieldText(dialog, '[data-rekening-target-nip]', d.nip);
    setHiddenInput(form, '[data-rekening-action-input]', d.rekeningUrl);
    setHiddenInput(form, '[data-rekening-nama-input]', d.nama);
    setHiddenInput(form, '[data-rekening-nip-input]', d.nip);
    ['nama_bank', 'nomor_rekening', 'nama_pemilik_rekening'].forEach((k) => {
        const camel = k.replace(/_([a-z])/g, (_, ch) => ch.toUpperCase());
        setFieldValue(form, k, d[camel]);
    });
};

const updateVerifikasiButton = (btn, isReject) => {
    if (!btn) return;
    btn.textContent = isReject ? 'Tolak' : 'Setujui';
    btn.className = isReject ? 'btn btn-danger hrd-btn-danger px-4' : 'btn btn-warning btn-login-primary px-4';
};

const populateVerifikasiDialog = (dialog, trigger) => {
    const d = trigger.closest('[data-verifikasi-row]')?.dataset || {};
    const form = dialog?.querySelector('[data-verifikasi-form]');
    const keputusan = trigger.dataset.decision || 'disetujui';
    setFieldText(dialog, '[data-verifikasi-action-label]', trigger.dataset.decisionLabel || 'memverifikasi');
    setFieldText(dialog, '[data-verifikasi-jenis]', d.jenisBerkas);
    setFieldText(dialog, '[data-verifikasi-nama]', d.nama);
    setFieldText(dialog, '[data-verifikasi-nip]', d.nip);
    if (form) form.setAttribute('action', d.decisionUrl || '#');
    setHiddenInput(form, '[data-verifikasi-keputusan-input]', keputusan);
    updateVerifikasiButton(dialog?.querySelector('[data-verifikasi-submit-btn]'), keputusan === 'ditolak');
};

const handleDialogTrigger = (trigger, onOpen) => {
    const targetId = trigger.getAttribute('data-dialog-open');
    const dialog = targetId ? document.getElementById(targetId) : null;
    if (!dialog) return;
    const row = trigger.closest('[data-pensiunan-row]');
    if (targetId === 'hrdDetailDialog') populateDetailDialog(dialog, row);
    if (targetId === 'hrdEditDialog') populateEditDialog(dialog, row);
    if (targetId === 'hrdDeleteDialog') populateDeleteDialog(dialog, row);
    if (targetId === 'hrdStatusDialog') populateStatusDialog(dialog, trigger, row);
    if (targetId === 'hrdRekeningDialog') populateRekeningDialog(dialog, row);
    if (targetId === 'hrdVerifikasiDialog') populateVerifikasiDialog(dialog, trigger);
    onOpen(dialog, trigger);
};

const bindSingleDialog = (dialog, restoreFocus) => {
    dialog.querySelectorAll('[data-dialog-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeDialogSafely(dialog));
    });
    dialog.addEventListener('click', (e) => {
        if (e.target === dialog) closeDialogSafely(dialog);
    });
    dialog.addEventListener('close', restoreFocus);
    if (dialog.getAttribute('data-open-on-load') === 'true') openDialogSafely(dialog);
};

const maybeOpenFromQuery = () => {
    const params = new URLSearchParams(window.location.search);
    if (params.get('open') === 'tambah') {
        openDialogSafely(document.getElementById('hrdAddDialog'));
    }
};

export const initHrdDialogs = () => {
    const dialogs = document.querySelectorAll('dialog[data-dialog]');
    if (dialogs.length === 0) return;

    let lastTrigger = null;
    document.querySelectorAll('[data-dialog-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            handleDialogTrigger(trigger, (dialog, src) => {
                lastTrigger = src;
                openDialogSafely(dialog);
            });
        });
    });

    dialogs.forEach((dialog) => bindSingleDialog(dialog, () => {
        lastTrigger?.focus?.();
        lastTrigger = null;
    }));
    maybeOpenFromQuery();
};
