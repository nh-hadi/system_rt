<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DATA KEPENDUDUKAN & KARTU KELUARGA WARGA - CLUSTER ORCHID E</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11.5px;
            color: #1e293b;
            background-color: #f1f5f9;
            margin: 0;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* --- ACTION BAR (TOMBOL CETAK & LINK) --- */
        .action-bar {
            width: 210mm;
            max-width: 95vw;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .btn {
            background-color: #0b63d6;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.2s ease;
        }
        .btn:hover {
            background-color: #094eb0;
        }
        .btn-outline {
            background-color: #ffffff;
            color: #1e293b;
            border: 1px solid #cbd5e1;
        }
        .btn-outline:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
        }
        .btn-sidebar-toggle {
            background: #0f172a;
            color: #ffffff;
            border: 1px solid #334155;
        }
        .btn-sidebar-toggle:hover {
            background: #1e293b;
            color: #ffffff;
        }

        /* --- SIDEBAR DRAWER DAFTAR LAPORAN (PDF) --- */
        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(3px);
            z-index: 9998;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s ease;
        }
        .sidebar-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }
        .sidebar-drawer {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 350px;
            max-width: 88vw;
            background: #ffffff;
            box-shadow: 6px 0 28px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            transform: translateX(-100%);
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
            font-family: Calibri, 'Segoe UI', Arial, sans-serif;
        }
        .sidebar-drawer.active {
            transform: translateX(0);
        }
        .sidebar-header {
            padding: 16px 18px;
            background: linear-gradient(135deg, #0b63d6 0%, #1e40af 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.12);
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-logo {
            font-size: 22px;
            background: rgba(255, 255, 255, 0.2);
            width: 38px;
            height: 38px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sidebar-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.2;
            color: #ffffff;
        }
        .sidebar-subtitle {
            font-size: 11px;
            color: #bfdbfe;
        }
        .sidebar-close-btn {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: #ffffff;
            width: 32px;
            height: 32px;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.15s ease;
        }
        .sidebar-close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        .sidebar-body {
            flex: 1;
            overflow-y: auto;
            padding: 14px 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .sidebar-section-title {
            font-size: 10px;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 10px 8px 4px 8px;
        }
        .sidebar-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: #1e293b;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            transition: all 0.15s ease;
        }
        .sidebar-item:hover {
            background: #f8fafc;
            border-color: #0b63d6;
            transform: translateX(3px);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }
        .sidebar-item.active {
            background: #eff6ff;
            border-color: #93c5fd;
        }
        .sidebar-item-icon {
            font-size: 20px;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .sidebar-item-content {
            flex: 1;
            min-width: 0;
        }
        .sidebar-item-title {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            margin-bottom: 2px;
        }
        .sidebar-item.active .sidebar-item-title {
            color: #0b63d6;
        }
        .sidebar-item-desc {
            font-size: 11px;
            color: #64748b;
            line-height: 1.35;
        }
        .sidebar-badge {
            font-size: 9px;
            padding: 1.5px 6px;
            border-radius: 4px;
            font-weight: 700;
            white-space: nowrap;
        }
        .badge-current {
            background: #dbeafe;
            color: #1e40af;
        }
        .badge-pdf {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        .badge-download {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }
        .sidebar-footer {
            padding: 12px 16px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        .sidebar-footer-text {
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            text-align: center;
            line-height: 1.4;
        }

        /* Floating sidebar trigger button */
        .floating-sidebar-btn {
            position: fixed;
            bottom: 24px;
            left: 24px;
            z-index: 999;
            background: linear-gradient(135deg, #0b63d6 0%, #1e40af 100%);
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
            box-shadow: 0 4px 14px rgba(11, 99, 214, 0.4);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }
        .floating-sidebar-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(11, 99, 214, 0.5);
            background: linear-gradient(135deg, #094eb0 0%, #172554 100%);
        }

        /* --- KERTAS LAPORAN / DOKUMEN --- */
        .kertas-dokumen {
            width: 210mm;
            max-width: 95vw;
            min-height: 297mm;
            padding: 1.5cm 2cm 1.5cm 2cm;
            background: #ffffff;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            box-sizing: border-box;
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
            width: 55px;
            height: 55px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .header-text {
            text-align: center;
            flex-grow: 1;
        }
        .header-text h3 {
            margin: 0;
            font-size: 17px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #002266;
        }
        .header-text h1 {
            margin: 2px 0;
            font-size: 16px;
            font-weight: bold;
            color: #002266;
        }
        .header-text p {
            margin: 0;
            font-size: 9px;
            color: #002266;
            font-weight: 600;
        }
        .garis-kop {
            border: none;
            border-top: 2.5px solid #002266;
            border-bottom: 1px solid #002266;
            height: 4px;
            margin-top: 8px;
            margin-bottom: 12px;
        }

        /* --- JUDUL LAPORAN --- */
        .judul-laporan {
            text-align: center;
            color: #0f172a;
            font-size: 15px;
            font-weight: bold;
            margin: 4px 0 12px 0;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        /* --- SUMMARY KPI CARDS --- */
        .summary-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 14px;
        }
        .kpi-card {
            border-radius: 6px;
            padding: 8px 10px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            box-sizing: border-box;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .kpi-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.08);
        }
        .kpi-card .kpi-num {
            font-size: 22px;
            font-weight: 800;
            line-height: 1.1;
            font-family: Calibri, 'Segoe UI', Arial, sans-serif;
            margin: 0 0 3px 0;
        }
        .kpi-card .kpi-label {
            font-size: 9.5px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin: 0;
            white-space: nowrap;
        }

        .kpi-card.kpi-kk {
            background: linear-gradient(180deg, #ffffff 0%, #f0f6ff 100%);
            border-color: #bfdbfe;
            border-top: 3.5px solid #0b63d6;
        }
        .kpi-card.kpi-kk .kpi-num { color: #0b63d6; }

        .kpi-card.kpi-jiwa {
            background: linear-gradient(180deg, #ffffff 0%, #ecfdf5 100%);
            border-color: #bbf7d0;
            border-top: 3.5px solid #059669;
        }
        .kpi-card.kpi-jiwa .kpi-num { color: #059669; }

        .kpi-card.kpi-laki {
            background: linear-gradient(180deg, #ffffff 0%, #f0f9ff 100%);
            border-color: #bae6fd;
            border-top: 3.5px solid #0284c7;
        }
        .kpi-card.kpi-laki .kpi-num { color: #0284c7; }

        .kpi-card.kpi-perempuan {
            background: linear-gradient(180deg, #ffffff 0%, #fff1f2 100%);
            border-color: #fecdd3;
            border-top: 3.5px solid #e11d48;
        }
        .kpi-card.kpi-perempuan .kpi-num { color: #e11d48; }

        /* --- FILTER PANEL --- */
        .filter-panel {
            background-color: #f8fafc;
            border: 1px solid black;
            border-radius: 4px;
            padding: 8px 12px;
            margin-bottom: 12px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
        }
        .filter-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .filter-group label {
            font-size: 11px;
            font-weight: bold;
            color: #000000;
            white-space: nowrap;
        }
        .filter-control {
            padding: 4px 8px;
            border: 1px solid black;
            border-radius: 3px;
            font-size: 11px;
            background-color: #ffffff;
            color: #000000;
            outline: none;
        }

        .mode-btn-group {
            display: inline-flex;
            border: 1px solid black;
            border-radius: 3px;
            overflow: hidden;
            background-color: #ffffff;
        }
        .mode-btn {
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 600;
            border: none;
            background-color: transparent;
            color: #334155;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .mode-btn.active {
            background-color: #0b63d6;
            color: #ffffff;
        }

        /* --- TABEL DATA WARGA (DIPISAH PER WILAYAH RT) --- */
        .rt-table-section {
            margin-bottom: 22px;
            page-break-inside: auto;
        }
        .rt-section-header {
            background-color: #f1f5f9;
            border: 1px solid black;
            border-bottom: none;
            padding: 6px 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: Calibri, Arial, sans-serif;
        }
        .rt-section-header .rt-title {
            font-size: 13.5px;
            font-weight: bold;
            color: #0b63d6;
            letter-spacing: 0.3px;
        }
        .rt-section-header .rt-meta {
            font-size: 11.5px;
            font-weight: bold;
            color: #1e293b;
            background: #e2e8f0;
            padding: 2px 8px;
            border-radius: 3px;
            border: 1px solid #cbd5e1;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        .table-warga {
            width: 100%;
            border-collapse: collapse;
            font-family: Calibri, 'Segoe UI', Arial, sans-serif;
            font-size: 12.5px;
            background-color: #ffffff;
            border: 1px solid black;
        }
        .table-warga thead th {
            font-family: Calibri, 'Segoe UI', Arial, sans-serif;
            background-color: #0b63d6 !important;
            color: #ffffff !important;
            padding: 5px 3px;
            font-weight: bold;
            text-align: center;
            border: 1px solid black;
            white-space: nowrap;
            letter-spacing: 0.2px;
            font-size: 12px;
        }
        
        .table-warga thead th.rata-kiri {
            text-align: left !important;
            padding-left: 8px !important;
        }
        
        .table-warga tbody td {
            font-family: Calibri, 'Segoe UI', Arial, sans-serif;
            padding: 4px 3px;
            border: 1px solid black;
            vertical-align: middle;
            text-align: center;
            color: #000000;
            font-size: 12.5px;
        }
        .text-center {
            text-align: center !important;
        }
        .table-warga tbody tr.row-kk {
            background-color: #ffffff;
            font-weight: 600;
        }
        .table-warga tbody tr.row-kk:hover {
            background-color: #f8fafc;
        }
        .table-warga tbody tr.row-anggota {
            background-color: #fafafa;
            color: #334155;
        }
        .table-warga tbody tr.row-anggota:hover {
            background-color: #f1f5f9;
        }
        .table-warga tbody tr.divider-family td {
            border-top: 1.5px solid black;
        }

        .rata-kiri {
            text-align: left !important;
            padding-left: 8px !important;
            padding-right: 6px !important;
        }
        .table-warga tbody td.rata-kiri {
            font-size: 14px;
        }
        .table-warga tbody tr.row-kk td.rata-kiri {
            font-size: 14.5px;
            font-weight: bold;
            color: #000000;
        }
        .table-warga tbody tr.row-anggota td.rata-kiri {
            font-size: 13.5px;
            font-weight: 500;
            color: #1e293b;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 3px;
            font-size: 10.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            white-space: nowrap;
            border: 1px solid transparent;
        }
        .badge-kk { background-color: #dbeafe; color: #1e40af; border-color: #93c5fd; }
        .badge-istri { background-color: #fce7f3; color: #9d174d; border-color: #f9a8d4; }
        .badge-anak { background-color: #dcfce7; color: #166534; border-color: #86efac; }
        
        .badge-l { background-color: #e0f2fe; color: #0369a1; border-color: #7dd3fc; font-weight: bold; }
        .badge-p { background-color: #fdf2f8; color: #be185d; border-color: #f472b6; font-weight: bold; }

        .indent-anggota {
            display: inline-block;
            margin-left: 14px;
            color: #94a3b8;
            font-weight: normal;
        }

        /* Footer Keterangan Cetak */
        .footer-print {
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            font-size: 10px;
            color: #475569;
        }
        .footer-print .ttd-box {
            text-align: center;
            width: 150px;
        }
        .footer-print .ttd-space {
            height: 45px;
        }

        /* --- PRINT STYLING --- */
        @page {
            size: A4 portrait;
            margin-top: 1.5cm;
            margin-bottom: 1.5cm;
            margin-left: 2cm;
            margin-right: 2cm;
        }
        @media screen and (max-width: 768px) {
            body {
                padding: 10px 8px 80px;
            }
            .action-bar {
                width: 100%;
                max-width: 100%;
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
                margin-bottom: 10px;
            }
            .action-bar > div {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 6px;
                width: 100%;
            }
            .btn {
                justify-content: center;
                padding: 9px 10px;
                font-size: 11px;
                border-radius: 9px;
            }
            .kertas-dokumen {
                width: 100%;
                max-width: 100%;
                min-height: auto;
                padding: 14px 10px;
                border-radius: 10px;
                box-shadow: 0 4px 14px rgba(0,0,0,0.06);
            }
            .header-kop {
                gap: 8px;
                margin-bottom: 6px;
            }
            .logo-kop {
                width: 38px !important;
                height: 38px !important;
            }
            .header-text h3 {
                font-size: 11px !important;
                margin: 0;
            }
            .header-text h1 {
                font-size: 10px !important;
                margin: 1px 0;
            }
            .header-text p {
                font-size: 7.5px !important;
                margin: 0;
            }
            .judul-laporan {
                font-size: 12px;
                margin-bottom: 10px;
            }
            .summary-container {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 6px;
                margin-bottom: 10px;
            }
            .kpi-card {
                padding: 7px 6px;
            }
            .kpi-num {
                font-size: 15px !important;
            }
            .kpi-label {
                font-size: 8px !important;
            }
            .filter-panel {
                flex-direction: column;
                align-items: stretch;
                gap: 6px;
                padding: 8px;
            }
            .filter-group {
                width: 100%;
                justify-content: space-between;
            }
            .filter-control {
                flex: 1;
                min-width: 0;
                font-size: 10.5px;
            }
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .table-warga th {
                font-size: 9px;
                padding: 5px 3px;
                white-space: nowrap;
            }
            .table-warga td {
                font-size: 9.5px;
                padding: 4px 3px;
            }
            .rt-section-header {
                font-size: 10px;
                padding: 6px 8px;
            }
        }

        @media print {
            html, body {
                background: #ffffff !important;
                background-color: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                display: block !important;
                width: 100% !important;
            }
            .action-bar, .filter-panel, .sidebar-overlay, .sidebar-drawer, .floating-sidebar-btn {
                display: none !important;
            }
            .kertas-dokumen {
                width: 100% !important;
                max-width: 100% !important;
                min-height: auto !important;
                padding: 0 !important;
                margin: 0 !important;
                border: none !important;
                box-shadow: none !important;
                box-sizing: border-box !important;
            }
            .header-kop {
                width: 100% !important;
                box-sizing: border-box !important;
            }
            .garis-kop {
                width: 100% !important;
                box-sizing: border-box !important;
            }
            .judul-laporan {
                width: 100% !important;
                box-sizing: border-box !important;
            }
            .summary-container {
                width: 100% !important;
                box-sizing: border-box !important;
                gap: 8px !important;
                margin: 0 0 12px 0 !important;
            }
            .kpi-card {
                box-shadow: none !important;
                padding: 6px 8px !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                box-sizing: border-box !important;
            }
            .kpi-card .kpi-num {
                font-size: 16px !important;
            }
            .kpi-card .kpi-label {
                font-size: 8.5px !important;
            }
            .rt-table-section {
                width: 100% !important;
                margin-bottom: 18px !important;
                page-break-inside: auto !important;
                box-sizing: border-box !important;
            }
            .rt-section-header {
                width: 100% !important;
                background-color: #e2e8f0 !important;
                border: 1px solid #000000 !important;
                border-bottom: none !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                box-sizing: border-box !important;
            }
            .table-responsive {
                width: 100% !important;
                overflow: visible !important;
                margin: 0 !important;
                padding: 0 !important;
                box-sizing: border-box !important;
            }
            .table-warga {
                width: 100% !important;
                max-width: 100% !important;
                border: 1px solid #000000 !important;
                border-collapse: collapse !important;
                margin: 0 !important;
                box-sizing: border-box !important;
            }
            .table-warga thead th {
                background-color: #0b63d6 !important;
                color: #ffffff !important;
                border: 1px solid #000000 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .table-warga tbody td {
                border: 1px solid #000000 !important;
            }
            .table-warga tbody td.rata-kiri {
                font-size: 13.5px !important;
            }
            .table-warga tbody tr.row-kk td.rata-kiri {
                font-size: 14px !important;
            }
            .table-warga tr {
                page-break-inside: avoid;
                break-inside: avoid;
            }
            .footer-print {
                width: 100% !important;
                box-sizing: border-box !important;
            }
        }
    </style>
</head>
<body>

    @include('layouts.pdf-action-bar', [
        'title' => 'DATA KEPENDUDUKAN WARGA',
        'subtitle' => 'Cluster Orchid E • RT 02, RT 04, RT 05 RW 09',
        'icon' => 'fa-users',
        'backUrl' => route('warga.index'),
        'targetSelector' => '.kertas-dokumen',
        'filename' => 'Data-Kependudukan-Orchid-E.pdf',
    ])



    <!-- SIDEBAR DRAWER DAFTAR LAPORAN PDF -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
    <aside class="sidebar-drawer" id="sidebarDrawer" aria-label="Menu Dokumen PDF">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <div class="sidebar-logo">📑</div>
                <div>
                    <h2 class="sidebar-title">Daftar Dokumen PDF</h2>
                    <span class="sidebar-subtitle">RT 02, 04, 05 RW 09 Orchid E</span>
                </div>
            </div>
            <button type="button" class="sidebar-close-btn" onclick="toggleSidebar()" title="Tutup Menu (Esc)">✕</button>
        </div>

        <div class="sidebar-body">
            <div class="sidebar-section-title">LAPORAN KEPENDUDUKAN & WARGA</div>

            <a href="{{ route('warga.cetak-data') }}" class="sidebar-item active">
                <div class="sidebar-item-icon">👥</div>
                <div class="sidebar-item-content">
                    <div class="sidebar-item-title">
                        Data Kependudukan Warga
                        <span class="sidebar-badge badge-current">Aktif</span>
                    </div>
                    <div class="sidebar-item-desc">Master data kependudukan KK & anggota keluarga</div>
                </div>
            </a>

            @if($kartuKeluargas->isNotEmpty())
            <a href="{{ route('warga.kartu-iuran-pdf', $kartuKeluargas->first()->id) }}" target="_blank" class="sidebar-item">
                <div class="sidebar-item-icon">📑</div>
                <div class="sidebar-item-content">
                    <div class="sidebar-item-title">
                        Kartu IPL Warga (Versi 1)
                        <span class="sidebar-badge badge-pdf">Cetak Kartu</span>
                    </div>
                    <div class="sidebar-item-desc">Kartu Iuran model tabel 3 kolom (Jan-Apr, Mei-Ags, Sep-Des)</div>
                </div>
            </a>
            @endif

            <div class="sidebar-section-title">LAPORAN KEUANGAN & KAS RT</div>

            <a href="{{ route('riwayat-kas.cetak-pdf') }}" target="_blank" class="sidebar-item">
                <div class="sidebar-item-icon">📊</div>
                <div class="sidebar-item-content">
                    <div class="sidebar-item-title">
                        Laporan Kas RT
                        <span class="sidebar-badge badge-pdf">PDF / Cetak</span>
                    </div>
                    <div class="sidebar-item-desc">Catatan penerimaan & pengeluaran kas operasional RT</div>
                </div>
            </a>

            <a href="{{ route('riwayat-kas.cetak-pendapatan') }}" target="_blank" class="sidebar-item">
                <div class="sidebar-item-icon">⚖️</div>
                <div class="sidebar-item-content">
                    <div class="sidebar-item-title">
                        Laporan Neraca Keuangan
                        <span class="sidebar-badge badge-pdf">PDF / Cetak</span>
                    </div>
                    <div class="sidebar-item-desc">Rincian setoran IPL harian per warga</div>
                </div>
            </a>

            <a href="{{ route('riwayat-kas.cetak-status-warga') }}" target="_blank" class="sidebar-item">
                <div class="sidebar-item-icon">💵</div>
                <div class="sidebar-item-content">
                    <div class="sidebar-item-title">
                        Rekapitulasi Iuran (IPL)
                        <span class="sidebar-badge badge-pdf">A4 Landscape</span>
                    </div>
                    <div class="sidebar-item-desc">Tabel rekapitulasi iuran warga lengkap bulanan (12 Bulan)</div>
                </div>
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-footer-text">
                Rukun Tetangga RT 02, 04, 05 RW 09<br>
                <span style="color: #64748b; font-size: 10px;">Cluster Orchid E - Harvest City</span>
            </div>
        </div>
    </aside>

    <!-- KERTAS DOKUMEN -->
    <div class="kertas-dokumen">
        <!-- KOP SURAT RT RESMI -->
        <div class="header-kop">
            <img src="{{ asset('img/Logo_Kabupaten_Bekasi.jpg') }}" alt="Logo Pemda" class="logo-kop">
            <div class="header-text">
                <h3>RUKUN TETANGGA</h3>
                <h1>RT 02, RT 04, dan RT 05 RW 09 CLUSTER ORCHID E</h1>
                <p>HARVEST CITY, DESA CIKARAGEMAN, KEC. SETU, KAB. BEKASI - JAWA BARAT 17320</p>
            </div>
            <img src="{{ asset('img/harvest_city.jpg') }}" alt="Logo Harvest City" class="logo-kop">
        </div>
        <hr class="garis-kop">

        <!-- JUDUL LAPORAN -->
        <div class="judul-laporan">
            DATA KEPENDUDUKAN
        </div>

        <!-- KPI SUMMARY CARDS (RINGKASAN EKSEKUTIF) -->
        <div class="summary-container">
            <div class="kpi-card kpi-kk">
                <div class="kpi-num" id="kpi-kk">0</div>
                <div class="kpi-label">Total Kepala Keluarga</div>
            </div>
            <div class="kpi-card kpi-jiwa">
                <div class="kpi-num" id="kpi-jiwa">0</div>
                <div class="kpi-label">Total Jiwa / Warga</div>
            </div>
            <div class="kpi-card kpi-laki">
                <div class="kpi-num" id="kpi-laki">0</div>
                <div class="kpi-label">Laki-Laki (L)</div>
            </div>
            <div class="kpi-card kpi-perempuan">
                <div class="kpi-num" id="kpi-perempuan">0</div>
                <div class="kpi-label">Perempuan (P)</div>
            </div>
        </div>

        <!-- FILTER BAR INTERAKTIF -->
        <div class="filter-panel">
            <div class="filter-group">
                <label>Tampilan:</label>
                <div class="mode-btn-group">
                    <button type="button" class="mode-btn active" id="btn-mode-all" onclick="setMode('all')">Semua Anggota</button>
                    <button type="button" class="mode-btn" id="btn-mode-kk" onclick="setMode('kk')">Hanya KK</button>
                </div>
            </div>

            <div class="filter-group">
                <label for="filter-rt">Wilayah RT:</label>
                <select id="filter-rt" class="filter-control" onchange="onRtChange()">
                    <option value="all">Semua Wilayah RT (RT 02, 04, 05)</option>
                    <option value="02">RT 02 (E4 s/d E9)</option>
                    <option value="04">RT 04 (E10 s/d E13)</option>
                    <option value="05">RT 05 (E1a, E1b, E2a, E2b, E3b, E14)</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="filter-blok">Blok:</label>
                <select id="filter-blok" class="filter-control" onchange="renderTable()">
                    <option value="all">Semua Blok</option>
                </select>
            </div>

            <div class="filter-group" style="flex-grow: 1; justify-content: flex-end;">
                <label for="filter-search">Cari:</label>
                <input type="text" id="filter-search" class="filter-control" placeholder="Nama / No Rumah..." oninput="renderTable()" style="width: 150px;">
            </div>
        </div>

        <!-- CONTAINER TABEL DATA WARGA (DINAMIS DIBANGUN OLEH JAVASCRIPT) -->
        <div id="table-container"></div>

        <!-- FOOTER TANDA TANGAN PENGURUS RT -->
        <div class="footer-print">
            <div>
                Dicetak pada: <strong>{{ now()->translatedFormat('d F Y, H:i') }} WIB</strong><br>
                Sumber: Sistem Informasi Rukun Tetangga Cluster Orchid E
            </div>
            <div style="display: flex; gap: 30px;">
                <div class="ttd-box">
                    Mengetahui,<br>
                    <strong>Ketua RT / Pengurus</strong>
                    <div class="ttd-space"></div>
                    <strong>( {{ $rtProfile->ketua_name ?? 'Purwanto' }} )</strong>
                </div>
                <div class="ttd-box">
                    Bekasi, {{ now()->translatedFormat('d F Y') }}<br>
                    <strong>Bendahara RT</strong>
                    <div class="ttd-space"></div>
                    <strong>( {{ $rtProfile->bendahara_name ?? 'Kamdono' }} )</strong>
                </div>
            </div>
        </div>
    </div>

    @php
        $jsData = $kartuKeluargas->map(function($kk, $idx) {
            $blok = $kk->blok ?: '';
            $noRumah = $kk->nomor_rumah ?: '';
            $house = trim($kk->house_number ?? '');

            if (!$blok || !$noRumah) {
                if ($house && preg_match('/(?:Blok\s+)?([A-Za-z0-9]+)\s*(?:No\.?|Nomor)?\s*([0-9A-Za-z\.\/\-]+)?/i', $house, $parts)) {
                    if (!$blok) $blok = $parts[1] ?? 'OE';
                    if (!$noRumah) $noRumah = isset($parts[2]) ? 'No. ' . ltrim(trim($parts[2]), 'No. no. ') : $house;
                }
            }

            // Normalisasi nama blok (buang prefix Blok jika ada untuk tampilan ringkas di tabel)
            $cleanBlok = preg_replace('/^Blok\s+/i', '', $blok ?: 'OE');

            // Ekstrak nomor RT
            $rt = '02';
            if ($kk->rt) {
                if (preg_match('/(?:RT\.?\s*)?0*(\d+)/i', $kk->rt, $m)) {
                    $rt = str_pad($m[1], 2, '0', STR_PAD_LEFT);
                }
            } elseif ($kk->rt_rw && preg_match('/(?:RT\.?\s*0*(\d+))/i', $kk->rt_rw, $m)) {
                $rt = str_pad($m[1], 2, '0', STR_PAD_LEFT);
            } else {
                // Infer RT dari Blok (Sesuai Cluster Orchid E)
                $bUpper = strtoupper($cleanBlok);
                if (in_array($bUpper, ['E4', 'E5', 'E6', 'E7', 'E8', 'E9'])) {
                    $rt = '02';
                } elseif (in_array($bUpper, ['E10', 'E11', 'E12', 'E13'])) {
                    $rt = '04';
                } elseif (in_array($bUpper, ['E1A', 'E1B', 'E2A', 'E2B', 'E3B', 'E14'])) {
                    $rt = '05';
                } else {
                    $rt = '02';
                }
            }

            $anggota = $kk->wargas->map(function($w) {
                $gender = (strtoupper(substr($w->gender ?? 'L', 0, 1)) === 'P') ? 'P' : 'L';
                $rel = $w->relation ?: ($w->is_head_of_family ? 'Kepala Keluarga' : 'Anggota');
                return [
                    'nama' => $w->name,
                    'hubungan' => $rel,
                    'jk' => $gender,
                ];
            });

            if ($anggota->isEmpty()) {
                $anggota->push([
                    'nama' => $kk->kepalaKeluarga?->name ?? 'Warga RT',
                    'hubungan' => 'Kepala Keluarga',
                    'jk' => 'L',
                ]);
            }

            return [
                'no' => $idx + 1,
                'rt' => $rt,
                'blok' => $cleanBlok,
                'no_rumah' => $noRumah,
                'anggota' => $anggota,
            ];
        });
    @endphp

    <script>
        // MASTER DATA WARGA REAL DATABASE
        const allData = @json($jsData);

        // Metadata Wilayah RT Sesuai Cluster Orchid E
        const rtDefinitions = [
            { rt: '02', title: 'WILAYAH RT 02 / RW 09', labelBlok: 'E4 s/d E9', bloks: ['E4', 'E5', 'E6', 'E7', 'E8', 'E9'] },
            { rt: '04', title: 'WILAYAH RT 04 / RW 09', labelBlok: 'E10 s/d E13', bloks: ['E10', 'E11', 'E12', 'E13'] },
            { rt: '05', title: 'WILAYAH RT 05 / RW 09', labelBlok: 'E1a, E1b, E2a, E2b, E3b, E14', bloks: ['E1a', 'E1b', 'E2a', 'E2b', 'E3b', 'E14'] }
        ];

        let currentMode = 'all'; // 'all' (Semua Anggota) atau 'kk' (Hanya KK)

        function setMode(mode) {
            currentMode = mode;
            document.getElementById('btn-mode-all').classList.toggle('active', mode === 'all');
            document.getElementById('btn-mode-kk').classList.toggle('active', mode === 'kk');
            renderTable();
        }

        function onRtChange() {
            const rtVal = document.getElementById('filter-rt').value;
            const blokSelect = document.getElementById('filter-blok');
            
            // Simpan pilihan blok saat ini jika masih relevan
            const currentBlok = blokSelect.value;
            blokSelect.innerHTML = '<option value="all">Semua Blok</option>';

            let availableBloks = [];
            if (rtVal === 'all') {
                rtDefinitions.forEach(def => {
                    availableBloks = availableBloks.concat(def.bloks);
                });
                // Ekstrak juga blok unik dari allData
                allData.forEach(d => {
                    if (d.blok && !availableBloks.includes(d.blok)) availableBloks.push(d.blok);
                });
            } else {
                const found = rtDefinitions.find(d => d.rt === rtVal);
                if (found) availableBloks = [...found.bloks];
                allData.filter(d => d.rt === rtVal).forEach(d => {
                    if (d.blok && !availableBloks.includes(d.blok)) availableBloks.push(d.blok);
                });
            }

            // Hapus duplikat dan urutkan
            availableBloks = [...new Set(availableBloks)].sort();

            availableBloks.forEach(b => {
                const opt = document.createElement('option');
                opt.value = b;
                opt.textContent = 'Blok ' + b;
                if (b === currentBlok) opt.selected = true;
                blokSelect.appendChild(opt);
            });

            renderTable();
        }

        function getBadgeHubungan(hubungan) {
            const h = (hubungan || '').toLowerCase();
            if (h.includes('kepala') || h === 'kk') {
                return '<span class="badge badge-kk">KEPALA KELUARGA</span>';
            } else if (h.includes('istri')) {
                return '<span class="badge badge-istri">ISTRI</span>';
            } else if (h.includes('anak')) {
                return '<span class="badge badge-anak">ANAK</span>';
            }
            return `<span class="badge" style="background-color: #f1f5f9; color: #475569; border-color: #cbd5e1;">${(hubungan || '-').toUpperCase()}</span>`;
        }

        function getBadgeJk(jk) {
            const val = (jk || 'L').toUpperCase();
            if (val === 'L' || val === 'LAKI-LAKI') {
                return '<span style="font-weight: bold; color: #0b63d6;">L</span>';
            } else {
                return '<span style="font-weight: bold; color: #db2777;">P</span>';
            }
        }

        function updateKpi(filteredKks) {
            let totalKk = filteredKks.length;
            let totalJiwa = 0;
            let totalLaki = 0;
            let totalPerempuan = 0;

            filteredKks.forEach(item => {
                if (currentMode === 'kk') {
                    totalJiwa += 1;
                    const kkPerson = item.anggota.find(a => (a.hubungan || '').toLowerCase().includes('kepala')) || item.anggota[0];
                    if (kkPerson) {
                        const jk = (kkPerson.jk || 'L').toUpperCase();
                        if (jk === 'P' || jk === 'PEREMPUAN') totalPerempuan++;
                        else totalLaki++;
                    }
                } else {
                    totalJiwa += item.anggota.length;
                    item.anggota.forEach(a => {
                        const jk = (a.jk || 'L').toUpperCase();
                        if (jk === 'P' || jk === 'PEREMPUAN') totalPerempuan++;
                        else totalLaki++;
                    });
                }
            });

            document.getElementById('kpi-kk').textContent = totalKk;
            document.getElementById('kpi-jiwa').textContent = totalJiwa;
            document.getElementById('kpi-laki').textContent = totalLaki;
            document.getElementById('kpi-perempuan').textContent = totalPerempuan;
        }

        function renderTable() {
            const rtVal = document.getElementById('filter-rt').value;
            const blokVal = document.getElementById('filter-blok').value;
            const searchVal = (document.getElementById('filter-search').value || '').trim().toLowerCase();
            const container = document.getElementById('table-container');

            container.innerHTML = '';

            // 1. Filter Data
            const filteredData = allData.filter(item => {
                // Filter RT
                if (rtVal !== 'all' && item.rt !== rtVal) return false;

                // Filter Blok
                if (blokVal !== 'all' && item.blok !== blokVal) return false;

                // Filter Cari (Nama Warga atau Nomor Rumah atau Blok)
                if (searchVal) {
                    const matchBlok = (item.blok || '').toLowerCase().includes(searchVal);
                    const matchRumah = (item.no_rumah || '').toLowerCase().includes(searchVal);
                    const matchNama = item.anggota.some(a => (a.nama || '').toLowerCase().includes(searchVal));
                    if (!matchBlok && !matchRumah && !matchNama) return false;
                }

                return true;
            });

            // Update KPI Cards berdasarkan data yang terfilter
            updateKpi(filteredData);

            if (filteredData.length === 0) {
                container.innerHTML = `
                    <div style="text-align: center; padding: 40px 20px; background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 6px; color: #64748b;">
                        🔍 Data warga tidak ditemukan untuk kombinasi filter ini.
                    </div>
                `;
                return;
            }

            // Tentukan RT group yang akan ditampilkan
            let activeRtDefs = [];
            if (rtVal === 'all') {
                activeRtDefs = rtDefinitions;
            } else {
                const found = rtDefinitions.find(d => d.rt === rtVal);
                if (found) activeRtDefs = [found];
                else activeRtDefs = [{ rt: rtVal, title: `WILAYAH RT ${rtVal} / RW 09`, labelBlok: blokVal, bloks: [blokVal] }];
            }

            // Format Header Tabel
            let theadHtml = '';
            if (currentMode === 'kk') {
                theadHtml = `
                    <tr>
                        <th style="width: 32px;">NO</th>
                        <th style="width: 50px;">RT</th>
                        <th style="width: 60px;">BLOK</th>
                        <th style="width: 50px;">N.R</th>
                        <th class="rata-kiri">NAMA KEPALA KELUARGA</th>
                        <th style="width: 45px;">L/P</th>
                    </tr>
                `;
            } else {
                theadHtml = `
                    <tr>
                        <th style="width: 32px;">NO</th>
                        <th style="width: 50px;">RT</th>
                        <th style="width: 60px;">BLOK</th>
                        <th style="width: 50px;">N.R</th>
                        <th class="rata-kiri">NAMA LENGKAP WARGA</th>
                        <th style="width: 45px;">L/P</th>
                    </tr>
                `;
            }

            // Render per Section RT
            activeRtDefs.forEach(rtDef => {
                const rtItems = filteredData.filter(item => item.rt === rtDef.rt);
                if (rtItems.length === 0) return;

                let rtJiwaCount = 0;
                rtItems.forEach(kk => {
                    rtJiwaCount += (currentMode === 'kk' ? 1 : kk.anggota.length);
                });

                const sectionDiv = document.createElement('div');
                sectionDiv.className = 'rt-table-section';

                let rowsHtml = '';
                let displayCounter = 1;

                rtItems.forEach((item, index) => {
                    const isFirstInTable = (index === 0);
                    const cleanRumah = (item.no_rumah || '').replace(/^No\.\s*/i, '');

                    if (currentMode === 'kk') {
                        const kkPerson = item.anggota.find(a => (a.hubungan || '').toLowerCase().includes('kepala')) || item.anggota[0];
                        rowsHtml += `
                            <tr class="row-kk">
                                <td class="text-center" style="font-weight: bold;">${displayCounter++}</td>
                                <td class="text-center">${item.rt}</td>
                                <td class="text-center" style="font-weight: bold; color: #0b63d6;">${item.blok}</td>
                                <td class="text-center">${cleanRumah}</td>
                                <td class="rata-kiri" style="font-weight: bold; color: #000000;">${kkPerson.nama}</td>
                                <td class="text-center">${getBadgeJk(kkPerson.jk)}</td>
                            </tr>
                        `;
                    } else {
                        const totalAnggota = item.anggota.length;
                        const rowspanAttr = totalAnggota > 1 ? ` rowspan="${totalAnggota}"` : '';

                        item.anggota.forEach((person, personIdx) => {
                            const isKK = (person.hubungan || '').toLowerCase().includes('kepala');
                            const rowClass = isKK ? 'row-kk' : 'row-anggota';
                            const dividerClass = (personIdx === 0 && !isFirstInTable) ? ' divider-family' : '';

                            let namaDisplay = person.nama;
                            if (!isKK) {
                                namaDisplay = `<span class="indent-anggota">↳</span> ${person.nama}`;
                            }

                            if (personIdx === 0) {
                                rowsHtml += `
                                    <tr class="${rowClass}${dividerClass}">
                                        <td${rowspanAttr} class="text-center" style="font-weight: bold; vertical-align: middle;">${displayCounter++}</td>
                                        <td${rowspanAttr} class="text-center" style="vertical-align: middle;">${item.rt}</td>
                                        <td${rowspanAttr} class="text-center" style="font-weight: bold; color: #0b63d6; vertical-align: middle;">${item.blok}</td>
                                        <td${rowspanAttr} class="text-center" style="vertical-align: middle;">${cleanRumah}</td>
                                        <td class="rata-kiri" style="font-weight: bold; color: #000000;">${namaDisplay}</td>
                                        <td class="text-center">${getBadgeJk(person.jk)}</td>
                                    </tr>
                                `;
                            } else {
                                rowsHtml += `
                                    <tr class="${rowClass}">
                                        <td class="rata-kiri" style="color: #334155;">${namaDisplay}</td>
                                        <td class="text-center">${getBadgeJk(person.jk)}</td>
                                    </tr>
                                `;
                            }
                        });
                    }
                });

                sectionDiv.innerHTML = `
                    <div class="rt-section-header">
                        <div class="rt-title">
                            🏢 ${rtDef.title} <span style="font-size: 11px; color: #475569; font-weight: normal;">(Blok ${rtDef.labelBlok})</span>
                        </div>
                        <div class="rt-meta">
                            ${rtItems.length} KK (${rtJiwaCount} Jiwa)
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table-warga">
                            <thead>
                                ${theadHtml}
                            </thead>
                            <tbody>
                                ${rowsHtml}
                            </tbody>
                        </table>
                    </div>
                `;

                container.appendChild(sectionDiv);
            });
        }

        // Inisialisasi awal
        onRtChange();
        renderTable();

        // Toggle Sidebar Drawer
        function toggleSidebar() {
            const drawer = document.getElementById('sidebarDrawer');
            const overlay = document.getElementById('sidebarOverlay');
            if (!drawer || !overlay) return;
            const isOpen = drawer.classList.contains('active');
            if (isOpen) {
                drawer.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            } else {
                drawer.classList.add('active');
                overlay.classList.add('active');
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const drawer = document.getElementById('sidebarDrawer');
                const overlay = document.getElementById('sidebarOverlay');
                if (drawer && drawer.classList.contains('active')) {
                    drawer.classList.remove('active');
                    overlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            }
        });
    </script>
</body>
</html>
