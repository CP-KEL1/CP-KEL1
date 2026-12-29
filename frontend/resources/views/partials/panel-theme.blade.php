<style id="kk-panel-theme">
    /* ============================================================
       KEDAI KARO - Unified Desktop Panel Theme
       Reference: owner/dashboard.blade.php
       ============================================================ */
    body {
        background: #a18e87 !important;
        color: #42230f;
        font-family: Arial, sans-serif;
    }

    .dashboard {
        display: flex;
        min-height: 100vh;
        padding: 0;
        gap: 0;
    }

    /* SIDEBAR */
    .sidebar {
        position: static;
        width: 245px;
        min-width: 245px;
        height: auto;
        min-height: 100vh;
        background: #ffffff;
        padding: 22px 14px;
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        box-shadow: 2px 0 12px rgba(66, 35, 15, 0.08);
    }

    .sidebar .logo {
        text-align: center;
        margin-bottom: 26px;
    }

    .sidebar .logo img {
        width: 155px;
        height: 155px;
        object-fit: contain;
        display: block;
        margin: 0 auto;
    }

    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .sidebar-menu form {
        margin: 0;
        width: 100%;
    }

    .sidebar-menu .menu-item {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 46px;
        padding: 9px 10px;
        color: #42230f;
        text-decoration: none;
        font-family: Arial, sans-serif;
        font-size: 15px;
        font-weight: 500;
        border-radius: 8px;
        transition: background 0.18s ease, color 0.18s ease;
        border: none;
        background: transparent;
        width: 100%;
        cursor: pointer;
        text-align: left;
        margin-bottom: 0;
        line-height: 1.25;
    }

    .sidebar-menu .menu-item:hover {
        background: #fff0eb;
        color: #42230f;
    }

    .sidebar-menu .menu-item.active {
        background: #fff0eb;
        color: #42230f;
        font-weight: 700;
        box-shadow: inset 3px 0 0 #76513b;
    }

    .sidebar-menu .menu-icon {
        width: 34px;
        flex-shrink: 0;
        text-align: center;
        font-size: 22px;
        line-height: 1;
    }

    .sidebar-menu .menu-label-text {
        flex: 1;
        min-width: 0;
    }

    .sidebar-menu .kk-sidebar-notif-badge {
        margin-left: auto;
        flex-shrink: 0;
    }

    .sidebar-menu .menu-divider {
        border: none;
        border-top: 1px solid #d9ccc5;
        margin: 10px 8px;
    }

    .sidebar-menu .menu-item.logout {
        color: #e84d5b;
        font-weight: 700;
        border-top: none;
        padding-top: 9px;
    }

    .sidebar-menu .menu-item.logout:hover {
        background: #fff0f0;
        color: #d63544;
    }

    /* MAIN CONTENT */
    .main-content {
        flex: 1;
        min-width: 0;
        padding: 18px 18px 24px;
        margin-left: 0;
        overflow-x: visible;
    }

    /* HEADER */
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 8px 20px;
        margin-bottom: 0;
        gap: 15px;
        flex-wrap: wrap;
        color: #42230f;
    }

    .header h1 {
        font-family: Arial, sans-serif;
        font-size: 28px;
        font-weight: 700;
        color: #42230f;
        margin-bottom: 4px;
        line-height: 1.2;
    }

    .header p {
        font-family: Arial, sans-serif;
        color: #ffffff;
        font-size: 12.5px;
        opacity: 0.96;
        margin: 0;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .header .date {
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 500;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .header .profile {
        display: flex;
        align-items: center;
        gap: 9px;
        border-left: 1px solid rgba(255, 255, 255, 0.78);
        padding: 0 0 0 12px;
        width: auto;
        height: auto;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
        color: #ffffff;
        flex-shrink: 0;
    }

    .header .profile-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #ffffff;
        color: #42230f;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 13px;
        font-weight: 700;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(66, 35, 15, 0.14);
    }

    .header .profile-info {
        font-size: 11.5px;
        line-height: 1.4;
        color: #ffffff;
        text-align: left;
    }

    .header .profile-info strong {
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
    }

    .header .profile-info span {
        color: rgba(255, 255, 255, 0.92);
        font-size: 11px;
    }

    /* MAIN WHITE PANEL SURFACE */
    .kk-page-surface {
        background: #ffffff;
        border-radius: 10px;
        padding: 22px;
        box-shadow: 0 4px 16px rgba(66, 35, 15, 0.12);
        min-height: calc(100vh - 108px);
    }

    /* HARMONIZED STAT / SUMMARY CARDS */
    .kk-page-surface .stat-card,
    .kk-page-surface .summary-card,
    .kk-page-surface .notif-stat-card {
        background: #f6f0ee;
        border: 1px solid #eadfd9;
        border-radius: 10px;
        box-shadow: 0 3px 6px rgba(66, 35, 15, 0.1);
    }

    /* HARMONIZED POS PANEL CARDS */
    .main-content .pos-grid .panel-card {
        border-radius: 10px;
        box-shadow: 0 4px 16px rgba(66, 35, 15, 0.12);
    }

    /* HARMONIZED TABLES (EXCLUDE THERMAL RECEIPT & PREVIEW) */
    .kk-page-surface table:not(.receipt-table) thead th {
        background: #f0ecea;
        color: #42230f;
        font-weight: 700;
    }

    .kk-page-surface table:not(.receipt-table) tbody td {
        border-bottom-color: #efe9e5;
    }

    .kk-page-surface table:not(.receipt-table) tbody tr:hover {
        background: #faf6f4;
    }

    /* HARMONIZED ALERTS */
    .main-content .alert,
    .kk-page-surface .alert,
    .main-content .alert-success,
    .main-content .alert-error,
    .kk-page-surface .alert-success,
    .kk-page-surface .alert-error {
        border-radius: 8px;
    }

    /* HARMONIZED PAGINATION (NO OVERSIZED TAILWIND SVGs) */
    .pagination {
        margin-top: 18px;
    }

    .pagination svg {
        width: 16px !important;
        height: 16px !important;
        max-width: 16px !important;
        max-height: 16px !important;
    }

    .kk-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 6px;
        font-size: 12.5px;
        color: #7b6659;
    }

    .kk-pagination-info strong {
        color: #42230f;
    }

    .kk-pagination-list {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex-wrap: wrap;
    }

    .kk-page-btn {
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        border-radius: 8px;
        border: 1px solid #e2d4cc;
        background: #ffffff;
        color: #42230f;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 600;
        transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    a.kk-page-btn:hover {
        background: #fff0eb;
        border-color: #c8b2a5;
        color: #42230f;
    }

    .kk-page-btn.active {
        background: #76513b;
        border-color: #76513b;
        color: #ffffff;
    }

    .kk-page-btn.disabled {
        background: #f6f0ee;
        color: #b4a297;
        border-color: #eadfd9;
        cursor: not-allowed;
    }

    .kk-page-ellipsis {
        padding: 0 6px;
        color: #9c8477;
        font-weight: 700;
    }

    /* PRESERVE THERMAL RECEIPT MONOSPACE */
    .receipt-card,
    .receipt-card *,
    .preview-paper,
    .preview-paper * {
        font-family: 'Courier New', Courier, monospace;
    }

    /* RESPONSIVE */
    @media (max-width: 960px) {
        .dashboard {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
            min-width: 0;
            min-height: auto;
            padding: 16px 14px;
            box-shadow: 0 2px 10px rgba(66, 35, 15, 0.08);
        }

        .sidebar .logo {
            margin-bottom: 14px;
        }

        .sidebar .logo img {
            width: 100px;
            height: 100px;
        }

        .sidebar-menu {
            flex-direction: row;
            flex-wrap: wrap;
            gap: 6px;
        }

        .sidebar-menu .menu-item {
            width: auto;
            min-height: 40px;
            padding: 8px 10px;
            font-size: 13.5px;
        }

        .sidebar-menu .menu-icon {
            width: 24px;
            font-size: 18px;
        }

        .sidebar-menu form {
            width: auto;
        }

        .sidebar-menu .menu-divider {
            display: none;
        }

        .main-content {
            padding: 14px;
        }

        .header {
            padding: 0 4px 16px;
        }

        .header h1 {
            font-size: 23px;
        }

        .kk-page-surface {
            padding: 16px;
            min-height: auto;
        }
    }

    @media print {
        body {
            background: #ffffff !important;
        }

        .sidebar,
        .header,
        .no-print {
            display: none !important;
        }

        .dashboard {
            display: block !important;
        }

        .main-content {
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
        }

        .kk-page-surface {
            background: transparent !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            padding: 0 !important;
            min-height: 0 !important;
        }
    }
</style>
