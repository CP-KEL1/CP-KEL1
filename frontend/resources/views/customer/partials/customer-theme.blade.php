<style id="kk-customer-theme">
    /* ============================================================
       KEDAI KARO - Unified Customer Mobile Theme
       Warm Espresso & Cream Boutique Cafe Experience
       ============================================================ */
    body {
        background: linear-gradient(160deg, #ede4dd 0%, #dcd0c7 100%) !important;
        color: #3b1c0a;
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    }

    .app,
    .container {
        background: #fffdfb !important;
        box-shadow: 0 20px 54px rgba(42, 18, 6, 0.16);
    }

    .app.kk-espresso-screen {
        background: linear-gradient(148deg, #210f05 0%, #3c1d0c 42%, #683b21 100%) !important;
    }

    /* SIGNATURE ESPRESSO HEADER */
    .header {
        background: linear-gradient(135deg, #3a1c0b 0%, #5b3119 58%, #734327 100%) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 16px rgba(42, 18, 6, 0.2);
    }

    .header h2 {
        color: #ffffff;
        letter-spacing: 0.3px;
    }

    .header .menu-icon,
    .header .back {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.14) !important;
        border: 1px solid rgba(255, 255, 255, 0.22);
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        color: #ffffff !important;
        font-size: 18px !important;
        line-height: 1;
        transition: background 0.16s ease, transform 0.14s ease;
    }

    .header .menu-icon:hover,
    .header .back:hover,
    .header .menu-icon:active,
    .header .back:active {
        background: rgba(255, 255, 255, 0.24) !important;
        transform: scale(0.96);
    }

    .header .kk-cust-bell-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.24);
    }

    /* WELCOME TABLE + AI QUICK STRIP (CATALOG HOME) */
    .kk-welcome-strip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 10px 15px 4px;
    }

    .kk-table-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 999px;
        background: #fff3eb;
        border: 1px solid #efd5c3;
        color: #5c3117;
        font-size: 11px;
        font-weight: 600;
    }

    .kk-ai-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 999px;
        background: linear-gradient(135deg, #5f3319 0%, #3d1d0b 100%);
        color: #fff8f3;
        font-size: 10.5px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 3px 10px rgba(61, 29, 11, 0.2);
        transition: transform 0.14s ease;
    }

    .kk-ai-chip:active {
        transform: scale(0.96);
    }

    /* SEARCH BOX */
    .search-area {
        padding: 8px 15px 6px !important;
    }

    .search-box {
        height: 44px !important;
        border: 1.5px solid #eadfd8 !important;
        border-radius: 14px !important;
        background: #ffffff !important;
        box-shadow: 0 3px 10px rgba(66, 35, 15, 0.06);
        padding: 0 14px !important;
        transition: border-color 0.16s ease, box-shadow 0.16s ease;
    }

    .search-box:focus-within {
        border-color: #7c4d31 !important;
        box-shadow: 0 0 0 3px rgba(124, 77, 49, 0.14);
    }

    .search-box input {
        font-size: 12.5px !important;
        color: #3b1c0a !important;
    }

    /* PRICE UPDATE BANNER */
    .price-banner {
        border-radius: 13px !important;
        background: linear-gradient(135deg, #fff5ec 0%, #faebd9 100%) !important;
        border: 1px solid #ecd3ba !important;
        padding: 10px 12px !important;
        box-shadow: 0 3px 8px rgba(118, 81, 59, 0.08);
    }

    .price-banner-btn {
        background: linear-gradient(135deg, #633519 0%, #3d1d0b 100%) !important;
        border-radius: 999px !important;
        padding: 6px 12px !important;
    }

    /* CATEGORY TILES */
    .categories {
        gap: 10px !important;
        padding: 8px 15px 10px !important;
    }

    .category-item {
        min-width: 68px !important;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .category-image {
        width: 58px !important;
        height: 58px !important;
        border-radius: 16px !important;
        border: 1.5px solid #eee1d8 !important;
        background: linear-gradient(145deg, #ffffff 0%, #f8f0ea 100%) !important;
        box-shadow: 0 3px 10px rgba(66, 35, 15, 0.07);
        font-size: 27px !important;
        margin-bottom: 5px !important;
        transition: transform 0.16s ease, border-color 0.16s ease, background 0.16s ease;
    }

    .category-item small {
        font-size: 10.5px !important;
        font-weight: 600 !important;
        color: #5c3c28;
    }

    .category-item.active .category-image {
        border-color: #5c321a !important;
        background: linear-gradient(145deg, #fff3ea 0%, #f6e1d2 100%) !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(92, 50, 26, 0.16);
    }

    .category-item.active small {
        color: #3a1c0b;
        font-weight: 700 !important;
    }

    /* FLOATING HERO CAROUSEL */
    .carousel {
        margin: 6px 15px 4px !important;
        height: 162px !important;
        border-radius: 18px !important;
        box-shadow: 0 10px 24px rgba(48, 22, 8, 0.18);
    }

    .carousel::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 46px;
        background: linear-gradient(to top, rgba(33, 15, 5, 0.42), transparent);
        pointer-events: none;
    }

    .carousel-dots {
        bottom: 10px !important;
        z-index: 2;
    }

    /* SECTION HEADERS */
    .section {
        padding: 16px 0 0 !important;
    }

    .section-title {
        font-size: 14.5px !important;
        font-weight: 700 !important;
        color: #341707 !important;
    }

    .see-all-link {
        font-size: 11px !important;
        font-weight: 600 !important;
        color: #7c4d31 !important;
    }

    /* HORIZONTAL MENU CARDS (TERLARIS / POPULER) */
    .menu-list {
        gap: 11px !important;
        padding: 2px 15px 12px !important;
    }

    .menu-card {
        flex: 0 0 148px !important;
        width: 148px !important;
        min-height: 162px !important;
        border: 1px solid #f0e4dc !important;
        border-radius: 16px !important;
        padding: 8px !important;
        background: #ffffff !important;
        box-shadow: 0 4px 14px rgba(66, 35, 15, 0.08) !important;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .menu-card:active {
        transform: scale(0.98);
    }

    .menu-photo {
        height: 94px !important;
        border-radius: 12px !important;
        background: linear-gradient(135deg, #f7ede6 0%, #eee0d6 100%) !important;
    }

    .popular-label {
        top: 8px !important;
        left: 8px !important;
        background: linear-gradient(135deg, #ff922e 0%, #e65c12 100%) !important;
        font-size: 8.5px !important;
        font-weight: 700 !important;
        padding: 3px 8px !important;
        border-radius: 10px 0 10px 0 !important;
        box-shadow: 0 2px 6px rgba(230, 92, 18, 0.35);
    }

    .promo-label {
        background: linear-gradient(135deg, #f04444 0%, #c82222 100%) !important;
    }

    .menu-name {
        font-size: 12px !important;
        margin: 8px 2px 2px !important;
        color: #341707 !important;
    }

    .menu-description {
        font-size: 9.5px !important;
        line-height: 1.4 !important;
        height: 27px !important;
        color: #846a5a !important;
    }

    .menu-price {
        font-size: 12.5px !important;
        color: #7c3e18 !important;
        margin: 6px 2px 2px !important;
    }

    /* SEMUA MENU: SPACIOUS 2-COLUMN GRID */
    .all-menu-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 12px !important;
        padding: 2px 15px 16px !important;
    }

    .all-menu-grid .menu-card {
        width: 100% !important;
        min-height: 186px !important;
    }

    .all-menu-grid .menu-photo {
        height: 112px !important;
    }

    .all-menu-grid .menu-name {
        font-size: 13px !important;
    }

    .all-menu-grid .menu-description {
        font-size: 10.5px !important;
        height: 30px !important;
    }

    .all-menu-grid .menu-price {
        font-size: 13px !important;
    }

    .promo-placeholder {
        border-radius: 14px !important;
        border: 1.5px dashed #decab9 !important;
        background: linear-gradient(145deg, #fff8f2 0%, #f8efe7 100%) !important;
        color: #7c604f !important;
        padding: 16px !important;
    }

    /* DAFTAR MENU (MENU-LIST) */
    .cat-pill {
        padding: 7px 15px !important;
        background: #f5ebe4 !important;
        color: #553019 !important;
        font-size: 11.5px !important;
        font-weight: 600 !important;
        transition: all 0.16s ease;
    }

    .cat-pill.active {
        background: linear-gradient(135deg, #5f3319 0%, #3d1d0b 100%) !important;
        color: #ffffff !important;
        box-shadow: 0 3px 10px rgba(61, 29, 11, 0.22);
    }

    .menu-row {
        border-radius: 16px !important;
        padding: 12px !important;
        border: 1px solid #f0e4dc !important;
        box-shadow: 0 4px 12px rgba(66, 35, 15, 0.07) !important;
    }

    .menu-thumb {
        width: 84px !important;
        height: 84px !important;
        border-radius: 12px !important;
        background: linear-gradient(135deg, #f7ede6 0%, #eee0d6 100%) !important;
    }

    .plus-btn {
        width: 32px !important;
        height: 32px !important;
        border-radius: 10px !important;
        border: none !important;
        background: linear-gradient(135deg, #633519 0%, #3d1d0b 100%) !important;
        color: #ffffff !important;
        box-shadow: 0 3px 9px rgba(61, 29, 11, 0.22);
    }

    /* DETAIL MENU: CURVED OVERLAPPING SHEET */
    .menu-image {
        height: 268px !important;
        background: linear-gradient(135deg, #f6ece5 0%, #eadbd0 100%) !important;
    }

    .menu-image + main.content {
        margin-top: -22px;
        border-radius: 24px 24px 0 0;
        background: #fffdfb;
        position: relative;
        z-index: 2;
        padding: 22px 18px 26px !important;
        box-shadow: 0 -8px 24px rgba(42, 18, 6, 0.08);
    }

    .pill-label {
        border-radius: 999px !important;
        padding: 7px 14px !important;
        border: 1.5px solid #e7d9cf !important;
        background: #ffffff !important;
        font-size: 11.5px !important;
    }

    .pill-option input:checked + .pill-label {
        background: linear-gradient(135deg, #5f3319 0%, #3d1d0b 100%) !important;
        border-color: #3d1d0b !important;
        color: #ffffff !important;
        box-shadow: 0 3px 9px rgba(61, 29, 11, 0.2);
    }

    .note-input {
        border-radius: 12px !important;
        border: 1.5px solid #e7d9cf !important;
        background: #ffffff !important;
    }

    .note-input:focus {
        border-color: #7c4d31 !important;
        box-shadow: 0 0 0 3px rgba(124, 77, 49, 0.12);
    }

    .quantity button {
        width: 34px !important;
        height: 34px !important;
        border-radius: 10px !important;
        background: #f5ebe4 !important;
        border: 1px solid #e4d4c8 !important;
    }

    /* CART & CONFIRM CARDS */
    .cart-item {
        background: #ffffff;
        border: 1px solid #f0e4dc !important;
        border-radius: 16px;
        padding: 12px !important;
        margin-bottom: 10px;
        box-shadow: 0 3px 10px rgba(66, 35, 15, 0.06);
    }

    .item-image,
    .review-thumb {
        border-radius: 12px !important;
        background: linear-gradient(135deg, #f7ede6 0%, #eee0d6 100%) !important;
    }

    .summary,
    .card,
    .section,
    .search-card,
    .order-card {
        border-radius: 16px !important;
        border: 1px solid #f0e4dc !important;
        background: #ffffff !important;
        box-shadow: 0 4px 12px rgba(66, 35, 15, 0.06);
    }

    .table-circle {
        border: 3px solid #f3c89b !important;
        box-shadow: 0 6px 16px rgba(42, 18, 6, 0.18) !important;
    }

    .pay-option {
        border-radius: 12px !important;
        border: 1.5px solid #eadfd8 !important;
        padding: 12px !important;
        transition: border-color 0.15s ease, background 0.15s ease;
    }

    .pay-option:has(input:checked) {
        border-color: #5c321a !important;
        background: #fff7f1 !important;
    }

    .pay-option input {
        accent-color: #5c321a !important;
    }

    /* ORDER SUCCESS */
    .success-icon {
        box-shadow: 0 8px 22px rgba(0, 153, 0, 0.28);
    }

    .wait-pill {
        background: linear-gradient(135deg, #fff3e8 0%, #f5e2d0 100%) !important;
        border: 1px solid #ead0b8;
        border-radius: 999px !important;
        padding: 9px 20px !important;
    }

    .barcode-section {
        border-radius: 16px !important;
        box-shadow: 0 4px 14px rgba(66, 35, 15, 0.06);
    }

    /* AI KARO ASISTEN */
    .user-bubble {
        background: linear-gradient(135deg, #5f3319 0%, #3d1d0b 100%) !important;
        color: #ffffff !important;
        border: none !important;
        box-shadow: 0 4px 12px rgba(61, 29, 11, 0.22);
        padding: 10px 15px !important;
    }

    .ai-note-pill {
        background: #fff8f2 !important;
        border: 1px solid #edd9c8 !important;
        border-left: 3.5px solid #7c4d31 !important;
        border-radius: 12px !important;
        color: #61412d !important;
        padding: 10px 12px !important;
    }

    .featured-card,
    .other-card {
        border-radius: 15px !important;
        border: 1px solid #f0e4dc !important;
        box-shadow: 0 4px 12px rgba(66, 35, 15, 0.07) !important;
    }

    .featured-photo,
    .other-thumb {
        border-radius: 11px !important;
        background: linear-gradient(135deg, #f7ede6 0%, #eee0d6 100%) !important;
    }

    .prompt-chip {
        background: #fff3eb !important;
        border: 1px solid #ebd2c0 !important;
        color: #5a3017 !important;
        padding: 6px 13px !important;
        font-weight: 600 !important;
    }

    .chat-input-bar {
        background: rgba(255, 253, 251, 0.96) !important;
        backdrop-filter: blur(10px);
        box-shadow: 0 -4px 16px rgba(42, 18, 6, 0.07);
    }

    .chat-input-bar input {
        background: #ffffff !important;
        border: 1.5px solid #e7d9cf !important;
        height: 42px !important;
    }

    .chat-input-bar input:focus {
        border-color: #7c4d31 !important;
        box-shadow: 0 0 0 3px rgba(124, 77, 49, 0.12);
    }

    /* UNIFIED DIMENSIONAL PRIMARY BUTTONS */
    .add-button:not(:disabled),
    .checkout-cta,
    .btn-confirm:not(:disabled),
    .add-pill-btn,
    .other-add-btn,
    .cart-cta,
    .send-btn,
    .search-row button,
    .note-save-btn {
        background: linear-gradient(135deg, #633519 0%, #3d1d0b 100%) !important;
        color: #ffffff !important;
        border: none !important;
        box-shadow: 0 6px 16px rgba(61, 29, 11, 0.24);
        transition: transform 0.14s ease, filter 0.14s ease;
    }

    .add-button:not(:disabled):active,
    .checkout-cta:active,
    .btn-confirm:not(:disabled):active,
    .add-pill-btn:active,
    .other-add-btn:active,
    .cart-cta:active,
    .send-btn:active {
        transform: scale(0.98);
        filter: brightness(1.06);
    }

    /* WELCOME & INVALID QR FULL-ESPRESSO SCREENS */
    .welcome-card,
    .app > .card {
        border-radius: 24px !important;
        box-shadow: 0 20px 44px rgba(18, 7, 2, 0.34) !important;
    }

    .start-button {
        background: linear-gradient(135deg, #633519 0%, #3d1d0b 100%) !important;
        color: #ffffff !important;
        border: none !important;
        height: 36px !important;
        padding: 0 22px !important;
        font-size: 11.5px !important;
        box-shadow: 0 6px 16px rgba(61, 29, 11, 0.3) !important;
    }

    /* FULL EDGE-TO-EDGE ON PHONES */
    @media (max-width: 440px) {
        .app,
        .container {
            box-shadow: none;
        }
    }
</style>
