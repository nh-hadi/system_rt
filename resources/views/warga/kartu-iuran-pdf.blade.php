<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KARTU IURAN PENGELOLAAN LINGKUNGAN PDF - {{ $kepalaKeluarga->name ?? 'Warga' }}</title>
    
    <!-- Google Fonts & Font Awesome CDN -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- html2pdf.js & SweetAlert2 CDN for Direct PDF Download -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 15mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #002266;
            background-color: #f1f5f9;
            margin: 0;
            padding: 16px 10px;
            width: 100%;
            display: block;
        }

        /* --- ACTION BAR ATAS (NAVIGASI & PRINT) --- */
        .no-print-bar {
            width: 210mm;
            max-width: 100%;
            margin: 0 auto 16px auto;
            background: linear-gradient(135deg, #090d16 0%, #17153b 50%, #1e1b4b 100%);
            color: #fff;
            padding: 12px 18px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 30px -6px rgba(15, 23, 42, 0.4);
            gap: 12px;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .no-print-bar .brand-info {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex: 1;
        }

        .no-print-bar .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.25) 0%, rgba(139, 92, 246, 0.25) 100%);
            border: 1px solid rgba(129, 140, 248, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: #a5b4fc;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }

        .no-print-bar .brand-text {
            min-width: 0;
        }

        .no-print-bar .brand-title {
            margin: 0;
            font-size: 13.5px;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .no-print-bar .brand-subtitle {
            margin: 2px 0 0 0;
            font-size: 11px;
            color: #94a3b8;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .no-print-bar .highlight-mono {
            font-family: 'JetBrains Mono', monospace;
            color: #cbd5e1;
            font-weight: 600;
        }

        .actions-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
            flex-wrap: wrap;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: inherit;
            white-space: nowrap;
            box-sizing: border-box;
        }

        .btn-action:active {
            transform: scale(0.97);
        }

        .select-year {
            padding: 8px 12px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            background: #1e293b;
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.15);
            outline: none;
            cursor: pointer;
            font-family: inherit;
            transition: border-color 0.2s;
        }

        .select-year:hover, .select-year:focus {
            border-color: #818cf8;
        }

        .btn-back {
            background-color: #334155;
            color: #f1f5f9;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .btn-back:hover {
            background-color: #475569;
            color: #ffffff;
        }

        .btn-download {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: #ffffff;
            border: 1px solid rgba(52, 211, 153, 0.35);
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
            font-weight: 800;
        }

        .btn-download:hover {
            background: linear-gradient(135deg, #047857 0%, #059669 100%);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);
        }

        .btn-print {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #ffffff;
            border: 1px solid rgba(167, 139, 250, 0.3);
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.4);
            font-weight: 800;
        }

        .btn-print:hover {
            background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.55);
        }

        /* --- KERTAS A4 PORTRAIT --- */
        .paper-container {
            width: 210mm;
            max-width: 100%;
            margin: 0 auto;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .kertas-kartu {
            width: 210mm;
            max-width: 100%;
            min-height: 297mm;
            padding: 12mm 16mm 16mm 16mm;
            background: #ffffff;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            border-radius: 8px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            margin: 0 auto 20px auto;
            page-break-after: always;
        }

        .kertas-kartu:last-child {
            margin-bottom: 0;
            page-break-after: auto;
        }

        /* --- KOP SURAT RT --- */
        .header-kop {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4px;
            gap: 15px;
        }

        .logo-kop {
            width: 58px;
            height: 58px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .header-text {
            text-align: center;
            flex-grow: 1;
            min-width: 0;
        }

        .header-text h3 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #002266;
        }

        .header-text h1 {
            margin: 2px 0;
            font-size: 14.5px;
            font-weight: 800;
            color: #002266;
            text-transform: uppercase;
        }

        .header-text p {
            margin: 0;
            font-size: 9.5px;
            color: #002266;
            font-weight: 600;
        }

        .garis-kop {
            border: none;
            border-top: 3px solid #002266 !important;
            border-bottom: 1.5px solid #002266 !important;
            height: 3px !important;
            margin-top: 8px !important;
            margin-bottom: 16px !important;
            box-sizing: content-box !important;
            display: block !important;
            width: 100% !important;
            opacity: 1 !important;
            clear: both !important;
        }

        /* --- JUDUL LAPORAN --- */
        .judul-kartu {
            text-align: center;
            color: #002266;
            font-size: 17px;
            font-weight: 900;
            margin: 0 0 20px 0;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* --- IDENTITAS WARGA --- */
        .identitas-container {
            margin-bottom: 18px;
        }

        .identitas-table {
            border-collapse: collapse;
            width: 100%;
            max-width: 550px;
        }

        .identitas-table td {
            padding: 3px 0;
            font-size: 15px;
            color: #002266;
            vertical-align: middle;
        }

        .identitas-table .id-label {
            width: 125px;
            font-weight: 800;
            white-space: nowrap;
        }

        .identitas-table .id-sep {
            width: 20px;
            text-align: left;
            font-weight: 800;
        }

        .identitas-table .id-val {
            font-weight: 900;
            word-break: break-word;
        }

        /* --- 3 TABEL IURAN 4-BULANAN --- */
        .table-kartu {
            width: 100%;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 3px;
            border: 3px solid #002266;
            margin-bottom: 18px;
            background-color: #ffffff;
        }

        .table-kartu th, 
        .table-kartu td {
            border: 2px solid #002266;
            background-color: #ffffff;
            padding: 5px 6px;
            font-size: 13.5px;
            color: #002266;
            vertical-align: middle;
            line-height: 1.25;
            word-break: break-word;
            overflow: hidden;
            text-overflow: ellipsis;
            box-sizing: border-box;
        }

        .table-kartu th {
            font-weight: normal;
            text-align: center;
        }

        .table-kartu th.th-label {
            text-align: left;
            padding-left: 8px;
            width: 24%;
            font-weight: bold;
        }

        .table-kartu th.th-month {
            width: 19%;
            font-weight: 900;
            font-size: 16px;
            letter-spacing: 0.3px;
        }

        .table-kartu td.col-label {
            font-weight: bold;
            text-align: left;
            padding-left: 8px;
            width: 24%;
        }

        .table-kartu td.col-val {
            text-align: center;
            width: 19%;
        }

        .table-kartu td.val-transfer {
            font-weight: normal;
        }

        .table-kartu td.val-date {
            font-weight: normal;
            font-family: 'JetBrains Mono', monospace, Arial;
        }

        .table-kartu td.nominal {
            font-style: normal;
            font-weight: bold;
            font-family: 'JetBrains Mono', monospace, Arial;
        }

        /* --- SECTION TANDA TANGAN BENDAHARA --- */
        .ttd-section {
            margin-top: 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .ttd-title {
            font-size: 15px;
            font-weight: 800;
            color: #002266;
            margin-bottom: 4px;
        }

        .ttd-barcode-empty {
            height: 70px;
            width: 100%;
        }

        .ttd-name {
            font-size: 15px;
            font-weight: 900;
            color: #002266;
            letter-spacing: 4px;
            text-align: center;
            text-transform: uppercase;
        }

        /* --- RESPONSIVE SCREEN RULES (TABLET & MOBILE) --- */
        @media screen and (max-width: 768px) {
            body {
                padding: 10px 8px;
            }

            .no-print-bar {
                flex-direction: column;
                align-items: stretch;
                padding: 12px 14px;
                gap: 12px;
                margin-bottom: 12px;
                border-radius: 14px;
            }

            .no-print-bar .brand-info {
                gap: 10px;
            }

            .no-print-bar .brand-icon {
                width: 36px;
                height: 36px;
                font-size: 15px;
                border-radius: 10px;
            }

            .no-print-bar .brand-title {
                font-size: 12.5px;
            }

            .no-print-bar .brand-subtitle {
                font-size: 10px;
            }

            .actions-group {
                display: grid;
                grid-template-columns: 1fr 1fr 1.35fr;
                gap: 6px;
                width: 100%;
            }

            .btn-action {
                padding: 9px 8px;
                font-size: 11px;
                border-radius: 9px;
                justify-content: center;
            }

            .select-year {
                padding: 8px 6px;
                font-size: 11px;
                border-radius: 9px;
                text-align: center;
            }

            .kertas-kartu {
                width: 100%;
                max-width: 100%;
                padding: 14px 10px;
                border-radius: 8px;
                min-height: auto;
                margin-bottom: 14px;
            }

            .header-kop {
                gap: 8px;
            }

            .logo-kop {
                width: 44px;
                height: 44px;
            }

            .header-text h3 {
                font-size: 13.5px;
            }

            .header-text h1 {
                font-size: 11.5px;
            }

            .header-text p {
                font-size: 8px;
            }

            .garis-kop {
                border-top: 2.5px solid #002266 !important;
                border-bottom: 1px solid #002266 !important;
                height: 2px !important;
                margin-top: 5px !important;
                margin-bottom: 12px !important;
            }

            .judul-kartu {
                font-size: 13.5px;
                margin-bottom: 12px;
            }

            .identitas-container {
                margin-bottom: 12px;
            }

            .identitas-table td {
                font-size: 12.5px;
                padding: 2px 0;
            }

            .identitas-table .id-label {
                width: 90px;
            }

            .table-kartu {
                border: 2px solid #002266;
                border-spacing: 2px;
                margin-bottom: 12px;
                table-layout: fixed;
                width: 100%;
            }

            .table-kartu th, 
            .table-kartu td {
                border: 1.5px solid #002266;
                padding: 3.5px 2px;
                font-size: 10.5px;
            }

            .table-kartu th.th-label,
            .table-kartu td.col-label {
                width: 25%;
                font-size: 10px;
                padding-left: 4px;
            }

            .table-kartu th.th-month {
                width: 18.75%;
                font-size: 11px;
            }

            .table-kartu td.nominal {
                font-size: 9.5px;
                letter-spacing: -0.2px;
            }

            .table-kartu td.val-date {
                font-size: 9px;
            }

            .table-kartu td.val-transfer {
                font-size: 9.5px;
            }

            .ttd-barcode-empty {
                height: 50px;
            }

            .ttd-title {
                font-size: 13px;
            }

            .ttd-name {
                font-size: 13px;
                letter-spacing: 2.5px;
            }
        }

        @media screen and (max-width: 440px) {
            body {
                padding: 8px 4px;
            }

            .kertas-kartu {
                padding: 10px 6px;
            }

            .actions-group {
                grid-template-columns: 1fr 1.25fr;
            }

            .actions-group .form-year-wrapper {
                grid-column: span 2;
            }

            .actions-group .select-year {
                width: 100%;
                padding: 8px 10px;
            }

            .btn-action {
                padding: 9px 10px;
                font-size: 11px;
            }

            .header-text h3 {
                font-size: 12px;
            }

            .header-text h1 {
                font-size: 10px;
            }

            .header-text p {
                font-size: 7.5px;
            }

            .garis-kop {
                border-top: 2px solid #002266 !important;
                border-bottom: 1px solid #002266 !important;
                height: 2px !important;
                margin-top: 4px !important;
                margin-bottom: 10px !important;
            }

            .logo-kop {
                width: 36px;
                height: 36px;
            }

            .judul-kartu {
                font-size: 12px;
                margin-bottom: 10px;
            }

            .identitas-table td {
                font-size: 11px;
            }

            .identitas-table .id-label {
                width: 80px;
            }

            .table-kartu th, 
            .table-kartu td {
                font-size: 9px;
                padding: 2.5px 1px;
            }

            .table-kartu th.th-label,
            .table-kartu td.col-label {
                font-size: 9px;
                padding-left: 2px;
                width: 24%;
            }

            .table-kartu th.th-month {
                font-size: 9.5px;
                width: 19%;
            }

            .table-kartu td.nominal {
                font-size: 8.5px;
            }

            .table-kartu td.val-date {
                font-size: 8px;
            }

            .table-kartu td.val-transfer {
                font-size: 8.5px;
            }
        }

        /* --- PRINT MEDIA STYLING (PERFECT A4 PORTRAIT) --- */
        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm 15mm;
            }

            html, body {
                background: #ffffff !important;
                background-color: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                display: block !important;
                width: 100% !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .no-print-bar,
            .no-print-bar * {
                display: none !important;
                visibility: hidden !important;
                height: 0 !important;
                width: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                opacity: 0 !important;
            }

            .paper-container {
                width: 100% !important;
                max-width: 100% !important;
                overflow: visible !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .kertas-kartu {
                width: 100% !important;
                max-width: 100% !important;
                min-height: auto !important;
                padding: 0 !important;
                margin: 0 !important;
                box-shadow: none !important;
                border: none !important;
                page-break-after: always !important;
                break-after: page !important;
            }

            .kertas-kartu:last-child {
                page-break-after: auto !important;
                break-after: auto !important;
                margin-bottom: 0 !important;
            }

            .table-kartu {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                border-collapse: separate !important;
                border: 3px solid #002266 !important;
                border-spacing: 3px !important;
                margin-bottom: 20px !important;
                table-layout: auto !important;
            }

            .table-kartu th, 
            .table-kartu td {
                border: 2px solid #002266 !important;
                font-size: 14px !important;
                padding: 5px 6px !important;
            }

            .table-kartu th.th-label,
            .table-kartu td.col-label {
                width: 22% !important;
                font-size: 14px !important;
            }

            .table-kartu th.th-month,
            .table-kartu td.col-val {
                width: 19.5% !important;
            }

            .table-kartu th.th-month {
                font-size: 16.5px !important;
            }

            .identitas-table td {
                font-size: 15.5px !important;
                padding: 3px 0 !important;
            }

            .judul-kartu {
                font-size: 17px !important;
                margin: 0 0 22px 0 !important;
            }

            .ttd-section {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                margin-top: 15px !important;
            }
        }

        /* --- MODE EKSPOR PDF PRESISI A4 (SIMETRIS & PAS TENGAH, TIDAK MELAR / GESER KE KANAN) --- */
        body.pdf-export-mode {
            background: #ffffff !important;
            padding: 0 !important;
            margin: 0 !important;
            -webkit-font-smoothing: antialiased !important;
            -moz-osx-font-smoothing: grayscale !important;
            text-rendering: optimizeLegibility !important;
        }

        body.pdf-export-mode .no-print-bar {
            display: none !important;
        }

        body.pdf-export-mode .paper-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
        }

        body.pdf-export-mode .kertas-kartu {
            width: 194mm !important; /* Presisi pas A4: 210mm - margin 8mm kiri & 8mm kanan = 194mm */
            max-width: 194mm !important;
            min-height: auto !important;
            padding: 10mm 12mm 12mm 12mm !important; /* Simetris kiri 12mm & kanan 12mm */
            border-radius: 0 !important;
            box-shadow: none !important;
            margin: 0 auto !important;
            box-sizing: border-box !important;
            background: #ffffff !important;
            page-break-after: always !important;
        }

        body.pdf-export-mode .kertas-kartu:last-child {
            page-break-after: auto !important;
        }

        body.pdf-export-mode .header-kop {
            gap: 15px !important;
            margin-bottom: 4px !important;
        }

        body.pdf-export-mode .logo-kop {
            width: 58px !important;
            height: 58px !important;
        }

        body.pdf-export-mode .header-text h3 {
            font-size: 18px !important;
        }

        body.pdf-export-mode .header-text h1 {
            font-size: 14px !important;
        }

        body.pdf-export-mode .header-text p {
            font-size: 9.5px !important;
        }

        body.pdf-export-mode .garis-kop {
            border-top: 3px solid #002266 !important;
            border-bottom: 1.5px solid #002266 !important;
            height: 3px !important;
            margin-top: 6px !important;
            margin-bottom: 14px !important;
        }

        body.pdf-export-mode .judul-kartu {
            font-size: 16px !important;
            margin: 0 0 16px 0 !important;
        }

        body.pdf-export-mode .identitas-container {
            margin-bottom: 15px !important;
        }

        body.pdf-export-mode .identitas-table td {
            font-size: 14px !important;
            padding: 2.5px 0 !important;
        }

        body.pdf-export-mode .identitas-table .id-label {
            width: 120px !important;
        }

        body.pdf-export-mode .table-kartu {
            width: 100% !important;
            border: 2.5px solid #002266 !important;
            border-spacing: 2px !important;
            margin-bottom: 15px !important;
            table-layout: fixed !important;
        }

        body.pdf-export-mode .table-kartu th,
        body.pdf-export-mode .table-kartu td {
            border: 1.8px solid #002266 !important;
            padding: 4.5px 5px !important;
            font-size: 12.5px !important;
            line-height: 1.25 !important;
        }

        body.pdf-export-mode .table-kartu th.th-label,
        body.pdf-export-mode .table-kartu td.col-label {
            width: 24% !important;
            font-size: 12.5px !important;
        }

        body.pdf-export-mode .table-kartu th.th-month {
            width: 19% !important;
            font-size: 15px !important;
        }

        body.pdf-export-mode .table-kartu td.nominal {
            font-size: 12.5px !important;
        }

        body.pdf-export-mode .ttd-section {
            margin-top: 10px !important;
        }

        body.pdf-export-mode .ttd-title {
            font-size: 14px !important;
        }

        body.pdf-export-mode .ttd-barcode-empty {
            height: 55px !important;
        }

        body.pdf-export-mode .ttd-name {
            font-size: 14px !important;
            letter-spacing: 3px !important;
        }
    </style>

    <!-- Dedicated Print Media Stylesheet (100% Guaranteed Non-Printable Toolbar) -->
    <style media="print">
        .no-print-bar,
        .no-print-bar * {
            display: none !important;
            visibility: hidden !important;
            height: 0 !important;
            width: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
        }
    </style>
</head>
<body>

    @php
        $user = auth()->user();
        $isModeWarga = $user && ($user->isWarga() || session('active_portal_mode') === 'warga' || strtolower($user->role ?? '') === 'warga');
        if ($isModeWarga) {
            $backUrl = route('portal-warga.tagihan');
            $backTitle = 'Kembali ke Tagihan Saya';
        } else {
            $backUrl = route('warga.show', $kk->id);
            $backTitle = 'Kembali ke Detail Warga';
        }
    @endphp

    <!-- ACTION BAR ATAS (NAVIGASI & PRINT) -->
    <div class="no-print-bar">
        <div class="brand-info">
            <a href="{{ $backUrl }}" onclick="if(window.history.length > 1) { window.history.back(); return false; }" class="brand-icon" style="text-decoration:none; background:#f1f5f9; color:#334155; border:1px solid #e2e8f0;" title="{{ $backTitle }}">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="brand-icon">
                <i class="fas fa-id-card"></i>
            </div>
            <div class="brand-text">
                <h4 class="brand-title">KARTU IURAN PENGELOLAAN LINGKUNGAN</h4>
                <p class="brand-subtitle">
                    <span class="highlight-mono">Tahun {{ $year }}</span> • <span>{{ $kepalaKeluarga->name ?? 'Warga' }}</span> (Blok {{ $kk->house_number ?? '-' }})
                </p>
            </div>
        </div>
        <div class="actions-group">
            <div class="form-year-wrapper">
                <form method="GET" action="{{ route('warga.kartu-iuran-pdf', $kk->id) }}" style="margin: 0;">
                    <select name="year" onchange="this.form.submit()" class="select-year" title="Pilih Tahun">
                        @foreach($availableYears as $yr)
                            <option value="{{ $yr }}" {{ $year == $yr ? 'selected' : '' }}>
                                Tahun {{ $yr }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            <button type="button" class="btn-action btn-download" onclick="downloadKartuPdf()" title="Unduh / Download Berkas PDF Langsung">
                <i class="fas fa-file-arrow-down"></i> <span>Download</span>
            </button>
            <button type="button" class="btn-action btn-print" onclick="window.print()" title="Cetak / Simpan PDF (A4)">
                <i class="fas fa-print"></i> <span>Cetak</span>
            </button>
        </div>
    </div>

    @php
        // Singkatan bulan standar untuk header tabel
        $shortMonths = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec'
        ];
        $yrSuffix = substr($year, -2);
        $bendaharaUser = \App\Models\User::where('role', 'Bendahara')->first();
        $namaBendahara = $bendaharaUser?->name ?? (!empty($rtProfile->bendahara_name) ? $rtProfile->bendahara_name : 'Bendahara RT');
        $waBendahara = $bendaharaUser?->phone ?? ($rtProfile->phone ?? '-');
        $qrBendaharaPayload = "{$namaBendahara} | WA: {$waBendahara}";
    @endphp

    <div class="paper-container">
    @forelse($monthlyCards as $mCard)
        @php
            $bulanItems = $mCard['kartuBulan'] ?? [];
            // Bagi 12 bulan menjadi 3 kuartal (0..3, 4..7, 8..11)
            $quarter1 = array_slice($bulanItems, 0, 4);
            $quarter2 = array_slice($bulanItems, 4, 4);
            $quarter3 = array_slice($bulanItems, 8, 4);
        @endphp

        <!-- KERTAS DOKUMEN A4 PORTRAIT -->
        <div class="kertas-kartu">

            <!-- KOP SURAT RT -->
            <div class="header-kop">
                <img src="{{ asset('img/Logo_Kabupaten_Bekasi.jpg') }}" alt="Logo Pemda" class="logo-kop">
                <div class="header-text">
                    <h3>RUKUN TETANGGA</h3>
                    @php
                        $kkRt = str_pad(preg_replace('/\D/', '', (string)($kk->rt ?: ($kepalaKeluarga?->rt ?: '02'))), 2, '0', STR_PAD_LEFT);
                        $kkRw = str_pad(preg_replace('/\D/', '', (string)($kk->rw ?: ($kepalaKeluarga?->rw ?: '09'))), 2, '0', STR_PAD_LEFT);
                    @endphp
                    <h1>RT {{ $kkRt }} / RW {{ $kkRw }} CLUSTER ORCHID E</h1>
                    <p>HARVEST CITY, DESA CIKARAGEMAN, KEC. SETU, KAB. BEKASI - JAWA BARAT 17320</p>
                </div>
                <img src="{{ asset('img/harvest_city.jpg') }}" alt="Logo Harvest City" class="logo-kop">
            </div>
            <div class="garis-kop"></div>

            <!-- JUDUL LAPORAN -->
            <div class="judul-kartu">
                KARTU IURAN PENGELOLAAN LINGKUNGAN PDF
            </div>

            <!-- IDENTITAS WARGA -->
            <div class="identitas-container">
                <table class="identitas-table">
                    <tr>
                        <td class="id-label">No. Rumah</td>
                        <td class="id-sep">:</td>
                        <td class="id-val">Blok {{ $kk->house_number ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="id-label">Nama</td>
                        <td class="id-sep">:</td>
                        <td class="id-val">{{ $kepalaKeluarga->name ?? 'Warga RT' }}</td>
                    </tr>
                    <tr>
                        <td class="id-label">No. Hp</td>
                        <td class="id-sep">:</td>
                        <td class="id-val">{{ $kepalaKeluarga->phone ?? ($kk->wargas->whereNotNull('phone')->first()?->phone ?? '') }}</td>
                    </tr>
                </table>
            </div>

            <!-- ============================================== -->
            <!-- TABEL 1 : JANUARI - APRIL                      -->
            <!-- ============================================== -->
            <table class="table-kartu">
                <thead>
                    <tr>
                        <th class="th-label">Bulan</th>
                        @foreach($quarter1 as $idx => $item)
                            @php $mNum = $idx + 1; @endphp
                            <th class="th-month">{{ $shortMonths[$mNum] }}-{{ $yrSuffix }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="col-label">Metode Bayar</td>
                        @foreach($quarter1 as $item)
                            <td class="col-val val-transfer">
                                {{ $item['is_lunas'] ? ($item['metode_bayar'] ?: 'Transfer') : '-' }}
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="col-label">Tanggal Bayar</td>
                        @foreach($quarter1 as $item)
                            @php
                                $tglFormat = '-';
                                if ($item['is_lunas']) {
                                    if (!empty($item['pem']?->payment_date)) {
                                        $tglFormat = \Carbon\Carbon::parse($item['pem']->payment_date)->format('d-M-y');
                                    } elseif (!empty($item['tanggal_bayar']) && $item['tanggal_bayar'] !== '-') {
                                        $tglFormat = $item['tanggal_bayar'];
                                    } else {
                                        $tglFormat = 'Lunas';
                                    }
                                }
                            @endphp
                            <td class="col-val val-date">{{ $tglFormat }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="col-label">Nominal Bayar</td>
                        @foreach($quarter1 as $item)
                            <td class="col-val nominal">
                                @if($item['is_lunas'] && $item['nominal_bayar'] > 0)
                                    Rp {{ number_format($item['nominal_bayar'], 0, ',', '.') }}
                                @elseif($item['is_lunas'])
                                    Rp {{ number_format($mCard['nominalStandar'], 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>

            <!-- ============================================== -->
            <!-- TABEL 2 : MEI - AGUSTUS                        -->
            <!-- ============================================== -->
            <table class="table-kartu">
                <thead>
                    <tr>
                        <th class="th-label">Bulan</th>
                        @foreach($quarter2 as $idx => $item)
                            @php $mNum = $idx + 5; @endphp
                            <th class="th-month">{{ $shortMonths[$mNum] }}-{{ $yrSuffix }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="col-label">Metode Bayar</td>
                        @foreach($quarter2 as $item)
                            <td class="col-val val-transfer">
                                {{ $item['is_lunas'] ? ($item['metode_bayar'] ?: 'Transfer') : '-' }}
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="col-label">Tanggal Bayar</td>
                        @foreach($quarter2 as $item)
                            @php
                                $tglFormat = '-';
                                if ($item['is_lunas']) {
                                    if (!empty($item['pem']?->payment_date)) {
                                        $tglFormat = \Carbon\Carbon::parse($item['pem']->payment_date)->format('d-M-y');
                                    } elseif (!empty($item['tanggal_bayar']) && $item['tanggal_bayar'] !== '-') {
                                        $tglFormat = $item['tanggal_bayar'];
                                    } else {
                                        $tglFormat = 'Lunas';
                                    }
                                }
                            @endphp
                            <td class="col-val val-date">{{ $tglFormat }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="col-label">Nominal Bayar</td>
                        @foreach($quarter2 as $item)
                            <td class="col-val nominal">
                                @if($item['is_lunas'] && $item['nominal_bayar'] > 0)
                                    Rp {{ number_format($item['nominal_bayar'], 0, ',', '.') }}
                                @elseif($item['is_lunas'])
                                    Rp {{ number_format($mCard['nominalStandar'], 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>

            <!-- ============================================== -->
            <!-- TABEL 3 : SEPTEMBER - DESEMBER                 -->
            <!-- ============================================== -->
            <table class="table-kartu">
                <thead>
                    <tr>
                        <th class="th-label">Bulan</th>
                        @foreach($quarter3 as $idx => $item)
                            @php $mNum = $idx + 9; @endphp
                            <th class="th-month">{{ $shortMonths[$mNum] }}-{{ $yrSuffix }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="col-label">Metode Bayar</td>
                        @foreach($quarter3 as $item)
                            <td class="col-val val-transfer">
                                {{ $item['is_lunas'] ? ($item['metode_bayar'] ?: 'Transfer') : '-' }}
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="col-label">Tanggal Bayar</td>
                        @foreach($quarter3 as $item)
                            @php
                                $tglFormat = '-';
                                if ($item['is_lunas']) {
                                    if (!empty($item['pem']?->payment_date)) {
                                        $tglFormat = \Carbon\Carbon::parse($item['pem']->payment_date)->format('d-M-y');
                                    } elseif (!empty($item['tanggal_bayar']) && $item['tanggal_bayar'] !== '-') {
                                        $tglFormat = $item['tanggal_bayar'];
                                    } else {
                                        $tglFormat = 'Lunas';
                                    }
                                }
                            @endphp
                            <td class="col-val val-date">{{ $tglFormat }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="col-label">Nominal Bayar</td>
                        @foreach($quarter3 as $item)
                            <td class="col-val nominal">
                                @if($item['is_lunas'] && $item['nominal_bayar'] > 0)
                                    Rp {{ number_format($item['nominal_bayar'], 0, ',', '.') }}
                                @elseif($item['is_lunas'])
                                    Rp {{ number_format($mCard['nominalStandar'], 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>

            <!-- ============================================== -->
            <!-- TANDA TANGAN BENDAHARA (QR CODE)              -->
            <!-- ============================================== -->
            <div class="ttd-section">
                <div class="ttd-title">Bendahara,</div>
                <div class="ttd-qr-box" data-qr="{{ $qrBendaharaPayload }}" style="display:inline-block; margin: 8px 0 6px; padding:4px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;"></div>
                <div class="ttd-name">{{ strtoupper($namaBendahara) }}</div>
            </div>

        </div>
    @empty
        <div class="kertas-kartu" style="text-align: center; padding: 50px 20px;">
            <p style="font-size: 16px; color: #64748b;">Belum ada data program iuran aktif untuk ditampilkan.</p>
        </div>
    @endforelse
    </div>

    <script>
        // Fungsi Unduh / Download PDF Langsung ke Penyimpanan HP / Komputer (Resolusi Tinggi & Tajam)
        async function downloadKartuPdf() {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    html: `
                        <div class="text-center font-sans space-y-2.5 py-2">
                            <div class="w-10 h-10 mx-auto rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg border border-emerald-100">
                                <i class="fas fa-spinner fa-spin"></i>
                            </div>
                            <h4 class="font-black text-slate-800 text-xs">Membuat Berkas PDF...</h4>
                            <p class="text-[10.5px] text-slate-400">Menyusun dokumen PDF resolusi tinggi (Ultra-HD)</p>
                        </div>
                    `,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    customClass: {
                        popup: '!rounded-2xl !p-3.5 !max-w-[260px] shadow-2xl border border-slate-100',
                        htmlContainer: '!m-0 !p-0'
                    }
                });
            }

            const element = document.querySelector('.kertas-kartu');
            if (!element) {
                window.print();
                return;
            }

            // Aktifkan mode export standar A4 agar di layar HP hasil download tidak melar / raksasa
            document.body.classList.add('pdf-export-mode');

            // Pastikan font Plus Jakarta Sans selesai ter-render penuh sebelum kanvas diproses
            if (document.fonts) {
                await document.fonts.ready;
            }

            const rawName = @json($kepalaKeluarga->name ?? 'Warga');
            const safeName = rawName.replace(/[^a-zA-Z0-9]/g, '_');
            const rawBlok = @json($kk->house_number ?? 'Rumah');
            const safeBlok = rawBlok.replace(/[^a-zA-Z0-9]/g, '_');
            const filename = `Kartu_IPL_{{ $year }}_${safeName}_Blok_${safeBlok}.pdf`;

            // Opsi html2pdf Ultra-HD (Scale 3 = 300 DPI, Quality 1.0, anti-blur, teks tajam)
            const opt = {
                margin: [6, 8, 6, 8],
                filename: filename,
                image: { type: 'jpeg', quality: 1.0 },
                html2canvas: {
                    scale: 3, // Skala 300 DPI agar seluruh tulisan angka, tanggal, & kop surat sangat tajam
                    useCORS: true,
                    logging: false,
                    backgroundColor: '#ffffff'
                },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait', compress: true },
                pagebreak: { mode: ['avoid-all', 'css', 'legacy'] }
            };

            setTimeout(function() {
                html2pdf().set(opt).from(element).save().then(function() {
                    document.body.classList.remove('pdf-export-mode');
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'File PDF Ultra-HD berhasil diunduh!',
                            timer: 2000,
                            showConfirmButton: false,
                            customClass: { popup: '!rounded-2xl !p-4 !max-w-[280px]' }
                        });
                    }
                }).catch(function(err) {
                    document.body.classList.remove('pdf-export-mode');
                    console.error('Error generating PDF:', err);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Mengunduh',
                            text: 'Gagal membuat file PDF. Silakan gunakan tombol "Cetak (A4)" di atas.',
                            confirmButtonColor: '#4f46e5'
                        });
                    }
                });
            }, 100);
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof QRCode !== 'undefined') {
                document.querySelectorAll('.ttd-qr-box').forEach(function(el) {
                    const text = el.getAttribute('data-qr') || '';
                    if (text) {
                        new QRCode(el, {
                            text: text,
                            width: 78,
                            height: 78,
                            colorDark: "#0f172a",
                            colorLight: "#ffffff",
                            correctLevel: QRCode.CorrectLevel.M
                        });
                    }
                });
            }
        });
    </script>
</body>
</html>
