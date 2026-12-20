@extends('admin.layouts.app')
@section('title')
    {{$title}}
@endsection
@push('css')
    @include('admin.dinkes.main._page_back_nav_styles')
    <style>
        .sub-assessment-hero-card {
            position: relative;
            z-index: 2;
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.03);
            overflow: hidden;
        }

        .sub-assessment-hero-header {
            padding: 1.5rem 1.75rem;
            background: linear-gradient(to right, #ffffff, #f8fafc);
            border-bottom: 1px solid #f1f5f9;
        }

        .hero-title-group h4 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.01em;
        }

        .hero-meta-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 600;
            background: #f1f5f9;
            color: #475569;
            margin-right: 6px;
            margin-bottom: 6px;
        }

        .hero-meta-badge i {
            font-size: 0.75rem;
            color: #0284c7;
        }

        .badge-status-open {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
            padding: 6px 14px;
            font-size: 0.82rem;
            font-weight: 700;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-status-closed {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 6px 14px;
            font-size: 0.82rem;
            font-weight: 700;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-triwulan {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 700;
            background: #e0f2fe;
            color: #0284c7;
            border: 1px solid #bae6fd;
            white-space: nowrap;
        }

        .badge-year {
            display: inline-block;
            font-size: 1rem;
            font-weight: 700;
            color: #1e293b;
            letter-spacing: 0.02em;
            line-height: 1;
            margin-bottom: 4px;
        }

        .cluster-subtitle {
            font-size: 0.82rem;
            font-weight: 500;
            color: #64748b;
            margin-top: 2px;
        }

        .badge-triwulan-header {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 0.82rem;
            font-weight: 700;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            margin-right: 6px;
            margin-bottom: 6px;
        }

        /* Modern Table Styles */
        .sub-assessment-table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }

        .sub-assessment-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 0.85rem 0.75rem;
            border-top: none;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .sub-assessment-table tbody tr {
            transition: background-color 0.15s ease;
        }

        .sub-assessment-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .sub-assessment-table td {
            padding: 0.95rem 0.75rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.85rem;
        }

        .cluster-name-badge {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .cluster-icon-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .cluster-name-badge span {
            font-weight: 700;
            color: #1e293b;
            font-size: 0.95rem;
            display: block;
        }

        .progress-box {
            width: 100%;
            max-width: 220px;
        }

        .progress-item-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: #475569;
            margin-bottom: 3px;
        }

        .progress-custom-bar {
            height: 6px;
            background: #e2e8f0;
            border-radius: 9999px;
            overflow: hidden;
            margin-bottom: 6px;
        }

        .progress-fill-primary {
            height: 100%;
            background: #0284c7;
            border-radius: 9999px;
        }

        .progress-fill-success {
            height: 100%;
            background: #059669;
            border-radius: 9999px;
        }

        .score-pill-container {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .score-value {
            font-size: 1.05rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
        }

        .badge-index-baik {
            background: #dcfce7;
            color: #15803d;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            display: inline-block;
            width: fit-content;
        }

        .badge-index-sedang {
            background: #fef3c7;
            color: #b45309;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            display: inline-block;
            width: fit-content;
        }

        .badge-index-kurang {
            background: #fee2e2;
            color: #b91c1c;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            display: inline-block;
            width: fit-content;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-pill-success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .status-pill-info {
            background: #f0f9ff;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }

        .status-pill-warning {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .status-pill-danger {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .btn-action-penilaian {
            background: #10b981;
            color: #ffffff !important;
            font-weight: 600;
            font-size: 0.8rem;
            padding: 6px 14px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
            transition: all 0.2s ease;
        }

        .btn-action-penilaian:hover {
            background: #059669;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(16, 185, 129, 0.3);
        }

        .btn-action-export {
            background: #0284c7;
            color: #ffffff !important;
            font-weight: 600;
            font-size: 0.8rem;
            padding: 6px 14px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 4px rgba(2, 132, 199, 0.2);
            transition: all 0.2s ease;
        }

        .btn-action-export:hover {
            background: #0369a1;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(2, 132, 199, 0.3);
        }

        /* Quick Action Hub Styles */
        .hub-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            transition: all 0.2s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }
        .hub-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
        }
        .hub-card-warning {
            border-left: 5px solid #f59e0b !important;
        }
        .hub-card-danger {
            border-left: 5px solid #ef4444 !important;
        }
        .hub-icon-circle {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        /* Modal Filter Pills */
        .cluster-filter-btn {
            border-radius: 20px;
            padding: 4px 14px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            transition: all 0.15s ease;
            cursor: pointer;
        }
        .cluster-filter-btn:hover {
            background: #f1f5f9;
            color: #1e293b;
        }
        .cluster-filter-btn.active {
            background: #0284c7;
            color: #ffffff;
            border-color: #0284c7;
        }
        .unified-modal-table {
            table-layout: fixed !important;
            width: 100% !important;
        }
        .unified-modal-table th {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: #f8fafc;
            color: #475569;
            padding: 12px 14px;
            border-bottom: 2px solid #e2e8f0;
            vertical-align: middle !important;
            white-space: normal !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
        }
        .unified-modal-table td {
            font-size: 0.82rem;
            padding: 12px 14px;
            vertical-align: middle !important;
            border-bottom: 1px solid #f1f5f9;
            white-space: normal !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
        }

        /* ── Badge Klaster di dalam Modal agar tidak overflow / overlap ke kolom Indikator ── */
        .unified-modal-table .badge-cluster {
            white-space: normal !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
            display: inline-block !important;
            max-width: 100% !important;
            line-height: 1.35 !important;
            text-align: left !important;
            padding: 5px 8px !important;
            border-radius: 6px !important;
        }

        /* ── Truncate teks panjang di kolom Indikator ── */
        .ind-name-truncate {
            display: block;
            white-space: normal !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
            line-height: 1.45;
        }
        .btn-expand-ind {
            display: none !important;
        }

        /* ── Kolom Aksi: proporsional & menyatu rata sempurna dengan tabel (tanpa sticky/shadow yg merusak layout) ── */
        .unified-modal-table th.col-aksi,
        .unified-modal-table td.col-aksi {
            text-align: center;
            vertical-align: middle !important;
            white-space: normal !important;
        }
        .unified-modal-table th.col-aksi {
            background: #f8fafc;
        }
        .unified-modal-table tr.bg-approved,
        .unified-modal-table tr.bg-approved td {
            background-color: #ecfdf5 !important;
        }
        .unified-modal-table tr.bg-rejected,
        .unified-modal-table tr.bg-rejected td {
            background-color: #fef2f2 !important;
        }

        .gap-1 { gap: 4px !important; }
        .gap-2 { gap: 8px !important; }
        .gap-3 { gap: 12px !important; }

        /* Modal Z-Index & Stacking Context Fix */
        .modal-backdrop {
            z-index: 1050 !important;
        }
        .modal-backdrop.modal-backdrop-stack {
            z-index: 1075 !important;
        }
        .modal-backdrop.modal-backdrop-doc {
            z-index: 1065 !important;
        }
        #unifiedValidationModal,
        #puskesmasRevisionModal {
            z-index: 1060 !important;
        }
        #unifiedValidationModal .modal-dialog,
        #puskesmasRevisionModal .modal-dialog {
            z-index: 1061 !important;
            max-width: 95vw !important;
            margin: 1.5rem auto !important;
        }
        #docPreviewModal {
            z-index: 1070 !important;
        }
        #docPreviewModal .modal-dialog {
            z-index: 1071 !important;
        }
        #rejectReasonModal {
            z-index: 1080 !important;
        }
        #rejectReasonModal .modal-dialog {
            z-index: 1081 !important;
        }
        #create {
            z-index: 1060 !important;
        }

        /* Mobile Card View untuk Tabel Klaster & Perbaikan Modal di HP */
        @media (max-width: 767.98px) {
            .sub-assessment-hero-header {
                padding: 1rem !important;
            }
            .hero-title-group h4 {
                font-size: 1.05rem !important;
            }
            .sub-assessment-hero-card > .table-responsive {
                overflow-x: visible !important;
            }
            .sub-assessment-table,
            .sub-assessment-table tbody {
                display: block;
                width: 100%;
            }
            .sub-assessment-table thead {
                display: none !important;
            }
            .sub-assessment-table tbody {
                padding: 0 0.75rem 0.75rem 0.75rem;
                background: #f8fafc;
            }
            .sub-assessment-table tbody tr {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 14px;
                padding: 14px;
                margin-bottom: 12px;
                box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            }
            .sub-assessment-table tbody tr td {
                display: block;
                padding: 0 !important;
                border: none !important;
                text-align: left !important;
            }
            .sub-assessment-table tbody tr td:nth-child(1) {
                grid-column: 1 / -1;
                padding-bottom: 10px !important;
                border-bottom: 1px solid #f1f5f9 !important;
            }
            .sub-assessment-table tbody tr td:nth-child(2) {
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
            .sub-assessment-table tbody tr td:nth-child(2)::before {
                content: "Tahun / Triwulan";
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #64748b;
                margin-bottom: 4px;
            }
            .sub-assessment-table tbody tr td:nth-child(2) > .d-flex {
                align-items: flex-start !important;
                flex-direction: row !important;
                flex-wrap: wrap;
                gap: 6px !important;
            }
            .sub-assessment-table tbody tr td:nth-child(6) {
                display: flex;
                flex-direction: column;
                align-items: flex-end;
                justify-content: center;
            }
            .sub-assessment-table tbody tr td:nth-child(6)::before {
                content: "Status";
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #64748b;
                margin-bottom: 4px;
            }
            .sub-assessment-table tbody tr td:nth-child(3) {
                grid-column: 1 / -1;
                background: #f8fafc;
                border-radius: 10px;
                padding: 10px 12px !important;
            }
            .sub-assessment-table tbody tr td:nth-child(3) .progress-box {
                max-width: 100% !important;
            }
            .sub-assessment-table tbody tr td:nth-child(4),
            .sub-assessment-table tbody tr td:nth-child(5) {
                background: #f8fafc;
                border-radius: 10px;
                padding: 10px 12px !important;
            }
            .sub-assessment-table tbody tr td:nth-child(4)::before {
                content: "Nilai Tervalidasi";
                display: block;
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #059669;
                margin-bottom: 4px;
            }
            .sub-assessment-table tbody tr td:nth-child(5)::before {
                content: "Nilai Self Assessment";
                display: block;
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #0284c7;
                margin-bottom: 4px;
            }
            .sub-assessment-table tbody tr td:nth-child(7) {
                grid-column: 1 / -1;
                padding-top: 6px !important;
                border-top: 1px dashed #e2e8f0 !important;
            }
            .sub-assessment-table tbody tr td:nth-child(7) .d-flex,
            .sub-assessment-table tbody tr td:nth-child(7) > div {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: wrap;
                gap: 8px !important;
                width: 100%;
            }
            .sub-assessment-table tbody tr td:nth-child(7) a.btn,
            .sub-assessment-table tbody tr td:nth-child(7) .btn-action-penilaian,
            .sub-assessment-table tbody tr td:nth-child(7) .btn-action-export {
                flex: 1 1 0;
                justify-content: center;
                padding: 9px 12px !important;
                font-size: 0.84rem !important;
            }

            /* Perbaikan Modal Antrean Validasi & Revisi di HP */
            #unifiedValidationModal .modal-dialog,
            #puskesmasRevisionModal .modal-dialog {
                max-width: calc(100vw - 1rem) !important;
                margin: 0.5rem auto !important;
            }
            #unifiedValidationModal .modal-header,
            #puskesmasRevisionModal .modal-header {
                padding: 0.9rem 1rem !important;
            }
            #unifiedValidationModal .modal-body,
            #puskesmasRevisionModal .modal-body {
                padding: 0.9rem !important;
                min-height: 300px !important;
            }
            #unifiedValidationModal .modal-footer,
            #puskesmasRevisionModal .modal-footer {
                padding: 0.85rem 1rem !important;
                flex-direction: column-reverse;
                align-items: stretch !important;
                gap: 8px;
            }
            #unifiedValidationModal .modal-footer .btn,
            #puskesmasRevisionModal .modal-footer .btn {
                width: 100%;
            }
            #unifiedTabs {
                display: flex !important;
                flex-wrap: wrap;
                gap: 6px;
                padding-bottom: 10px;
            }
            #unifiedTabs .nav-item {
                margin-right: 0 !important;
                flex: 1 1 auto;
            }
            #unifiedTabs .nav-link {
                text-align: center;
                font-size: 0.82rem;
                padding: 0.5rem 0.75rem !important;
            }
            /* Ubah tabel di dalam Modal Validasi & Revisi menjadi Card Mobile tanpa scroll horizontal */
            #unifiedValidationModal .table-responsive,
            #puskesmasRevisionModal .table-responsive {
                overflow-x: visible !important;
            }
            .unified-modal-table,
            .unified-modal-table tbody {
                display: block !important;
                width: 100% !important;
                min-width: 0 !important;
                table-layout: auto !important;
            }
            .unified-modal-table thead {
                display: none !important;
            }
            .unified-modal-table tbody tr {
                display: block;
                width: 100%;
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                margin-bottom: 10px;
                padding: 12px;
                box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
            }
            .unified-modal-table tbody tr td {
                display: block;
                width: 100% !important;
                min-width: 0 !important;
                padding: 4px 0 !important;
                border: none !important;
                text-align: left !important;
            }
            .unified-modal-table tbody tr td[colspan] {
                text-align: center !important;
                padding: 20px 10px !important;
            }
            /* Baris 1: Klaster + Kode/Nama Indikator */
            .unified-modal-table tbody tr td:nth-child(1) {
                padding-bottom: 6px !important;
            }
            .unified-modal-table tbody tr td:nth-child(2) {
                padding-bottom: 8px !important;
                border-bottom: 1px solid #f1f5f9 !important;
                margin-bottom: 6px;
            }
            /* Baris 3 & seterusnya: Input / Catatan / Dokumen */
            .unified-modal-table tbody tr td:nth-child(3),
            .unified-modal-table tbody tr td:nth-child(4),
            #revisedTable tbody tr td:nth-child(5) {
                background: #f8fafc;
                border-radius: 8px;
                padding: 8px 10px !important;
                margin-top: 6px;
            }
            #pendingTable tbody tr td:nth-child(3)::before {
                content: "Input Puskesmas";
                display: block;
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #64748b;
                margin-bottom: 3px;
            }
            #pendingTable tbody tr td:nth-child(4)::before {
                content: "Bukti Dokumen";
                display: block;
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #0284c7;
                margin-bottom: 3px;
            }
            #revisedTable tbody tr td:nth-child(3)::before {
                content: "Input Perbaikan";
                display: block;
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #059669;
                margin-bottom: 3px;
            }
            #revisedTable tbody tr td:nth-child(4)::before {
                content: "Catatan Penolakan Dinkes";
                display: block;
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #dc2626;
                margin-bottom: 3px;
            }
            #revisedTable tbody tr td:nth-child(5)::before {
                content: "Bukti Dokumen";
                display: block;
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #0284c7;
                margin-bottom: 3px;
            }
            #puskesmasRejectedTable tbody tr td:nth-child(3)::before {
                content: "Input Sebelumnya";
                display: block;
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #64748b;
                margin-bottom: 3px;
            }
            #puskesmasRejectedTable tbody tr td:nth-child(4)::before {
                content: "Catatan Penolakan / Arahan Revisi";
                display: block;
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #dc2626;
                margin-bottom: 3px;
            }
            .unified-modal-table tbody tr td.col-aksi {
                margin-top: 8px;
                padding-top: 8px !important;
                border-top: 1px dashed #e2e8f0 !important;
                display: flex;
                flex-wrap: wrap;
                gap: 6px;
                justify-content: flex-start;
            }
            .unified-modal-table tbody tr td.col-aksi .btn {
                flex: 1 1 auto;
                justify-content: center;
            }
        }
    </style>
@endpush

@section('content')
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--8 pb-6" style="position: relative; z-index: 2;">

        @php
            $nav = session('assessment_nav', []);
            $params = [];
            if (!empty($nav['page'])) {
                $params['page'] = $nav['page'];
            }
            if (!empty($nav['search'])) {
                $params['search'] = $nav['search'];
            }
            $backUrl = route('admin.main.assessment.index', $params);
            if (!empty($nav['last_id'])) {
                $backUrl .= '#puskesmas-' . $nav['last_id'];
            }
        @endphp

        <div class="mb-4">
            @include('admin.dinkes.main._page_back_nav', [
                'backUrl' => $backUrl,
                'breadcrumbTitle' => $title,
            ])
        </div>

        <!-- Hero Information Card -->
        <div class="sub-assessment-hero-card mb-4">
            <div class="sub-assessment-hero-header">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                            <span class="hero-meta-badge">
                                <i class="fas fa-calendar-alt"></i> Tahun {{ $data->year }}
                            </span>
                            <span class="badge-triwulan-header">
                                <i class="fas fa-calendar-check"></i> Triwulan {{ $data->type }}
                                @php
                                    $twMonths = [1 => 'Jan – Mar', 2 => 'Apr – Jun', 3 => 'Jul – Sep', 4 => 'Okt – Des'];
                                @endphp
                                <span class="font-weight-normal" style="font-size:0.73rem;">({{ $twMonths[$data->type] ?? '' }})</span>
                            </span>
                            <span class="hero-meta-badge">
                                <i class="fas fa-hashtag"></i> ID: {{ $data->id }}
                            </span>
                            @if ($data->admins && $data->admins->region)
                                <span class="hero-meta-badge">
                                    <i class="fas fa-map-marker-alt"></i> {{ $data->admins->region->name }}
                                </span>
                            @endif
                        </div>
                        <h4 class="mb-1 text-dark">
                            @if ($data->admins)
                                <i class="fas fa-clinic-medical text-primary mr-1"></i> {{ $data->admins->name }} 
                                <small class="text-muted font-weight-normal">({{ $data->admins->code }})</small>
                            @else
                                <i class="fas fa-file-alt text-primary mr-1"></i> {{ $title }}
                            @endif
                        </h4>
                        <small class="text-muted">List lembar kerja dan penilaian per klaster indikator kinerja &mdash; <strong>Laporan Triwulan {{ $data->type }} Tahun {{ $data->year }}</strong></small>
                    </div>

                    <div class="mt-3 mt-md-0 text-md-right">
                        @if($data->is_open == 1)
                            <span class="badge-status-open">
                                <i class="fas fa-lock-open"></i> PERIODE TERBUKA (OPEN)
                            </span>
                        @else
                            <span class="badge-status-closed">
                                <i class="fas fa-lock"></i> PERIODE DITUTUP (CLOSED)
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Action Hub -->
            <div class="p-3 bg-light border-bottom">
                @hasanyrole('SuperAdmin|Kabupaten')
                    <div class="row align-items-stretch">
                        <!-- Kartu 1: Antrean Validasi (Dinkes) -->
                        <div class="col-12 col-md-6 mb-2 mb-md-0">
                            <div class="hub-card hub-card-warning p-3 h-100 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="hub-icon-circle mr-3" style="background: #fef3c7; color: #d97706;">
                                        <i class="fas fa-clipboard-check"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted font-weight-bold" style="font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.5px;">Antrean Validasi (Semua Klaster)</div>
                                        <h4 class="mb-0 font-weight-bold text-dark">
                                            <span id="badge-total-pending">{{ $allPending->count() }}</span>
                                            <small class="text-muted font-weight-normal" style="font-size: 0.85rem;">Indikator Menunggu Validasi</small>
                                        </h4>
                                        <small class="text-muted">Disatukan dari Klaster 1 s/d 5 untuk Dinkes</small>
                                    </div>
                                </div>
                                <div class="ml-2">
                                    <button type="button" class="btn btn-warning btn-sm font-weight-bold px-3 py-2 text-white shadow-sm" style="border-radius: 8px;" data-toggle="modal" data-target="#unifiedValidationModal" onclick="switchUnifiedTab('pending')">
                                        <i class="fas fa-tasks mr-1"></i> Buka Validasi Cepat
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Kartu 2: Tindak Lanjut Hasil Revisi Puskesmas (Dinkes) -->
                        <div class="col-12 col-md-6">
                            <div class="hub-card hub-card-info p-3 h-100 d-flex align-items-center justify-content-between" style="border-left: 4px solid #0284c7;">
                                <div class="d-flex align-items-center">
                                    <div class="hub-icon-circle mr-3" style="background: #e0f2fe; color: #0284c7;">
                                        <i class="fas fa-history"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted font-weight-bold" style="font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.5px;">Tindak Lanjut Hasil Revisi</div>
                                        <h4 class="mb-0 font-weight-bold text-dark">
                                            <span id="badge-total-revised">{{ $allRevised->count() }}</span>
                                            <small class="text-muted font-weight-normal" style="font-size: 0.85rem;">Indikator Diperbaiki Puskesmas</small>
                                        </h4>
                                        <small class="text-muted">Indikator yang telah direvisi &amp; siap divalidasi ulang</small>
                                    </div>
                                </div>
                                <div class="ml-2">
                                    <button type="button" class="btn btn-info btn-sm font-weight-bold px-3 py-2 shadow-sm text-white" style="border-radius: 8px; background-color: #0284c7; border-color: #0284c7;" data-toggle="modal" data-target="#unifiedValidationModal" onclick="switchUnifiedTab('revised')">
                                        <i class="fas fa-search-plus mr-1"></i> Lihat Hasil Revisi
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- AKUN PUSKESMAS --}}
                    <div class="row align-items-stretch">
                        <div class="col-12">
                            <div class="hub-card hub-card-danger p-3 h-100 d-flex align-items-center justify-content-between" style="border-left: 4px solid #ef4444;">
                                <div class="d-flex align-items-center">
                                    <div class="hub-icon-circle mr-3" style="background: #fee2e2; color: #dc2626;">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <div>
                                        <div class="text-danger font-weight-bold" style="font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                            Indikator Ditolak &amp; Butuh Revisi
                                        </div>
                                        <h4 class="mb-0 font-weight-bold text-dark">
                                            <span id="badge-puskesmas-rejected">{{ $allRejected->count() }}</span>
                                            <small class="text-muted font-weight-normal" style="font-size: 0.85rem;">Indikator Memerlukan Perbaikan</small>
                                        </h4>
                                        <small class="text-muted">Periksa catatan dari Dinas Kesehatan dan perbaiki nilai / dokumen pada lembar kerja</small>
                                    </div>
                                </div>
                                <div class="ml-2">
                                    <button type="button" class="btn btn-danger btn-sm font-weight-bold px-3 py-2 shadow-sm" style="border-radius: 8px;" data-toggle="modal" data-target="#puskesmasRevisionModal">
                                        <i class="fas fa-edit mr-1"></i> Lihat &amp; Perbaiki Indikator ({{ $allRejected->count() }})
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endhasanyrole
            </div>

            <!-- Table Section -->
            <div class="table-responsive">
                <table class="sub-assessment-table align-items-center" id="book-table">
                    <thead>
                        <tr>
                            <th scope="col" style="min-width: 155px;">Klaster / Instrumen</th>
                            <th scope="col" class="text-center" style="width: 95px;">Tahun / Triwulan</th>
                            <th scope="col" style="min-width: 145px;">Progres Pengisian</th>
                            <th scope="col" style="min-width: 105px;">Nilai Tervalidasi</th>
                            <th scope="col" style="min-width: 105px;">Nilai Self Assessment</th>
                            <th scope="col" style="min-width: 110px;">Status</th>
                            <th scope="col" class="text-center" style="min-width: 145px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- KLASTER 1 (MANAJEMEN) --}}
                        @foreach ($data->subAssessmentManagement as $key => $item)
                            @php
                                $totalTarget = ($item->name != 'MANAGEMENT') ? (is_countable($indicator) ? count($indicator) : (int)$indicator) : $management;
                                $effectiveFilled = max($item->total_filled, $item->total_verified);
                                $displayFilled = min($totalTarget, $effectiveFilled);
                                $displayVerified = min($totalTarget, $item->total_verified);
                                $percentFilled = ($totalTarget > 0) ? min(100, round(($effectiveFilled / $totalTarget) * 100)) : 0;
                                $percentVerified = ($totalTarget > 0) ? min(100, round(($item->total_verified / $totalTarget) * 100)) : 0;

                                $waiting_to_verified = ($pendingCounts[1] ?? 0) > 0;
                                $has_rejected = ($rejectedCounts[1] ?? 0) > 0;
                            @endphp
                            <tr>
                                <td>
                                    <div class="cluster-name-badge">
                                        <div class="cluster-icon-box">
                                            <i class="fas fa-tasks"></i>
                                        </div>
                                        <div>
                                            <span>{{ ($isPerizinan ?? false) ? 'Instrumen 1 - Data Umum' : 'Klaster 1' }}</span>
                                            <div class="cluster-subtitle">Manajemen Inti Puskesmas</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex flex-column align-items-center gap-1">
                                        <span class="badge-year">{{ $data->year }}</span>
                                        <span class="badge-triwulan">
                                            <i class="fas fa-calendar-check" style="font-size:0.65rem;"></i> TW {{ $data->type }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="progress-box">
                                        <div class="progress-item-label">
                                            <span>Terinput: <strong>{{ $displayFilled }}/{{ $totalTarget }}</strong></span>
                                            <span>{{ $percentFilled }}%</span>
                                        </div>
                                        <div class="progress-custom-bar">
                                            <div class="progress-fill-primary" style="width: {{ $percentFilled }}%;"></div>
                                        </div>

                                        <div class="progress-item-label mt-1">
                                            <span>Tervalidasi: <strong>{{ $displayVerified }}/{{ $totalTarget }}</strong></span>
                                            <span>{{ $percentVerified }}%</span>
                                        </div>
                                        <div class="progress-custom-bar">
                                            <div class="progress-fill-success" style="width: {{ $percentVerified }}%;"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $displayResult = ($item->total_verified >= $totalTarget && $item->sub_total_sa !== null && $item->sub_total_sa !== '') 
                                            ? $item->sub_total_sa 
                                            : $item->sub_total_result;
                                    @endphp
                                    @if($displayResult !== null && $displayResult !== '')
                                        <div class="score-pill-container">
                                            <span class="score-value">
                                                {{ $displayResult }}@if($item->name != 'MANAGEMENT')%@endif
                                            </span>
                                            @if($item->name != 'MANAGEMENT')
                                                @if($displayResult >= 91)
                                                    <span class="badge-index-baik">Baik</span>
                                                @elseif($displayResult >= 81)
                                                    <span class="badge-index-sedang">Sedang</span>
                                                @else
                                                    <span class="badge-index-kurang">Kurang</span>
                                                @endif
                                            @else
                                                @if($displayResult >= 8.5)
                                                    <span class="badge-index-baik">Baik</span>
                                                @elseif($displayResult >= 5.5)
                                                    <span class="badge-index-sedang">Sedang</span>
                                                @else
                                                    <span class="badge-index-kurang">Kurang</span>
                                                @endif
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->sub_total_sa !== null && $item->sub_total_sa !== '')
                                        <div class="score-pill-container">
                                            <span class="score-value">
                                                {{ $item->sub_total_sa }}@if($item->name != 'MANAGEMENT')%@endif
                                            </span>
                                            @if($item->name != 'MANAGEMENT')
                                                @if($item->sub_total_sa >= 91)
                                                    <span class="badge-index-baik">Baik</span>
                                                @elseif($item->sub_total_sa >= 81)
                                                    <span class="badge-index-sedang">Sedang</span>
                                                @else
                                                    <span class="badge-index-kurang">Kurang</span>
                                                @endif
                                            @else
                                                @if($item->sub_total_sa >= 8.5)
                                                    <span class="badge-index-baik">Baik</span>
                                                @elseif($item->sub_total_sa >= 5.5)
                                                    <span class="badge-index-sedang">Sedang</span>
                                                @else
                                                    <span class="badge-index-kurang">Kurang</span>
                                                @endif
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        @if($item->status == 1 || $item->total_verified >= $totalTarget)
                                            <span class="status-pill status-pill-success">
                                                <i class="fas fa-check-circle"></i> Selesai
                                            </span>
                                        @else
                                            @if($item->status_sa == 1 || $item->total_filled >= $totalTarget)
                                                <span class="status-pill status-pill-info mb-1">
                                                    <i class="fas fa-user-check"></i> Selesai SA
                                                </span>
                                                <span class="status-pill status-pill-info">
                                                    <i class="fas fa-clock"></i> Menunggu Validasi
                                                </span>
                                            @else
                                                <span class="status-pill status-pill-warning">
                                                    <i class="fas fa-exclamation-circle"></i> Belum Selesai
                                                </span>
                                            @endif
                                        @endif

                                        {{-- Fitur Pintas Per-Klaster: Role-based --}}
                                        @hasanyrole('SuperAdmin|Kabupaten')
                                            @if($waiting_to_verified)
                                                <a href="{{ route('admin.main.management.index', Crypt::encryptString($item->id)) }}?status_filter=1"
                                                   class="badge badge-warning text-white py-1 px-2 d-inline-flex align-items-center gap-1 font-weight-bold mt-1"
                                                   style="font-size: 0.72rem; border-radius: 6px;"
                                                   title="Buka {{ $pendingCounts[1] }} indikator yang belum divalidasi pada Klaster 1">
                                                    <i class="fas fa-clock"></i> {{ $pendingCounts[1] }} Perlu Validasi
                                                </a>
                                            @endif
                                            @if(($revisedCounts[1] ?? 0) > 0)
                                                <a href="{{ route('admin.main.management.index', Crypt::encryptString($item->id)) }}?status_filter=1"
                                                   class="badge badge-info text-white py-1 px-2 d-inline-flex align-items-center gap-1 font-weight-bold mt-1"
                                                   style="font-size: 0.72rem; border-radius: 6px; background-color: #0284c7;"
                                                   title="Buka {{ $revisedCounts[1] }} indikator hasil revisi pada Klaster 1">
                                                    <i class="fas fa-history"></i> {{ $revisedCounts[1] }} Hasil Revisi
                                                </a>
                                            @endif
                                        @else
                                            @if($waiting_to_verified)
                                                <span class="badge badge-light border text-muted py-1 px-2 d-inline-flex align-items-center gap-1 font-weight-bold mt-1"
                                                      style="font-size: 0.72rem; border-radius: 6px;">
                                                    <i class="fas fa-clock"></i> {{ $pendingCounts[1] }} Menunggu Validasi
                                                </span>
                                            @endif
                                            @if($has_rejected)
                                                <a href="{{ route('admin.main.management.index', Crypt::encryptString($item->id)) }}?status_filter=3"
                                                   class="badge badge-danger text-white py-1 px-2 d-inline-flex align-items-center gap-1 font-weight-bold mt-1"
                                                   style="font-size: 0.72rem; border-radius: 6px;"
                                                   title="Buka {{ $rejectedCounts[1] }} indikator yang ditolak/butuh revisi pada Klaster 1">
                                                    <i class="fas fa-exclamation-circle"></i> {{ $rejectedCounts[1] }} Butuh Revisi
                                                </a>
                                            @endif
                                        @endhasanyrole
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
                                        @if($item->name == 'MANAGEMENT')
                                            <a href="{{ route('admin.main.management.index', Crypt::encryptString($item->id)) }}"
                                               class="btn-action-penilaian">
                                                <i class="fas fa-edit"></i> Penilaian
                                            </a>
                                            <a href="{{ route('admin.main.management.export', Crypt::encryptString($item->id)) }}"
                                               class="btn-action-export">
                                                <i class="fas fa-file-excel"></i> Export
                                            </a>
                                        @else
                                            <a href="{{ route('admin.main.performance.index', Crypt::encryptString($item->id)) }}"
                                               class="btn-action-penilaian">
                                                <i class="fas fa-edit"></i> Penilaian
                                            </a>
                                            <a href="{{ route('admin.main.performance.export', Crypt::encryptString($item->id)) }}"
                                               class="btn-action-export">
                                                <i class="fas fa-file-excel"></i> Export
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        {{-- KLASTER 2 s/d LINTAS KLASTER (PERFORMANCE) --}}
                        @if ($part->subAssessmentPerformance)
                            @foreach($part->subAssessmentPerformance->partSubAssessment as $item)
                                @if(($isPerizinan ?? false) && (int)$item->cluster_type === 5)
                                    @continue
                                @endif
                                @php
                                    $clusterTarget = $indicator->where('categories_cluster', $item->cluster_type)->count();
                                    $effectiveFilled = max($item->total_filled, $item->total_verified);
                                    $displayFilled = min($clusterTarget, $effectiveFilled);
                                    $displayVerified = min($clusterTarget, $item->total_verified);
                                    $percentFilled = ($clusterTarget > 0) ? min(100, round(($effectiveFilled / $clusterTarget) * 100)) : 0;
                                    $percentVerified = ($clusterTarget > 0) ? min(100, round(($item->total_verified / $clusterTarget) * 100)) : 0;

                                    $cNum = (int)$item->cluster_type;
                                    $waiting_to_verified = ($pendingCounts[$cNum] ?? 0) > 0;
                                    $has_rejected = ($rejectedCounts[$cNum] ?? 0) > 0;

                                    $iconClass = 'fa-stethoscope';
                                    if ($item->cluster_type == 3) $iconClass = 'fa-user-friends';
                                    elseif ($item->cluster_type == 4) $iconClass = 'fa-shield-virus';
                                    elseif ($item->cluster_type == 5) $iconClass = 'fa-layer-group';
                                @endphp
                                <tr>
                                    <td>
                                        <div class="cluster-name-badge">
                                            <div class="cluster-icon-box" style="background: #ecfdf5; color: #059669;">
                                                <i class="fas {{ $iconClass }}"></i>
                                            </div>
                                            <div>
                                                <span>
                                                    @if($isPerizinan ?? false)
                                                        @if((int)$item->cluster_type === 2)
                                                             Instrumen 2 - Organisasi & Lokasi
                                                        @elseif((int)$item->cluster_type === 3)
                                                             Instrumen 3 - Bangunan Puskesmas
                                                        @elseif((int)$item->cluster_type === 4)
                                                             Instrumen 4 - Prasarana Puskesmas
                                                        @else
                                                             Instrumen Perizinan Puskesmas
                                                        @endif
                                                    @elseif($item->cluster_type == 5)
                                                        Lintas Klaster
                                                    @else
                                                        {{ $item->cluster_name }}
                                                    @endif
                                                </span>
                                                <div class="cluster-subtitle">
                                                    @if($item->cluster_type == 2) Klaster 2: Ibu &amp; Anak
                                                    @elseif($item->cluster_type == 3) Klaster 3: Usia Produktif &amp; Lansia
                                                    @elseif($item->cluster_type == 4) Klaster 4: Penanggulangan Penyakit Menular
                                                    @elseif($item->cluster_type == 5) Program Lintas Klaster
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column align-items-center gap-1">
                                            <span class="badge-year">{{ $data->year }}</span>
                                            <span class="badge-triwulan">
                                                <i class="fas fa-calendar-check" style="font-size:0.65rem;"></i> TW {{ $data->type }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="progress-box">
                                            <div class="progress-item-label">
                                                <span>Terinput: <strong>{{ $displayFilled }}/{{ $clusterTarget }}</strong></span>
                                                <span>{{ $percentFilled }}%</span>
                                            </div>
                                            <div class="progress-custom-bar">
                                                <div class="progress-fill-primary" style="width: {{ $percentFilled }}%;"></div>
                                            </div>

                                            <div class="progress-item-label mt-1">
                                                <span>Tervalidasi: <strong>{{ $displayVerified }}/{{ $clusterTarget }}</strong></span>
                                                <span>{{ $percentVerified }}%</span>
                                            </div>
                                            <div class="progress-custom-bar">
                                                <div class="progress-fill-success" style="width: {{ $percentVerified }}%;"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $displayResult = ($item->total_verified >= $clusterTarget && $item->sub_total_sa !== null && $item->sub_total_sa !== '') 
                                                ? $item->sub_total_sa 
                                                : $item->sub_total_result;
                                        @endphp
                                        @if($displayResult !== null && $displayResult !== '')
                                            <div class="score-pill-container">
                                                <span class="score-value">{{ $displayResult }}%</span>
                                                @if($displayResult >= 91)
                                                    <span class="badge-index-baik">Baik</span>
                                                @elseif($displayResult >= 81)
                                                    <span class="badge-index-sedang">Sedang</span>
                                                @else
                                                    <span class="badge-index-kurang">Kurang</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->sub_total_sa !== null && $item->sub_total_sa !== '')
                                            <div class="score-pill-container">
                                                <span class="score-value">{{ $item->sub_total_sa }}%</span>
                                                @if($item->sub_total_sa >= 91)
                                                    <span class="badge-index-baik">Baik</span>
                                                @elseif($item->sub_total_sa >= 81)
                                                    <span class="badge-index-sedang">Sedang</span>
                                                @else
                                                    <span class="badge-index-kurang">Kurang</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            @if($item->status == 1 || $item->total_verified >= $clusterTarget)
                                                <span class="status-pill status-pill-success">
                                                    <i class="fas fa-check-circle"></i> Selesai
                                                </span>
                                            @else
                                                @if($item->status_sa == 1 || $item->total_filled >= $clusterTarget)
                                                    <span class="status-pill status-pill-info mb-1">
                                                        <i class="fas fa-user-check"></i> Selesai SA
                                                    </span>
                                                    <span class="status-pill status-pill-info">
                                                        <i class="fas fa-clock"></i> Menunggu Validasi
                                                    </span>
                                                @else
                                                    <span class="status-pill status-pill-warning">
                                                        <i class="fas fa-exclamation-circle"></i> Belum Selesai
                                                    </span>
                                                @endif
                                            @endif

                                            {{-- Fitur Pintas Per-Klaster: Role-based --}}
                                            @hasanyrole('SuperAdmin|Kabupaten')
                                                @if($waiting_to_verified)
                                                    <a href="{{ route('admin.main.performance.index', Crypt::encryptString($item->id)) }}?status_filter=1"
                                                       class="badge badge-warning text-white py-1 px-2 d-inline-flex align-items-center gap-1 font-weight-bold mt-1"
                                                       style="font-size: 0.72rem; border-radius: 6px;"
                                                       title="Buka {{ $pendingCounts[$cNum] }} indikator yang belum divalidasi pada klaster ini">
                                                        <i class="fas fa-clock"></i> {{ $pendingCounts[$cNum] }} Perlu Validasi
                                                    </a>
                                                @endif
                                                @if(($revisedCounts[$cNum] ?? 0) > 0)
                                                    <a href="{{ route('admin.main.performance.index', Crypt::encryptString($item->id)) }}?status_filter=1"
                                                       class="badge badge-info text-white py-1 px-2 d-inline-flex align-items-center gap-1 font-weight-bold mt-1"
                                                       style="font-size: 0.72rem; border-radius: 6px; background-color: #0284c7;"
                                                       title="Buka {{ $revisedCounts[$cNum] }} indikator hasil revisi pada klaster ini">
                                                        <i class="fas fa-history"></i> {{ $revisedCounts[$cNum] }} Hasil Revisi
                                                    </a>
                                                @endif
                                            @else
                                                @if($waiting_to_verified)
                                                    <span class="badge badge-light border text-muted py-1 px-2 d-inline-flex align-items-center gap-1 font-weight-bold mt-1"
                                                          style="font-size: 0.72rem; border-radius: 6px;">
                                                        <i class="fas fa-clock"></i> {{ $pendingCounts[$cNum] }} Menunggu Validasi
                                                    </span>
                                                @endif
                                                @if($has_rejected)
                                                    <a href="{{ route('admin.main.performance.index', Crypt::encryptString($item->id)) }}?status_filter=3"
                                                       class="badge badge-danger text-white py-1 px-2 d-inline-flex align-items-center gap-1 font-weight-bold mt-1"
                                                       style="font-size: 0.72rem; border-radius: 6px;"
                                                       title="Buka {{ $rejectedCounts[$cNum] }} indikator yang ditolak/butuh revisi pada klaster ini">
                                                        <i class="fas fa-exclamation-circle"></i> {{ $rejectedCounts[$cNum] }} Butuh Revisi
                                                    </a>
                                                @endif
                                            @endhasanyrole
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
                                            <a href="{{ route('admin.main.performance.index', Crypt::encryptString($item->id)) }}"
                                               class="btn-action-penilaian">
                                                <i class="fas fa-edit"></i> Penilaian
                                            </a>
                                            <a href="{{ route('admin.main.performance.export', Crypt::encryptString($item->id)) }}"
                                               class="btn-action-export">
                                                <i class="fas fa-file-excel"></i> Export
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div> {{-- Close container-fluid so modals are NOT trapped inside position:relative z-index:2 --}}

    <!-- =================================================================== -->
        <!-- MODAL TERPADU: PUSAT VALIDASI CEPAT & PEMANTAUAN REVISI INDIKATOR   -->
        <!-- =================================================================== -->
        <div class="modal fade" id="unifiedValidationModal" role="dialog" aria-labelledby="unifiedModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl" role="document" style="max-width: 95vw;">
                <div class="modal-content shadow-lg border-0" style="border-radius: 16px; overflow: hidden;">
                    <!-- Modal Header -->
                    <div class="modal-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge badge-primary py-1 px-2 font-weight-bold" style="font-size: 0.75rem;">
                                    <i class="fas fa-tasks mr-1"></i> Pusat Kendali
                                </span>
                                <h4 class="modal-title font-weight-bold text-dark mb-0" id="unifiedModalLabel">
                                    Pusat Validasi &amp; Pemantauan Revisi Indikator
                                </h4>
                            </div>
                            <small class="text-muted">
                                {{ $data->admins ? $data->admins->name : 'Puskesmas' }} &bull; Triwulan {{ $data->type }} Tahun {{ $data->year }}
                            </small>
                        </div>
                        <button type="button" class="close text-dark opacity-7" data-dismiss="modal" aria-label="Close" style="font-size: 1.5rem;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <!-- Modal Nav Tabs -->
                    <div class="bg-light px-4 pt-3 border-bottom">
                        <ul class="nav nav-pills" id="unifiedTabs" role="tablist">
                            <li class="nav-item mr-2">
                                <a class="nav-link active font-weight-bold py-2 px-3" id="tab-btn-pending" data-toggle="pill" href="#tab-pending-content" role="tab" style="border-radius: 8px;">
                                    <i class="fas fa-clock mr-1 text-warning"></i> Antrean Validasi 
                                    <span class="badge badge-warning text-white ml-1 font-weight-bold" id="tab-counter-pending">{{ $allPending->count() }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold py-2 px-3" id="tab-btn-revised" data-toggle="pill" href="#tab-revised-content" role="tab" style="border-radius: 8px;">
                                    <i class="fas fa-history mr-1 text-primary"></i> Tindak Lanjut Hasil Revisi 
                                    <span class="badge badge-primary ml-1 font-weight-bold" id="tab-counter-revised">{{ $allRevised->count() }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body p-4" style="background: #f8fafc; min-height: 480px;">
                        <div class="tab-content" id="unifiedTabContent">

                            <!-- =============================================== -->
                            <!-- TAB 1: ANTREAN INDIKATOR MENUNGGU VALIDASI      -->
                            <!-- =============================================== -->
                            <div class="tab-pane fade show active" id="tab-pending-content" role="tabpanel">
                                <!-- Filter & Search Bar -->
                                <div class="card border-0 shadow-sm p-3 mb-3" style="border-radius: 12px;">
                                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                        <!-- Cluster Filter Buttons -->
                                        <div class="d-flex align-items-center flex-wrap gap-2" id="clusterFilterGroupPending">
                                            <span class="text-muted small font-weight-bold mr-1"><i class="fas fa-filter mr-1"></i> Filter:</span>
                                            <button type="button" class="cluster-filter-btn active" data-target-tab="pending" data-cluster="all">
                                                Semua (<span id="filter-count-all">{{ $allPending->count() }}</span>)
                                            </button>
                                            <button type="button" class="cluster-filter-btn" data-target-tab="pending" data-cluster="1">
                                                Klaster 1 ({{ $pendingCounts[1] ?? 0 }})
                                            </button>
                                            <button type="button" class="cluster-filter-btn" data-target-tab="pending" data-cluster="2">
                                                Klaster 2 ({{ $pendingCounts[2] ?? 0 }})
                                            </button>
                                            <button type="button" class="cluster-filter-btn" data-target-tab="pending" data-cluster="3">
                                                Klaster 3 ({{ $pendingCounts[3] ?? 0 }})
                                            </button>
                                            <button type="button" class="cluster-filter-btn" data-target-tab="pending" data-cluster="4">
                                                Klaster 4 ({{ $pendingCounts[4] ?? 0 }})
                                            </button>
                                            <button type="button" class="cluster-filter-btn" data-target-tab="pending" data-cluster="5">
                                                Lintas Klaster ({{ $pendingCounts[5] ?? 0 }})
                                            </button>
                                        </div>

                                        <!-- Instant Search Input -->
                                        <div style="min-width: 240px;">
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white border-right-0"><i class="fas fa-search text-muted"></i></span>
                                                </div>
                                                <input type="text" class="form-control border-left-0" id="searchPendingInput" placeholder="Cari kode/nama indikator...">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pending Indicators Table -->
                                <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 12px;">
                                    <div class="table-responsive">
                                        <table class="table unified-modal-table align-items-center mb-0" id="pendingTable">
                                            <thead>
                                                <tr>
                                                    <th style="width: 14%; min-width: 110px;">Klaster</th>
                                                    <th style="width: 42%; min-width: 250px;">Indikator</th>
                                                    <th style="width: 16%; min-width: 120px;">Input Puskesmas</th>
                                                    <th style="width: 14%; min-width: 100px;">Bukti Dokumen</th>
                                                    <th class="col-aksi" style="width: 14%; min-width: 120px;">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($allPending as $item)
                                                    <tr class="pending-item-row" data-cluster="{{ $item->cluster_type }}" data-search="{{ strtolower($item->indicator_code . ' ' . $item->indicator_name) }}">
                                                        <td>
                                                            <span class="badge badge-light border font-weight-bold badge-cluster" style="font-size: 0.75rem; color: #1e293b;">
                                                                {{ $item->cluster_name }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex flex-column">
                                                                <span class="font-weight-bold text-primary mb-1" style="font-size: 0.82rem;">
                                                                    {{ $item->indicator_code }}
                                                                </span>
                                                                <span class="ind-name-truncate text-dark" style="font-size: 0.80rem;">
                                                                    {{ $item->indicator_name }}
                                                                </span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex flex-column">
                                                                <span class="font-weight-bold text-dark" style="font-size: 0.85rem;">
                                                                    {{ $item->value_display }}
                                                                </span>
                                                                <small class="text-muted"><i class="fas fa-clock mr-1"></i> {{ $item->updated_at }}</small>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if($item->document)
                                                                @php
                                                                    $docExt = strtolower(pathinfo($item->document, PATHINFO_EXTENSION));
                                                                @endphp
                                                                <a href="#" class="btn btn-xs btn-outline-info d-inline-flex align-items-center gap-1 mb-1"
                                                                   data-toggle="modal" data-target="#docPreviewModal"
                                                                   data-preview-url="{{ $item->document_url }}"
                                                                   data-download-url="{{ $item->document_download_url }}"
                                                                   data-filename="{{ $item->document_filename }}"
                                                                   data-ext="{{ $docExt }}"
                                                                   style="border-radius: 6px; font-size: 0.72rem; padding: 3px 8px;">
                                                                    <i class="fas fa-file-alt"></i> Dokumen
                                                                </a><br>
                                                            @endif
                                                            @if($item->document_link)
                                                                <a href="{{ $item->document_link }}" target="_blank"
                                                                   class="btn btn-xs btn-outline-primary d-inline-flex align-items-center gap-1"
                                                                   style="border-radius: 6px; font-size: 0.72rem; padding: 3px 8px;">
                                                                    <i class="fas fa-external-link-alt"></i> Link Bukti
                                                                </a>
                                                            @endif
                                                            @if(!$item->document && !$item->document_link)
                                                                <span class="text-muted small">Tidak ada berkas</span>
                                                            @endif
                                                        </td>
                                                        <td class="col-aksi">
                                                            <div class="action-btn-group d-flex flex-column align-items-center">
                                                                @hasanyrole('SuperAdmin|Kabupaten')
                                                                    <button type="button" class="btn btn-sm btn-success font-weight-bold w-100 mb-1"
                                                                            onclick="executeValidation('{{ $item->type }}', '{{ $item->encrypted_id }}', 2, '{{ $item->part_id }}', this, '{{ addslashes($item->indicator_code) }}')"
                                                                            title="Setujui indikator ini" style="border-radius: 6px; font-size: 0.75rem;">
                                                                        <i class="fas fa-check mr-1"></i> Setujui
                                                                    </button>
                                                                    <button type="button" class="btn btn-sm btn-warning font-weight-bold text-white w-100 mb-1"
                                                                            onclick="rejectValidation('{{ $item->type }}', '{{ $item->encrypted_id }}', 3, '{{ $item->part_id }}', this, '{{ addslashes($item->indicator_code) }}')"
                                                                            title="Tolak & kirimkan catatan revisi" style="border-radius: 6px; font-size: 0.75rem;">
                                                                        <i class="fas fa-times mr-1"></i> Tolak
                                                                    </button>
                                                                @endhasanyrole
                                                                <a href="{{ $item->jump_url }}" class="btn btn-sm btn-outline-secondary w-100" target="_blank" style="border-radius: 6px; font-size: 0.72rem;">
                                                                    <i class="fas fa-external-link-alt"></i> Lembar Kerja
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr id="emptyPendingRow">
                                                        <td colspan="5" class="text-center py-5">
                                                            <div class="text-center">
                                                                <i class="fas fa-check-circle fa-3x text-success mb-3 d-block"></i>
                                                                <h5 class="text-dark font-weight-bold">Semua Indikator Telah Divalidasi!</h5>
                                                                <p class="text-muted small mb-0">Tidak ada indikator yang sedang menunggu validasi saat ini.</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- =============================================== -->
                            <!-- TAB 2: TINDAK LANJUT HASIL REVISI (DINKES)      -->
                            <!-- =============================================== -->
                            <div class="tab-pane fade" id="tab-revised-content" role="tabpanel">
                                <!-- Filter & Search Bar -->
                                <div class="card border-0 shadow-sm p-3 mb-3" style="border-radius: 12px;">
                                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                        <!-- Cluster Filter Buttons -->
                                        <div class="d-flex align-items-center flex-wrap gap-2" id="clusterFilterGroupRevised">
                                            <span class="text-muted small font-weight-bold mr-1"><i class="fas fa-filter mr-1"></i> Filter:</span>
                                            <button type="button" class="cluster-filter-btn active" data-target-tab="revised" data-cluster="all">
                                                Semua (<span id="filter-count-all-revised">{{ $allRevised->count() }}</span>)
                                            </button>
                                            <button type="button" class="cluster-filter-btn" data-target-tab="revised" data-cluster="1">
                                                Klaster 1 ({{ $revisedCounts[1] ?? 0 }})
                                            </button>
                                            <button type="button" class="cluster-filter-btn" data-target-tab="revised" data-cluster="2">
                                                Klaster 2 ({{ $revisedCounts[2] ?? 0 }})
                                            </button>
                                            <button type="button" class="cluster-filter-btn" data-target-tab="revised" data-cluster="3">
                                                Klaster 3 ({{ $revisedCounts[3] ?? 0 }})
                                            </button>
                                            <button type="button" class="cluster-filter-btn" data-target-tab="revised" data-cluster="4">
                                                Klaster 4 ({{ $revisedCounts[4] ?? 0 }})
                                            </button>
                                            <button type="button" class="cluster-filter-btn" data-target-tab="revised" data-cluster="5">
                                                Lintas Klaster ({{ $revisedCounts[5] ?? 0 }})
                                            </button>
                                        </div>

                                        <!-- Instant Search Input -->
                                        <div style="min-width: 240px;">
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white border-right-0"><i class="fas fa-search text-muted"></i></span>
                                                </div>
                                                <input type="text" class="form-control border-left-0" id="searchRevisedInput" placeholder="Cari kode/nama indikator...">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Revised Indicators Table -->
                                <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 12px;">
                                    <div class="table-responsive">
                                        <table class="table unified-modal-table align-items-center mb-0" id="revisedTable">
                                            <thead>
                                                <tr>
                                                    <th style="width: 14%; min-width: 110px;">Klaster</th>
                                                    <th style="width: 28%; min-width: 220px;">Indikator</th>
                                                    <th style="width: 14%; min-width: 110px;">Input Perbaikan</th>
                                                    <th style="width: 20%; min-width: 160px;">Catatan Penolakan Dinkes</th>
                                                    <th style="width: 11%; min-width: 100px;">Bukti Dokumen</th>
                                                    <th class="col-aksi" style="width: 13%; min-width: 120px;">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($allRevised as $item)
                                                    <tr class="revised-item-row" data-cluster="{{ $item->cluster_type }}" data-search="{{ strtolower($item->indicator_code . ' ' . $item->indicator_name) }}">
                                                        <td>
                                                            <span class="badge badge-light border font-weight-bold badge-cluster" style="font-size: 0.75rem; color: #0284c7;">
                                                                {{ $item->cluster_name }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex flex-column">
                                                                <span class="font-weight-bold text-primary mb-1" style="font-size: 0.82rem;">
                                                                    {{ $item->indicator_code }}
                                                                </span>
                                                                <span class="ind-name-truncate text-dark" style="font-size: 0.80rem;">
                                                                    {{ $item->indicator_name }}
                                                                </span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex flex-column">
                                                                <span class="font-weight-bold text-dark" style="font-size: 0.85rem;">
                                                                    {{ $item->value_display }}
                                                                </span>
                                                                <small class="text-muted"><i class="fas fa-clock mr-1"></i> {{ $item->updated_at }}</small>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="p-2 border rounded" style="background: #eff6ff; border-color: #bfdbfe !important; white-space: normal !important; word-wrap: break-word !important; word-break: break-word !important; overflow-wrap: break-word !important;">
                                                                <div class="d-flex align-items-center gap-1 mb-1 text-primary font-weight-bold" style="font-size: 0.72rem;">
                                                                    <i class="fas fa-history"></i> Catatan Penolakan Sebelumnya:
                                                                </div>
                                                                <div class="text-dark" style="font-size: 0.8rem; line-height: 1.4; white-space: normal !important; word-wrap: break-word !important; word-break: break-word !important; overflow-wrap: break-word !important;">
                                                                    {!! nl2br(e($item->note)) !!}
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if($item->document)
                                                                @php
                                                                    $docExt = strtolower(pathinfo($item->document, PATHINFO_EXTENSION));
                                                                @endphp
                                                                <a href="#" class="btn btn-xs btn-outline-info d-inline-flex align-items-center gap-1 mb-1"
                                                                   data-toggle="modal" data-target="#docPreviewModal"
                                                                   data-preview-url="{{ $item->document_url }}"
                                                                   data-download-url="{{ $item->document_download_url }}"
                                                                   data-filename="{{ $item->document_filename }}"
                                                                   data-ext="{{ $docExt }}"
                                                                   style="border-radius: 6px; font-size: 0.72rem; padding: 3px 8px;">
                                                                    <i class="fas fa-file-alt"></i> Dokumen
                                                                </a><br>
                                                            @endif
                                                            @if($item->document_link)
                                                                <a href="{{ $item->document_link }}" target="_blank"
                                                                   class="btn btn-xs btn-outline-primary d-inline-flex align-items-center gap-1"
                                                                   style="border-radius: 6px; font-size: 0.72rem; padding: 3px 8px;">
                                                                    <i class="fas fa-external-link-alt"></i> Link Bukti
                                                                </a>
                                                            @endif
                                                            @if(!$item->document && !$item->document_link)
                                                                <span class="text-muted small">Tidak ada berkas</span>
                                                            @endif
                                                        </td>
                                                        <td class="col-aksi">
                                                            <div class="action-btn-group d-flex flex-column align-items-center">
                                                                @hasanyrole('SuperAdmin|Kabupaten')
                                                                    <button type="button" class="btn btn-sm btn-success font-weight-bold w-100 mb-1"
                                                                            onclick="executeValidation('{{ $item->type }}', '{{ $item->encrypted_id }}', 2, '{{ $item->part_id }}', this, '{{ addslashes($item->indicator_code) }}')"
                                                                            title="Setujui perbaikan indikator ini" style="border-radius: 6px; font-size: 0.75rem;">
                                                                        <i class="fas fa-check mr-1"></i> Setujui
                                                                    </button>
                                                                    <button type="button" class="btn btn-sm btn-warning font-weight-bold text-white w-100 mb-1"
                                                                            onclick="rejectValidation('{{ $item->type }}', '{{ $item->encrypted_id }}', 3, '{{ $item->part_id }}', this, '{{ addslashes($item->indicator_code) }}')"
                                                                            title="Tolak kembali &amp; kirimkan catatan revisi baru" style="border-radius: 6px; font-size: 0.75rem;">
                                                                        <i class="fas fa-times mr-1"></i> Tolak
                                                                    </button>
                                                                @endhasanyrole
                                                                <a href="{{ $item->jump_url }}" class="btn btn-sm btn-outline-secondary w-100" target="_blank" style="border-radius: 6px; font-size: 0.72rem;">
                                                                    <i class="fas fa-external-link-alt"></i> Lembar Kerja
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr id="emptyRevisedRow">
                                                        <td colspan="6" class="text-center py-5">
                                                            <div class="text-center">
                                                                <i class="fas fa-check-double fa-3x text-info mb-3 d-block"></i>
                                                                <h5 class="text-dark font-weight-bold">Tidak Ada Tindak Lanjut Revisi</h5>
                                                                <p class="text-muted small mb-0">Belum ada indikator yang diperbaiki oleh Puskesmas yang perlu ditindaklanjuti.</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer bg-white py-2 px-4 border-top d-flex justify-content-between">
                        <small class="text-muted"><i class="fas fa-info-circle mr-1"></i> Data validasi tersinkronisasi otomatis dengan Lembar Kerja Penilaian Puskesmas.</small>
                        <button type="button" class="btn btn-secondary btn-sm px-4" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- =================================================================== -->
        <!-- MODAL PUSKESMAS: DAFTAR INDIKATOR DITOLAK & BUTUH REVISI           -->
        <!-- =================================================================== -->
        <div class="modal fade" id="puskesmasRevisionModal" role="dialog" aria-labelledby="puskesmasModalLabel" aria-hidden="true" style="z-index: 1060;">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl" role="document" style="max-width: 95vw;">
                <div class="modal-content shadow-lg border-0" style="border-radius: 16px; overflow: hidden;">
                    <!-- Modal Header -->
                    <div class="modal-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge badge-danger py-1 px-2 font-weight-bold" style="font-size: 0.75rem;">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> Perlu Tindakan
                                </span>
                                <h4 class="modal-title font-weight-bold text-dark mb-0" id="puskesmasModalLabel">
                                    Daftar Indikator Ditolak &amp; Butuh Revisi
                                </h4>
                            </div>
                            <small class="text-muted">
                                {{ $data->admins ? $data->admins->name : 'Puskesmas' }} &bull; Laporan Triwulan {{ $data->type }} Tahun {{ $data->year }}
                            </small>
                        </div>
                        <button type="button" class="close text-dark opacity-7" data-dismiss="modal" aria-label="Close" style="font-size: 1.5rem;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body p-4" style="background: #f8fafc; min-height: 480px;">
                        <!-- Filter & Search Bar -->
                        <div class="card border-0 shadow-sm p-3 mb-3" style="border-radius: 12px;">
                            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                <!-- Cluster Filter Buttons -->
                                <div class="d-flex align-items-center flex-wrap gap-2" id="clusterFilterGroupPuskesmas">
                                    <span class="text-muted small font-weight-bold mr-1"><i class="fas fa-filter mr-1"></i> Filter:</span>
                                    <button type="button" class="cluster-filter-btn active" data-target-tab="puskesmas" data-cluster="all">
                                        Semua (<span id="filter-count-all-puskesmas">{{ $allRejected->count() }}</span>)
                                    </button>
                                    <button type="button" class="cluster-filter-btn" data-target-tab="puskesmas" data-cluster="1">
                                        Klaster 1 ({{ $rejectedCounts[1] ?? 0 }})
                                    </button>
                                    <button type="button" class="cluster-filter-btn" data-target-tab="puskesmas" data-cluster="2">
                                        Klaster 2 ({{ $rejectedCounts[2] ?? 0 }})
                                    </button>
                                    <button type="button" class="cluster-filter-btn" data-target-tab="puskesmas" data-cluster="3">
                                        Klaster 3 ({{ $rejectedCounts[3] ?? 0 }})
                                    </button>
                                    <button type="button" class="cluster-filter-btn" data-target-tab="puskesmas" data-cluster="4">
                                        Klaster 4 ({{ $rejectedCounts[4] ?? 0 }})
                                    </button>
                                    <button type="button" class="cluster-filter-btn" data-target-tab="puskesmas" data-cluster="5">
                                        Lintas Klaster ({{ $rejectedCounts[5] ?? 0 }})
                                    </button>
                                </div>

                                <!-- Instant Search Input -->
                                <div style="min-width: 240px;">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-white border-right-0"><i class="fas fa-search text-muted"></i></span>
                                        </div>
                                        <input type="text" class="form-control border-left-0" id="searchPuskesmasInput" placeholder="Cari kode/nama indikator...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Rejected Indicators Table for Puskesmas -->
                        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 12px;">
                            <div class="table-responsive">
                                <table class="table unified-modal-table align-items-center mb-0" id="puskesmasRejectedTable">
                                    <thead>
                                        <tr>
                                            <th style="width: 14%; min-width: 110px;">Klaster</th>
                                            <th style="width: 34%; min-width: 230px;">Indikator</th>
                                            <th style="width: 14%; min-width: 110px;">Input Sebelumnya</th>
                                            <th style="width: 24%; min-width: 180px;">Catatan Penolakan / Arahan Revisi dari Dinkes</th>
                                            <th class="col-aksi" style="width: 14%; min-width: 120px;">Aksi Perbaikan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($allRejected as $item)
                                            <tr class="puskesmas-rejected-row" data-cluster="{{ $item->cluster_type }}" data-search="{{ strtolower($item->indicator_code . ' ' . $item->indicator_name) }}">
                                                <td>
                                                    <span class="badge badge-light border font-weight-bold badge-cluster" style="font-size: 0.75rem; color: #b91c1c;">
                                                        {{ $item->cluster_name }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex flex-column">
                                                        <span class="font-weight-bold text-danger mb-1" style="font-size: 0.82rem;">
                                                            {{ $item->indicator_code }}
                                                        </span>
                                                        <span class="ind-name-truncate text-dark" style="font-size: 0.80rem;">
                                                            {{ $item->indicator_name }}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="font-weight-bold text-dark" style="font-size: 0.85rem;">
                                                        {{ $item->value_display }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="p-3 border rounded shadow-sm" style="background: #fef2f2; border-color: #fecaca !important; white-space: normal !important; word-wrap: break-word !important; word-break: break-word !important; overflow-wrap: break-word !important;">
                                                        <div class="d-flex align-items-center gap-1 mb-1 text-danger font-weight-bold" style="font-size: 0.75rem;">
                                                            <i class="fas fa-exclamation-circle"></i> Catatan Revisi dari Dinkes:
                                                        </div>
                                                        <div class="text-dark" style="font-size: 0.82rem; line-height: 1.45; white-space: normal !important; word-wrap: break-word !important; word-break: break-word !important; overflow-wrap: break-word !important;">
                                                            {!! nl2br(e($item->note ?? 'Perlu perbaikan data atau berkas dokumen pendukung.')) !!}
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="col-aksi">
                                                    <a href="{{ $item->jump_url }}" class="btn btn-sm btn-danger font-weight-bold w-100 py-2 shadow-sm" target="_blank" style="border-radius: 6px; font-size: 0.75rem;">
                                                        <i class="fas fa-edit mr-1"></i> Perbaiki di<br>Lembar Kerja
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr id="emptyPuskesmasRejectedRow">
                                                <td colspan="5" class="text-center py-5">
                                                    <div class="text-center">
                                                        <i class="fas fa-smile-beam fa-3x text-success mb-3 d-block"></i>
                                                        <h5 class="text-dark font-weight-bold">Tidak Ada Indikator yang Ditolak</h5>
                                                        <p class="text-muted small mb-0">Semua indikator yang telah dinilai berada dalam status baik dan tidak memerlukan revisi.</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer bg-white py-2 px-4 border-top d-flex justify-content-between">
                        <small class="text-muted"><i class="fas fa-info-circle mr-1"></i> Klik "Perbaiki di Lembar Kerja" untuk membuka form indikator dan memperbarui data/dokumen.</small>
                        <button type="button" class="btn btn-secondary btn-sm px-4" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Document Preview Modal -->
        <div class="modal fade" id="docPreviewModal" tabindex="-1" role="dialog" aria-hidden="true" style="z-index: 1070;">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content shadow-lg border-0" style="border-radius: 14px; overflow: hidden;">
                    <div class="modal-header bg-dark text-white py-3 px-4">
                        <h5 class="modal-title font-weight-bold text-white mb-0" id="docPreviewTitle">
                            <i class="fas fa-file-alt mr-2 text-primary"></i> Preview Dokumen Pendukung
                        </h5>
                        <button type="button" class="close text-white opacity-8" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-0" id="docPreviewBody" style="min-height: 400px; max-height: 75vh; overflow-y: auto;">
                        <div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x text-muted"></i><p class="mt-2 text-muted">Memuat dokumen...</p></div>
                    </div>
                    <div class="modal-footer bg-light py-2 px-4 justify-content-between">
                        <span class="small text-muted font-weight-bold" id="docPreviewFilename"></span>
                        <div>
                            <a href="#" id="docPreviewDownloadBtn" class="btn btn-sm btn-primary" download target="_blank">
                                <i class="fas fa-download mr-1"></i> Unduh File
                            </a>
                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Alasan Penolakan / Revisi (Dinkes) -->
        <div class="modal fade" id="rejectReasonModal" role="dialog" aria-labelledby="rejectReasonModalLabel" aria-hidden="true" style="z-index: 1080;">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content shadow-lg border-0" style="border-radius: 14px; overflow: hidden;">
                    <div class="modal-header bg-danger text-white py-3 px-4">
                        <h5 class="modal-title font-weight-bold text-white mb-0" id="rejectReasonModalLabel">
                            <i class="fas fa-times-circle mr-2"></i> Tolak Indikator <span id="rejectModalIndCode"></span>
                        </h5>
                        <button type="button" class="close text-white opacity-8" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" id="rejectModalType">
                        <input type="hidden" id="rejectModalEncId">
                        <input type="hidden" id="rejectModalPartId">
                        <div class="form-group mb-0">
                            <label class="form-control-label font-weight-bold text-dark mb-1">
                                Catatan Revisi / Alasan Penolakan <span class="text-danger">*</span>
                            </label>
                            <small class="text-muted d-block mb-2">Tuliskan arahan perbaikan yang jelas agar pihak Puskesmas dapat menindaklanjuti.</small>
                            <textarea id="rejectModalNote" class="form-control" rows="4" 
                                placeholder="Contoh: Dokumen SK belum dilampirkan atau nilai capaian belum sesuai dengan data riil..." 
                                style="position: relative; z-index: 1090; pointer-events: auto !important; background-color: #ffffff !important; cursor: text; -webkit-user-select: text; user-select: text;" 
                                required></textarea>
                            <small class="text-danger d-none mt-1" id="rejectModalNoteError"><i class="fas fa-exclamation-triangle mr-1"></i> Catatan revisi wajib diisi!</small>
                            <small class="text-muted d-block mt-2 font-italic" style="font-size: 0.72rem;">Tips: Tekan <kbd>Ctrl</kbd> + <kbd>Enter</kbd> untuk langsung mengirim revisi.</small>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2 px-4 justify-content-between">
                        <button type="button" class="btn btn-secondary btn-sm px-3" data-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-danger btn-sm px-3 font-weight-bold" id="btnSubmitReject" onclick="submitRejectReason()">
                            <i class="fas fa-paper-plane mr-1"></i> Tolak &amp; Minta Revisi
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Create (Tahun Penilaian) -->
        <div class="modal fade text-left" id="create" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Tambah {{ $title }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('admin.main.assessment.store') }}" method="post">
                        @csrf
                        <div class="modal-body py-4">
                            <div class="form-group mb-0">
                                <label class="form-control-label font-weight-bold">Tahun Penilaian <span class="text-danger">*</span></label>
                                <input type="text"
                                       class="form-control @if($errors->any()) {{ $errors->has('year') ? 'is-invalid' :  'is-valid' }} @endif"
                                       name="year" id="year" value="{{ \Carbon\Carbon::now()->format('Y') }}" max="5" required>
                                @error('year')
                                <small class="text-danger">
                                    {{ $errors->first('year') }}
                                </small>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/mammoth@1.6.0/mammoth.browser.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script>
        // Switch between Pending and Revised tab in Unified Modal (Dinkes)
        function switchUnifiedTab(tab) {
            if (tab === 'pending') {
                $('#tab-btn-pending').tab('show');
            } else if (tab === 'revised') {
                $('#tab-btn-revised').tab('show');
            }
        }

        // Counter management
        function decrementPendingCount() {
            var $badge1 = $('#badge-total-pending');
            var $badge2 = $('#tab-counter-pending');
            var current = parseInt($badge1.text()) || 0;
            var newVal = Math.max(0, current - 1);
            $badge1.text(newVal);
            $badge2.text(newVal);
            $('#filter-count-all').text(newVal);
        }

        function decrementRevisedCount() {
            var $badge1 = $('#badge-total-revised');
            var $badge2 = $('#tab-counter-revised');
            var current = parseInt($badge1.text()) || 0;
            var newVal = Math.max(0, current - 1);
            $badge1.text(newVal);
            $badge2.text(newVal);
            $('#filter-count-all-revised').text(newVal);
        }

        function incrementRejectedCount() {
            var $badge1 = $('#badge-puskesmas-rejected');
            var current = parseInt($badge1.text()) || 0;
            var newVal = current + 1;
            $badge1.text(newVal);
            $('#filter-count-all-puskesmas').text(newVal);
        }

        // AJAX Execute Validation (Accept = 2)
        function executeValidation(type, encId, validationVal, partId, btnEl, indCode) {
            swal({
                title: "Setujui Indikator?",
                text: "Indikator " + indCode + " akan disetujui/divalidasi.",
                icon: "warning",
                buttons: {
                    cancel: "Batal",
                    confirm: {
                        text: "Ya, Setujui",
                        value: true,
                        visible: true,
                        className: "btn-success"
                    }
                },
                dangerMode: false,
            }).then(function(confirmed) {
                if (!confirmed) return;

                var url = (type === 'management')
                    ? "{{ route('admin.main.management.validation', '__ID__') }}".replace('__ID__', encId)
                    : "{{ route('admin.main.performance.validation', '__ID__') }}".replace('__ID__', encId);

                var formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('_method', 'PATCH');
                formData.append('validation', validationVal);
                if (type === 'performance' && partId) {
                    formData.append('part_id', partId);
                }

                var $btn = $(btnEl);
                var origHtml = $btn.html();
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    if (data.success) {
                        swal("Berhasil!", "Indikator " + indCode + " telah disetujui.", "success");
                        var $row = $btn.closest('tr');
                        $row.addClass('bg-approved');
                        $row.find('.action-btn-group').html('<span class="badge badge-success py-2 px-3 font-weight-bold" style="font-size:0.75rem;"><i class="fas fa-check mr-1"></i> Disetujui</span>');
                        if ($row.closest('#revisedTable').length) {
                            decrementRevisedCount();
                        }
                        decrementPendingCount();
                    } else {
                        $btn.prop('disabled', false).html(origHtml);
                        swal("Gagal!", data.message || "Terjadi kesalahan.", "error");
                    }
                })
                .catch(function(err) {
                    $btn.prop('disabled', false).html(origHtml);
                    swal("Error!", "Terjadi kesalahan koneksi.", "error");
                });
            });
        }

        // Open Reject Modal
        var currentRejectBtn = null;
        function rejectValidation(type, encId, validationVal, partId, btnEl, indCode) {
            currentRejectBtn = btnEl;
            $('#rejectModalType').val(type);
            $('#rejectModalEncId').val(encId);
            $('#rejectModalPartId').val(partId || '');
            $('#rejectModalIndCode').text(indCode);
            $('#rejectModalNote').val('');
            $('#rejectModalNoteError').addClass('d-none');

            // Copot event focus trap Bootstrap sebelum modal dibuka
            $(document).off('focusin.bs.modal');

            $('#rejectReasonModal').modal({
                backdrop: 'static',
                keyboard: true,
                show: true
            });
        }

        // Submit Reject Reason via AJAX
        function submitRejectReason() {
            var type = $('#rejectModalType').val();
            var encId = $('#rejectModalEncId').val();
            var partId = $('#rejectModalPartId').val();
            var indCode = $('#rejectModalIndCode').text();
            var noteText = $('#rejectModalNote').val().trim();

            if (!noteText) {
                $('#rejectModalNoteError').removeClass('d-none');
                $('#rejectModalNote').focus();
                return;
            }
            $('#rejectModalNoteError').addClass('d-none');

            var url = (type === 'management')
                ? "{{ route('admin.main.management.validation', '__ID__') }}".replace('__ID__', encId)
                : "{{ route('admin.main.performance.validation', '__ID__') }}".replace('__ID__', encId);

            var formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('_method', 'PATCH');
            formData.append('validation', 3);
            formData.append('note', noteText);
            if (type === 'performance' && partId) {
                formData.append('part_id', partId);
            }

            var $submitBtn = $('#btnSubmitReject');
            var origSubmitText = $submitBtn.html();
            $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                $submitBtn.prop('disabled', false).html(origSubmitText);
                if (data.success) {
                    $('#rejectReasonModal').modal('hide');
                    swal("Berhasil Ditolak", "Catatan revisi untuk indikator " + indCode + " telah tersimpan.", "info");
                    if (currentRejectBtn) {
                        var $row = $(currentRejectBtn).closest('tr');
                        $row.addClass('bg-rejected');
                        $row.find('.action-btn-group').html('<span class="badge badge-danger py-2 px-3 font-weight-bold" style="font-size:0.75rem;"><i class="fas fa-times mr-1"></i> Ditolak</span>');
                        if ($row.closest('#revisedTable').length) {
                            decrementRevisedCount();
                        }
                        decrementPendingCount();
                    }
                } else {
                    swal("Gagal!", data.message || "Terjadi kesalahan.", "error");
                }
            })
            .catch(function(err) {
                $submitBtn.prop('disabled', false).html(origSubmitText);
                swal("Error!", "Terjadi kesalahan koneksi.", "error");
            });
        }

        // Relocate modals to body to guarantee they sit above all backdrops & sidebars
        $(document).ready(function () {
            // Disable Bootstrap modal enforceFocus so inputs/textareas inside modals and overlays can always receive focus without being blocked
            if ($.fn.modal && $.fn.modal.Constructor) {
                $.fn.modal.Constructor.prototype._enforceFocus = function() {};
                $.fn.modal.Constructor.prototype.enforceFocus = function() {};
            }
            $(document).off('focusin.bs.modal');

            // Lepaskan focus trap setiap kali modal manapun terbuka
            $(document).on('shown.bs.modal', function() {
                $(document).off('focusin.bs.modal');
            });

            // Handler khusus ketika #rejectReasonModal dibuka bertumpuk di atas #unifiedValidationModal
            $('#rejectReasonModal').on('show.bs.modal', function () {
                $(document).off('focusin.bs.modal');
                setTimeout(function() {
                    $('.modal-backdrop').not('.modal-backdrop-stack').last().addClass('modal-backdrop-stack');
                }, 50);
            });

            $('#rejectReasonModal').on('shown.bs.modal', function () {
                $(document).off('focusin.bs.modal');
                var $note = $('#rejectModalNote');
                $note.trigger('focus');
                var val = $note.val();
                $note.val('').val(val);
            });

            $('#rejectReasonModal').on('hidden.bs.modal', function () {
                // Ketika modal alasan ditutup, pastikan body tetap memiliki class modal-open jika modal utama masih aktif
                if ($('#unifiedValidationModal').hasClass('show') || $('#unifiedValidationModal').is(':visible')) {
                    $('body').addClass('modal-open');
                }
            });

            // Shortcut Ctrl + Enter di textarea untuk langsung submit penolakan
            $('#rejectModalNote').on('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && (e.keyCode === 13 || e.key === 'Enter')) {
                    e.preventDefault();
                    submitRejectReason();
                }
            });

            $('#unifiedValidationModal').appendTo('body');
            $('#puskesmasRevisionModal').appendTo('body');
            $('#rejectReasonModal').appendTo('body');
            $('#docPreviewModal').appendTo('body');
            $('#create').appendTo('body');

            // Cluster Filter for Pending Tab
            $('#clusterFilterGroupPending .cluster-filter-btn').on('click', function () {
                $('#clusterFilterGroupPending .cluster-filter-btn').removeClass('active');
                $(this).addClass('active');
                applyPendingFilter();
            });

            // Search Filter for Pending Tab
            $('#searchPendingInput').on('keyup', function () {
                applyPendingFilter();
            });

            function applyPendingFilter() {
                var selectedCluster = $('#clusterFilterGroupPending .cluster-filter-btn.active').data('cluster');
                var query = $('#searchPendingInput').val().toLowerCase().trim();

                $('#pendingTable tbody tr.pending-item-row').each(function () {
                    var $row = $(this);
                    var rowCluster = $row.data('cluster');
                    var rowSearch = $row.data('search') || '';

                    var matchCluster = (selectedCluster === 'all' || selectedCluster == rowCluster);
                    var matchQuery = (!query || rowSearch.indexOf(query) !== -1);

                    if (matchCluster && matchQuery) {
                        $row.show();
                    } else {
                        $row.hide();
                    }
                });
            }

            // Cluster Filter for Revised Tab (Dinkes)
            $('#clusterFilterGroupRevised .cluster-filter-btn').on('click', function () {
                $('#clusterFilterGroupRevised .cluster-filter-btn').removeClass('active');
                $(this).addClass('active');
                applyRevisedFilter();
            });

            // Search Filter for Revised Tab (Dinkes)
            $('#searchRevisedInput').on('keyup', function () {
                applyRevisedFilter();
            });

            function applyRevisedFilter() {
                var selectedCluster = $('#clusterFilterGroupRevised .cluster-filter-btn.active').data('cluster');
                var query = $('#searchRevisedInput').val().toLowerCase().trim();

                $('#revisedTable tbody tr.revised-item-row').each(function () {
                    var $row = $(this);
                    var rowCluster = $row.data('cluster');
                    var rowSearch = $row.data('search') || '';

                    var matchCluster = (selectedCluster === 'all' || selectedCluster == rowCluster);
                    var matchQuery = (!query || rowSearch.indexOf(query) !== -1);

                    if (matchCluster && matchQuery) {
                        $row.show();
                    } else {
                        $row.hide();
                    }
                });
            }

            // Cluster Filter for Puskesmas Modal
            $('#clusterFilterGroupPuskesmas .cluster-filter-btn').on('click', function () {
                $('#clusterFilterGroupPuskesmas .cluster-filter-btn').removeClass('active');
                $(this).addClass('active');
                applyPuskesmasFilter();
            });

            // Search Filter for Puskesmas Modal
            $('#searchPuskesmasInput').on('keyup', function () {
                applyPuskesmasFilter();
            });

            function applyPuskesmasFilter() {
                var selectedCluster = $('#clusterFilterGroupPuskesmas .cluster-filter-btn.active').data('cluster');
                var query = $('#searchPuskesmasInput').val().toLowerCase().trim();

                $('#puskesmasRejectedTable tbody tr.puskesmas-rejected-row').each(function () {
                    var $row = $(this);
                    var rowCluster = $row.data('cluster');
                    var rowSearch = $row.data('search') || '';

                    var matchCluster = (selectedCluster === 'all' || selectedCluster == rowCluster);
                    var matchQuery = (!query || rowSearch.indexOf(query) !== -1);

                    if (matchCluster && matchQuery) {
                        $row.show();
                    } else {
                        $row.hide();
                    }
                });
            }

            // Document Preview Modal Event
            $('#docPreviewModal').on('show.bs.modal', function (e) {
                setTimeout(function() {
                    $('.modal-backdrop').not('.modal-backdrop-stack').not('.modal-backdrop-doc').last().addClass('modal-backdrop-doc');
                }, 50);

                var btn = $(e.relatedTarget);
                var previewUrl = btn.data('preview-url');
                var downloadUrl = btn.data('download-url');
                var filename = btn.data('filename') || '';
                var ext = (btn.data('ext') || '').toLowerCase();

                $('#docPreviewFilename').text(filename);
                $('#docPreviewDownloadBtn').attr('href', downloadUrl);

                var $body = $('#docPreviewBody');
                $body.html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x text-muted"></i><p class="mt-2 text-muted">Memuat dokumen...</p></div>');

                if (['jpg', 'jpeg', 'png', 'gif', 'webp'].indexOf(ext) !== -1) {
                    $body.html('<div class="text-center p-3"><img src="' + previewUrl + '" class="img-fluid rounded" style="max-height: 70vh;" alt="Dokumen"></div>');
                } else if (ext === 'pdf') {
                    $body.html('<iframe src="' + previewUrl + '" width="100%" height="550px" style="border:none;"></iframe>');
                } else if (ext === 'docx') {
                    fetch(previewUrl)
                        .then(res => res.arrayBuffer())
                        .then(ab => mammoth.convertToHtml({ arrayBuffer: ab }))
                        .then(result => {
                            $body.html('<div class="p-4" style="background:#fff; font-family:serif; line-height:1.6;">' + result.value + '</div>');
                        })
                        .catch(() => {
                            $body.html('<div class="text-center py-5"><p class="text-muted">Gagal memuat pratinjau Word. Silakan unduh dokumen untuk melihatnya.</p></div>');
                        });
                } else if (['xlsx', 'xls'].indexOf(ext) !== -1) {
                    fetch(previewUrl)
                        .then(res => res.arrayBuffer())
                        .then(ab => {
                            var wb = XLSX.read(ab, { type: 'array' });
                            var ws = wb.Sheets[wb.SheetNames[0]];
                            var html = XLSX.utils.sheet_to_html(ws, { id: 'preview-excel-table', editable: false });
                            $body.html('<div class="p-3 table-responsive">' + html + '</div>');
                        })
                        .catch(() => {
                            $body.html('<div class="text-center py-5"><p class="text-muted">Gagal memuat pratinjau Excel. Silakan unduh dokumen untuk melihatnya.</p></div>');
                        });
                } else {
                    $body.html('<div class="text-center py-5"><i class="fas fa-file-download fa-3x text-muted mb-3 d-block"></i><p class="text-muted">Format file tidak mendukung pratinjau langsung.<br>Silakan klik tombol <strong>Unduh File</strong> di bawah.</p></div>');
                }
            });

            // Pulihkan scroll & class modal-open ketika #docPreviewModal ditutup di atas modal Validasi Cepat
            $('#docPreviewModal').on('hidden.bs.modal', function () {
                $('#docPreviewBody').empty();
                if ($('.modal.show').length > 0 || $('#unifiedValidationModal').is(':visible') || $('#puskesmasRevisionModal').is(':visible')) {
                    $('body').addClass('modal-open');
                    if ($('#unifiedValidationModal').hasClass('show')) {
                        $('#unifiedValidationModal').modal('handleUpdate');
                    }
                    if ($('#puskesmasRevisionModal').hasClass('show')) {
                        $('#puskesmasRevisionModal').modal('handleUpdate');
                    }
                }
            });
        });
    </script>
@endpush