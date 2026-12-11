<div class="report-modal-backdrop d-none no-print" data-receipt-modal role="dialog" aria-modal="true" aria-labelledby="pensionReceiptTitle">
    <div class="report-modal-card">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h3 id="pensionReceiptTitle" class="h5 fw-bold text-navy mb-0">Slip Catatan Pembayaran</h3>
                <div class="small text-muted" data-receipt-ref>-</div>
            </div>
            <button type="button" class="report-modal-close" aria-label="Tutup modal slip" data-receipt-close>
                <x-icon name="x" :size="18" />
            </button>
        </div>

        <div class="payout-bank-card mb-3">
            <div class="small opacity-75">Nominal Tercatat</div>
            <div class="h4 fw-bold mb-1" style="color: var(--color-golden-amber);" data-receipt-jumlah>Rp 0</div>
            <div class="small opacity-75">Status: <strong class="text-white" data-receipt-status>-</strong></div>
        </div>

        <div class="mb-3">
            <div class="payout-breakdown-row">
                <span class="text-muted">Tanggal Pembayaran</span>
                <span class="fw-semibold" data-receipt-date>-</span>
            </div>
            <div class="payout-breakdown-row">
                <span class="text-muted">Nama Pensiunan</span>
                <span class="fw-semibold" data-receipt-nama>{{ $pensiunan?->nama ?? '-' }}</span>
            </div>
            <div class="payout-breakdown-row">
                <span class="text-muted">NIP</span>
                <span class="fw-semibold" data-receipt-nip>{{ $pensiunan?->nip ?? '-' }}</span>
            </div>
            <div class="payout-breakdown-row">
                <span class="text-muted">Rekening Terdaftar</span>
                <span class="fw-semibold"><span data-receipt-bank>-</span> · <span data-receipt-rek>-</span></span>
            </div>
            <div class="payout-breakdown-row border-bottom-0">
                <span class="text-muted">Petugas Keuangan</span>
                <span class="fw-semibold" data-receipt-petugas>-</span>
            </div>
        </div>

        <p class="small text-muted mb-3">
            Catatan ini merupakan arsip administrasi pencatatan pembayaran oleh Divisi Keuangan, bukan bukti transfer otomatis dari sistem perbankan.
        </p>

        <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-outline-primary btn-login-outline px-3" style="min-height: 2.5rem;" data-receipt-close>
                Tutup
            </button>
            <button type="button" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.5rem;" onclick="window.print()">
                <x-icon name="printer" :size="16" />
                <span>Cetak Slip</span>
            </button>
        </div>
    </div>
</div>
