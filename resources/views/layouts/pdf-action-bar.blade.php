<style>
    .pdf-action-bar {
        width: 100%;
        max-width: 210mm;
        margin: 0 auto 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
        box-sizing: border-box;
        font-family: 'Plus Jakarta Sans', Arial, sans-serif;
    }
    .pdf-action-bar .brand-info {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .pdf-action-bar .btn-back-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 14px;
        flex-shrink: 0;
        transition: all 0.2s;
    }
    .pdf-action-bar .btn-back-icon:hover { background: #e2e8f0; color: #0f172a; }
    .pdf-action-bar .brand-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: linear-gradient(135deg, #0b63d6 0%, #1e3a8a 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }
    .pdf-action-bar .brand-text { min-width: 0; }
    .pdf-action-bar .brand-title {
        margin: 0;
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: 0.2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .pdf-action-bar .brand-subtitle {
        margin: 2px 0 0;
        font-size: 11px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .pdf-action-bar .actions-group {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    .pdf-action-bar .btn-act {
        border: none;
        border-radius: 10px;
        padding: 9px 14px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.2s;
        white-space: nowrap;
    }
    .pdf-action-bar .btn-dl { background: #059669; color: #ffffff; }
    .pdf-action-bar .btn-dl:hover { background: #047857; }
    .pdf-action-bar .btn-pr { background: #0b63d6; color: #ffffff; }
    .pdf-action-bar .btn-pr:hover { background: #094eb0; }
    @media screen and (max-width: 768px) {
        .pdf-action-bar {
            flex-direction: column;
            align-items: stretch;
            padding: 10px 12px;
            gap: 10px;
            margin-bottom: 10px;
        }
        .pdf-action-bar .brand-title { font-size: 12px; }
        .pdf-action-bar .brand-subtitle { font-size: 10px; }
        .pdf-action-bar .actions-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            width: 100%;
        }
        .pdf-action-bar .btn-act { width: 100%; padding: 9px 10px; font-size: 11.5px; }
    }
    @media print {
        .pdf-action-bar, .no-print { display: none !important; }
    }
    body.pdf-export-mode .pdf-action-bar,
    body.pdf-export-mode .no-print,
    body.pdf-export-mode .filter-panel,
    body.pdf-export-mode .action-bar,
    body.pdf-export-mode .sidebar-overlay,
    body.pdf-export-mode .sidebar-drawer {
        display: none !important;
    }
    body.pdf-export-mode .kertas-dokumen,
    body.pdf-export-mode .kuitansi-container,
    body.pdf-export-mode .neraca {
        width: 190mm !important;
        max-width: 190mm !important;
        min-height: auto !important;
        padding: 0 !important;
        margin: 0 !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        background: #ffffff !important;
        box-sizing: border-box !important;
    }
    body.pdf-export-mode .kertas-dokumen *,
    body.pdf-export-mode .kuitansi-container *,
    body.pdf-export-mode .neraca * {
        box-sizing: border-box !important;
    }
    body.pdf-export-mode .logo-kop {
        width: 64px !important;
        height: 64px !important;
    }
    body.pdf-export-mode .header-text h3 { font-size: 13px !important; }
    body.pdf-export-mode .header-text h1 { font-size: 16px !important; }
    body.pdf-export-mode .header-text p { font-size: 10px !important; }
    body.pdf-export-mode .summary-container {
        display: flex !important;
        flex-direction: row !important;
        gap: 8px !important;
    }
    body.pdf-export-mode .kpi-card {
        flex: 1 !important;
        padding: 8px 6px !important;
    }
    body.pdf-export-mode .kpi-num { font-size: 18px !important; }
    body.pdf-export-mode .kpi-label { font-size: 9px !important; }
</style>
<div class="pdf-action-bar no-print" @if(!empty($maxWidth)) style="max-width: {{ $maxWidth }};" @endif>
    <div class="brand-info">
        <a href="{{ $backUrl ?? url()->previous() }}" onclick="return handleBackClick(this.href);" class="btn-back-icon" title="Kembali">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="brand-icon">
            <i class="fas {{ $icon ?? 'fa-file-pdf' }}"></i>
        </div>
        <div class="brand-text">
            <h4 class="brand-title">{{ $title ?? 'DOKUMEN RESMI RT' }}</h4>
            <p class="brand-subtitle">{{ $subtitle ?? 'Cluster Orchid E • Harvest City' }}</p>
        </div>
    </div>
    <div class="actions-group" style="flex-wrap: wrap;">
        @if(!empty($extraControls))
            {!! $extraControls !!}
        @endif
        <button type="button" class="btn-act btn-dl" onclick="downloadCommonPdf('{{ $targetSelector ?? '.kertas-dokumen' }}', '{{ $filename ?? 'Dokumen-RT.pdf' }}')">
            <i class="fas fa-file-arrow-down"></i> <span>Download</span>
        </button>
        <button type="button" class="btn-act btn-pr" onclick="window.print()">
            <i class="fas fa-print"></i> <span>Cetak</span>
        </button>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
    // Tombol Kembali: preview dokumen selalu dibuka di tab baru (target="_blank"),
    // jadi klik Kembali harus MENUTUP tab preview dan fokus balik ke tab asal.
    // Bila browser menolak menutup tab, alihkan ke halaman asal di tab yang sama.
    function handleBackClick(fallbackUrl) {
        var opener = window.opener;
        var openedInNewTab = !!opener || window.history.length <= 1;

        if (openedInNewTab) {
            try {
                if (opener && !opener.closed) opener.focus();
            } catch (e) {}

            window.close();
            setTimeout(function () {
                if (!window.closed && fallbackUrl) {
                    window.location.replace(fallbackUrl);
                }
            }, 200);
            return false;
        }

        if (window.history.length > 1) {
            window.history.back();
            return false;
        }

        if (fallbackUrl) {
            window.location.href = fallbackUrl;
            return false;
        }

        return true;
    }

    function downloadCommonPdf(selector, filename) {
        const el = document.querySelector(selector);
        if (!el || typeof html2pdf === 'undefined') {
            window.print();
            return;
        }
        document.body.classList.add('pdf-export-mode');
        html2pdf().set({
            margin: [10, 10, 10, 10],
            filename: filename || 'Dokumen-RT.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2, useCORS: true, scrollX: 0, scrollY: 0 },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        }).from(el).save().then(function() {
            document.body.classList.remove('pdf-export-mode');
        }).catch(function() {
            document.body.classList.remove('pdf-export-mode');
            window.print();
        });
    }
</script>
