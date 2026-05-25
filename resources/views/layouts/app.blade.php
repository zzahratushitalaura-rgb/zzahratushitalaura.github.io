<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PustakaKita')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f7f4ef;
            --surface: #fffefa;
            --soft: #efe4d4;
            --line: #e4d6c4;
            --ink: #27231f;
            --muted: #7e7065;
            --brown: #8d6a44;
            --brown-dark: #5d3d28;
            --black: #171412;
            --success: #198754;
            --warning: #b7791f;
            --danger: #bd3131;
            --shadow: 0 24px 60px rgba(47, 41, 36, .10);
        }
        [data-theme="dark"] {
            --bg: #141210;
            --surface: #201c19;
            --soft: #2b241e;
            --line: #3b3128;
            --ink: #fff7ec;
            --muted: #b7a99a;
            --shadow: 0 24px 60px rgba(0, 0, 0, .24);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(143, 106, 69, .12), transparent 32rem),
                var(--bg);
            font-family: Poppins, Inter, system-ui, sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        .app { display: grid; grid-template-columns: 280px minmax(0, 1fr); min-height: 100vh; }
        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 24px;
            border-right: 1px solid rgba(255, 250, 240, .12);
            background:
                linear-gradient(180deg, rgba(255, 250, 240, .08), transparent 26rem),
                #5b0303;
            backdrop-filter: blur(18px);
            color: #fffaf0;
        }
        [data-theme="dark"] .sidebar { background: #3f0808; }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 28px; font-weight: 900; font-size: 20px; }
        .brand-mark { width: 44px; height: 44px; display: grid; place-items: center; border-radius: 14px; color: #5b0303; background: #fffaf0; box-shadow: 0 12px 24px rgba(23, 0, 0, .28); }
        .nav-title { margin: 20px 0 9px; color: rgba(255, 250, 240, .58); font-size: 11px; font-weight: 900; letter-spacing: .08em; text-transform: uppercase; }
        .nav { display: grid; gap: 8px; }
        .nav a, .logout-button {
            width: 100%;
            min-height: 44px;
            display: flex;
            align-items: center;
            gap: 11px;
            border: 0;
            border-radius: 14px;
            padding: 10px 12px;
            color: rgba(255, 250, 240, .72);
            background: transparent;
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
        }
        .nav a:hover, .nav a.active, .logout-button:hover { color: #5b0303; background: #fffaf0; transform: translateX(3px); }
        .logout-form { margin-top: 18px; }
        .main { min-width: 0; }
        .topbar {
            position: sticky;
            top: 0;
            z-index: 8;
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 0 32px;
            border-bottom: 1px solid #e7d8c2;
            background: rgba(255, 250, 240, .84);
            backdrop-filter: blur(18px);
        }
        [data-theme="dark"] .topbar { background: rgba(20, 18, 16, .78); }
        .page-title { margin: 0; font-size: 26px; line-height: 1.1; }
        .user-chip { display: inline-flex; align-items: center; gap: 10px; border: 1px solid var(--line); border-radius: 999px; padding: 8px 12px; background: var(--surface); color: var(--muted); font-weight: 800; }
        .avatar { width: 34px; height: 34px; display: grid; place-items: center; border-radius: 50%; color: #fff; background: var(--black); font-size: 12px; }
        .topbar-actions { display: flex; align-items: center; gap: 10px; }
        .admin-top-logout {
            min-height: 36px;
            border: 0;
            border-radius: 999px;
            padding: 8px 13px;
            color: #fffaf0;
            background: #5b0303;
            font-size: 13px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 12px 24px rgba(91, 3, 3, .16);
        }
        .admin-top-logout:hover { transform: translateY(-1px); }
        .content { width: min(1180px, calc(100% - 40px)); margin: 0 auto; padding: 30px 0 52px; }
        .grid { display: grid; gap: 18px; }
        .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .card { border: 1px solid var(--line); border-radius: 18px; background: var(--surface); box-shadow: 0 18px 42px rgba(91, 3, 3, .08); }
        .panel { padding: 22px; }
        .hero { padding: 34px; color: #fff8ed; background: linear-gradient(135deg, #5b0303, #8a4540 68%, #b87556); box-shadow: var(--shadow); }
        .hero h2 { margin: 0; font-size: clamp(32px, 4vw, 54px); line-height: 1.04; }
        .hero p { max-width: 680px; color: rgba(255, 248, 237, .72); line-height: 1.8; }
        .stat strong { display: block; font-size: 34px; }
        .stat span, .muted { color: var(--muted); }
        .btn { min-height: 36px; display: inline-flex; align-items: center; justify-content: center; gap: 7px; border: 0; border-radius: 10px; padding: 8px 13px; color: #fffaf0; background: #5b0303; font-size: 13px; font-weight: 800; cursor: pointer; transition: .2s ease; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 10px 22px rgba(23, 20, 18, .14); }
        .btn.soft { color: #5b0303; background: #f0e4d2; box-shadow: none; }
        .btn.danger { background: var(--danger); }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 12px; border-bottom: 1px solid var(--line); text-align: left; vertical-align: top; }
        th { color: var(--muted); font-size: 12px; text-transform: uppercase; letter-spacing: .06em; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .span-2 { grid-column: 1 / -1; }
        label { display: grid; gap: 7px; color: var(--muted); font-size: 13px; font-weight: 800; }
        input, select, textarea {
            width: 100%;
            min-height: 46px;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 11px 13px;
            color: var(--ink);
            background: var(--surface);
            outline: 0;
        }
        textarea { min-height: 110px; resize: vertical; }
        input:focus, select:focus, textarea:focus { border-color: var(--brown); box-shadow: 0 0 0 4px rgba(143, 106, 69, .13); }
        .badge { display: inline-flex; border-radius: 999px; padding: 6px 10px; color: var(--brown-dark); background: var(--soft); font-size: 12px; font-weight: 900; }
        .badge.success { color: var(--success); background: rgba(25, 135, 84, .12); }
        .badge.warn { color: var(--warning); background: rgba(183, 121, 31, .14); }
        .badge.danger { color: var(--danger); background: rgba(189, 49, 49, .12); }
        .toolbar { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; margin-bottom: 18px; }
        .searchbar { display: flex; flex-wrap: wrap; gap: 10px; flex: 1; }
        .empty { padding: 34px; text-align: center; color: var(--muted); border: 1px dashed var(--line); border-radius: 20px; background: rgba(255, 253, 248, .5); }
        .toast { position: fixed; right: 22px; bottom: 22px; z-index: 40; max-width: 360px; border-radius: 18px; padding: 14px 16px; color: #fff; background: var(--black); box-shadow: var(--shadow); animation: rise .35s ease; }
        .loader { position: fixed; inset: 0; z-index: 60; display: grid; place-items: center; background: var(--bg); transition: opacity .3s ease, visibility .3s ease; }
        .loader.hidden { opacity: 0; visibility: hidden; }
        .spinner { width: 46px; height: 46px; border: 4px solid var(--line); border-top-color: var(--brown-dark); border-radius: 50%; animation: spin .8s linear infinite; }
        .theme-toggle { border: 1px solid var(--line); border-radius: 999px; padding: 9px 12px; color: var(--ink); background: var(--surface); cursor: pointer; font-weight: 900; }
        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes rise { from { transform: translateY(12px); opacity: 0; } }
        @media (max-width: 980px) {
            .app { grid-template-columns: 1fr; }
            .sidebar { position: static; height: auto; }
            .nav { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-2, .grid-3, .grid-4, .form-grid { grid-template-columns: 1fr; }
            .topbar { align-items: flex-start; flex-direction: column; padding: 18px 20px; }
            .content { width: min(100% - 28px, 1180px); }
        }
        body.user-theme { color: #e8ccc4; background: #5b0303; }
        .user-app {
            display: block;
            min-height: 100vh;
            background: #5b0303;
        }
        .user-app .sidebar {
            position: sticky;
            top: 0;
            z-index: 20;
            width: min(1200px, calc(100% - 48px));
            height: auto;
            margin: 0 auto;
            padding: 18px 0 12px;
            border: 0;
            background: #5b0303;
            backdrop-filter: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
        }
        .user-app .brand { margin: 0; color: #efd9cf; font-size: 20px; }
        .user-app .brand-mark { display: none; }
        .user-app .nav-title { display: none; }
        .user-app .nav {
            display: flex;
            gap: 26px;
            margin-left: auto;
        }
        .user-app .nav a,
        .user-app .logout-button {
            width: auto;
            min-height: 36px;
            padding: 8px 0;
            border-radius: 0;
            color: #f3e5d5;
            background: transparent;
            font-size: 13px;
            font-weight: 600;
        }
        .user-app .nav a:hover,
        .user-app .nav a.active,
        .user-app .logout-button:hover {
            color: #fff8ed;
            background: transparent;
            transform: none;
        }
        .user-app .logout-form { margin: 0; }
        .user-app .topbar { display: none; }
        .user-app .content {
            width: min(1280px, calc(100% - 56px));
            padding: 26px 0 72px;
        }
        .pk-section {
            margin-top: 34px;
            border-radius: 14px;
            padding: 28px;
            color: #5b0303;
            background: #f2ead9;
        }
        .dashboard-shell {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 420px;
            gap: 34px;
            align-items: center;
            min-height: 360px;
            padding: 42px;
            border-radius: 14px;
            background: #4f0303;
            color: #efd9cf;
        }
        .pk-pill {
            display: inline-flex;
            align-items: center;
            width: max-content;
            max-width: 100%;
            border-radius: 999px;
            padding: 9px 18px;
            color: #5b0303;
            background: #f2ead9;
            font-weight: 500;
        }
        .dashboard-intro h1 {
            margin: 16px 0 12px;
            max-width: 480px;
            color: #d5aaa1;
            font-size: 38px;
            line-height: 1.2;
        }
        .dashboard-intro p { max-width: 520px; line-height: 1.75; color: #e1c9bf; font-size: 15px; }
        .user-app .btn {
            border-radius: 999px;
            background: #8a4540;
            color: #e8c9c0;
            font-size: 13px;
        }
        .best-panel {
            border-radius: 14px;
            padding: 26px;
            background: #f2ead9;
            color: #5b0303;
        }
        .best-panel h2,
        .pk-section h2 {
            margin: 0 0 18px;
            font-size: 19px;
            font-weight: 500;
        }
        .best-list { display: grid; gap: 18px; }
        .best-item {
            display: grid;
            grid-template-columns: 54px 1fr auto;
            gap: 14px;
            align-items: center;
            border-radius: 13px;
            padding: 14px;
            background: #5b0303;
            color: #d5aaa1;
        }
        .best-thumb {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 7px;
            background: #d5aaa1;
            font-size: 24px;
        }
        .best-item strong { display: block; color: #e8c9c0; line-height: 1.15; }
        .best-item small { color: #f2ead9; }
        .best-item img {
            width: 48px;
            height: 68px;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 0 8px 14px rgba(0, 0, 0, .22);
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-top: 24px;
        }
        .summary-grid article {
            border-radius: 12px;
            padding: 22px;
            background: #f2ead9;
            color: #5b0303;
        }
        .summary-grid span { display: block; color: #8b665f; font-size: 13px; }
        .summary-grid strong { display: block; margin-top: 8px; font-size: 26px; }
        .section-heading {
            display: flex;
            justify-content: space-between;
            gap: 22px;
            align-items: flex-end;
            margin-bottom: 22px;
        }
        .section-heading span { color: #9b756e; font-size: 13px; font-weight: 700; text-transform: uppercase; }
        .section-heading h1,
        .section-heading h2 { margin: 4px 0 0; color: #5b0303; font-size: 28px; font-weight: 800; }
        .history-list { display: grid; gap: 12px; }
        .history-list article {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 120px 150px;
            gap: 16px;
            align-items: center;
            border-radius: 9px;
            padding: 16px 18px;
            background: #5b0303;
            color: #efd9cf;
        }
        .history-list span { color: #d5aaa1; text-transform: capitalize; }
        .history-list small { text-align: right; color: #c29a92; }
        .catalog-page {
            border-radius: 12px;
            padding: 34px;
            background: #fffaf0;
            color: #3a1714;
            box-shadow: 0 26px 60px rgba(31, 0, 0, .16);
        }
        .catalog-page .section-heading {
            align-items: center;
            border-bottom: 1px solid #eadcc8;
            padding-bottom: 22px;
            margin-bottom: 26px;
        }
        .catalog-page .section-heading span { color: #8a4540; letter-spacing: .12em; }
        .catalog-page .section-heading h1 {
            color: #3a1714;
            font-size: 34px;
            line-height: 1.08;
        }
        .catalog-filter { display: flex; gap: 10px; flex-wrap: wrap; justify-content: flex-end; }
        .catalog-filter input,
        .catalog-filter select {
            min-height: 44px;
            border-color: #eadcc8;
            border-radius: 10px;
            background: #fffdf8;
        }
        .catalog-filter input { width: 300px; }
        .catalog-filter select { width: 210px; }
        .book-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }
        .book-card {
            overflow: hidden;
            border: 1px solid #eadcc8;
            border-radius: 8px;
            background: #fffdf8;
            color: #4d2a26;
            box-shadow: 0 16px 34px rgba(55, 38, 23, .09);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 22px 42px rgba(55, 38, 23, .14);
        }
        .book-cover-wrap {
            display: grid;
            place-items: center;
            height: 250px;
            background: linear-gradient(135deg, #efe4d4, #d8c0a4);
        }
        .book-cover {
            width: 132px;
            height: 198px;
            object-fit: cover;
            border-radius: 4px;
            box-shadow: 0 16px 28px rgba(0, 0, 0, .25);
            background: #f2ead9;
        }
        .catalog-cover-art {
            width: 132px;
            min-height: 198px;
            display: grid;
            align-content: space-between;
            border: 2px solid rgba(255, 250, 240, .42);
            border-radius: 6px;
            padding: 16px 12px;
            color: #fffaf0;
            background:
                linear-gradient(150deg, rgba(255, 255, 255, .12), transparent 38%),
                linear-gradient(160deg, var(--cover-tone), #230606);
            box-shadow: 0 16px 28px rgba(0, 0, 0, .25);
            text-align: center;
        }
        .catalog-cover-art span,
        .catalog-cover-art small {
            color: #f2ead9;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .catalog-cover-art strong {
            display: -webkit-box;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 4;
            color: #fffaf0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 20px;
            line-height: 1.06;
        }
        .catalog-cover-art.cover-fallback { display: none; }
        .book-card-body { padding: 18px 18px 20px; }
        .book-card-meta {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
            color: #8a4540;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }
        .book-card h3 {
            min-height: 48px;
            display: -webkit-box;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            margin: 0;
            color: #3a1714;
            font-size: 18px;
            line-height: 1.32;
        }
        .book-card p { margin: 5px 0 10px; color: #6f6258; }
        .book-card .book-synopsis {
            min-height: 102px;
            display: -webkit-box;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 4;
            margin: 12px 0 16px;
            color: #5f5148;
            font-size: 13px;
            line-height: 1.65;
        }
        .tiny-actions { display: flex; justify-content: space-between; gap: 10px; }
        .tiny-actions .badge,
        .tiny-actions .btn {
            min-height: 28px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 11px;
            background: #f0e4d2;
            color: #5b0303;
            box-shadow: none;
        }
        .tiny-actions .btn { color: #fffaf0; background: #5b0303; }
        .detail-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 380px;
            min-height: 700px;
            overflow: hidden;
            border: 1px solid rgba(255, 250, 240, .14);
            border-radius: 14px;
            background: #fffaf0;
            box-shadow: 0 28px 64px rgba(31, 0, 0, .2);
        }
        .detail-main {
            padding: 38px 46px 44px;
            color: #3a1714;
            background:
                linear-gradient(135deg, rgba(91, 3, 3, .08), transparent 42%),
                #fffaf0;
        }
        .detail-back {
            display: inline-flex;
            width: max-content;
            margin-bottom: 24px;
            border-radius: 999px;
            padding: 8px 14px;
            color: #5b0303;
            background: #f0e4d2;
            font-size: 12px;
            font-weight: 900;
        }
        .detail-top {
            display: grid;
            grid-template-columns: 240px minmax(0, 1fr);
            gap: 34px;
            align-items: start;
        }
        .detail-cover-frame {
            display: grid;
            place-items: center;
            border-radius: 12px;
            padding: 24px;
            background: linear-gradient(145deg, #5b0303, #8a4540);
            box-shadow: inset 0 0 0 1px rgba(255, 250, 240, .12);
        }
        .detail-cover-frame .book-cover,
        .detail-cover-frame .catalog-cover-art {
            width: 174px;
            height: 260px;
        }
        .detail-cover-fallback { display: none; }
        .detail-copy { min-width: 0; padding-top: 8px; }
        .detail-category {
            display: inline-flex;
            border-radius: 999px;
            padding: 7px 12px;
            color: #fffaf0;
            background: #5b0303;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .detail-copy h1 {
            margin: 18px 0 8px;
            color: #3a1714;
            font-size: clamp(32px, 4vw, 52px);
            line-height: 1.02;
        }
        .detail-author {
            margin: 0 0 24px;
            color: #7a655a;
            font-size: 16px;
            font-weight: 700;
        }
        .detail-facts {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        .detail-facts div {
            border: 1px solid #eadcc8;
            border-radius: 10px;
            padding: 12px;
            background: #fffdf8;
        }
        .detail-facts span {
            display: block;
            margin-bottom: 5px;
            color: #8a7a69;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }
        .detail-facts strong {
            color: #3a1714;
            font-size: 14px;
            line-height: 1.35;
        }
        .detail-synopsis {
            margin-top: 34px;
            border-top: 1px solid #eadcc8;
            padding-top: 26px;
        }
        .detail-synopsis span {
            color: #8a4540;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: .1em;
            text-transform: uppercase;
        }
        .detail-synopsis p {
            max-width: 720px;
            margin: 10px 0 0;
            color: #5f5148;
            font-size: 15px;
            line-height: 1.8;
        }
        .detail-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 38px;
        }
        .detail-borrow {
            min-width: 190px;
            min-height: 50px;
            border-radius: 999px;
            font-size: 15px;
        }
        .review-panel {
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding: 34px 28px;
            background: #5b0303;
            color: #fffaf0;
        }
        .review-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            border-bottom: 1px solid rgba(255, 250, 240, .18);
            padding-bottom: 18px;
            margin-bottom: 4px;
        }
        .review-heading span {
            color: #fffaf0;
            font-size: 28px;
            font-weight: 900;
            letter-spacing: .04em;
            text-transform: uppercase;
        }
        .review-heading strong {
            border-radius: 999px;
            padding: 7px 10px;
            color: #5b0303;
            background: #f2ead9;
            font-size: 11px;
            font-weight: 900;
        }
        .review-card {
            display: grid;
            grid-template-columns: 42px minmax(0, 1fr);
            gap: 12px;
            border: 1px solid rgba(255, 250, 240, .13);
            border-radius: 12px;
            padding: 14px;
            background: rgba(255, 250, 240, .08);
            color: #fffaf0;
        }
        .review-avatar {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: #5b0303;
            background: #f2ead9;
            font-weight: 900;
        }
        .review-card strong { display: block; color: #fffaf0; line-height: 1.25; }
        .review-stars {
            margin-top: 3px;
            color: #f0c66e;
            font-size: 13px;
            letter-spacing: .04em;
        }
        .review-card p {
            margin: 8px 0 0;
            color: #e8c9c0;
            font-size: 13px;
            line-height: 1.6;
        }
        .review-empty {
            border: 1px dashed rgba(255, 250, 240, .22);
            border-radius: 12px;
            padding: 18px;
            background: rgba(255, 250, 240, .08);
        }
        .review-empty strong { color: #fffaf0; font-size: 17px; }
        .review-empty p {
            margin: 8px 0 0;
            color: #e8c9c0;
            line-height: 1.6;
        }
        .review-form {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 72px auto;
            gap: 8px;
            margin-top: auto;
            border: 1px solid rgba(255, 250, 240, .14);
            border-radius: 14px;
            padding: 10px;
            background: rgba(255, 250, 240, .12);
        }
        .review-form input,
        .review-form select {
            min-height: 42px;
            border: 0;
            border-radius: 10px;
            color: #3a1714;
            background: #fffaf0;
            font-size: 13px;
        }
        .review-form button {
            border: 0;
            border-radius: 10px;
            padding: 0 14px;
            color: #5b0303;
            background: #f0c66e;
            font-weight: 900;
            cursor: pointer;
        }
        .borrow-card {
            width: min(940px, 100%);
            margin: 24px auto 0;
            border-radius: 18px;
            padding: 34px 58px;
            background: #4b0505;
            box-shadow: 0 20px 46px rgba(0, 0, 0, .22);
        }
        .borrow-card h1 {
            margin: 8px 0;
            color: #fff8ed;
            font-size: 34px;
            letter-spacing: .06em;
            text-align: center;
        }
        .borrow-card .muted { color: #e0c1b6; text-align: center; }
        .borrow-card label {
            color: #dfc0b5;
            font-size: 15px;
        }
        .borrow-card input {
            min-height: 54px;
            border-color: rgba(223, 192, 181, .32);
            border-radius: 12px;
            color: #fff;
            background: rgba(168, 82, 78, .42);
            font-size: 15px;
        }
        .borrow-card input::placeholder { color: #9f8d87; }
        .borrow-card input[type="checkbox"] {
            width: 18px;
            min-height: 18px;
            accent-color: #f2ead9;
        }
        .borrow-card .btn {
            width: 100%;
            min-height: 54px;
            margin-top: 24px;
            border: 1px solid rgba(223, 192, 181, .22);
            border-radius: 12px;
            font-size: 16px;
            letter-spacing: .12em;
            color: #fff8ed;
            background: rgba(168, 82, 78, .5);
        }
        .profile-hero,
        .history-panel {
            border-radius: 12px;
            padding: 28px;
            background: #f2ead9;
            color: #5b0303;
        }
        .admin-hero {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 280px;
            gap: 24px;
            align-items: stretch;
            overflow: hidden;
            position: relative;
            border-radius: 22px;
            padding: 34px;
            color: #fffaf0;
            background:
                linear-gradient(135deg, rgba(255, 250, 240, .12), transparent 38%),
                linear-gradient(135deg, #4b0303, #7d1919 62%, #b87556);
            box-shadow: 0 28px 70px rgba(91, 3, 3, .22);
        }
        .admin-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(115deg, transparent 0 54%, rgba(255, 250, 240, .13) 54% 55%, transparent 55%),
                radial-gradient(circle at 86% 8%, rgba(255, 250, 240, .22), transparent 13rem);
        }
        .admin-hero > div,
        .admin-hero aside { position: relative; z-index: 1; }
        .admin-hero span {
            display: inline-flex;
            border-radius: 999px;
            padding: 7px 12px;
            color: #5b0303;
            background: #fffaf0;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .admin-hero h2 {
            max-width: 700px;
            margin: 18px 0 10px;
            font-size: clamp(34px, 4vw, 58px);
            line-height: 1.02;
        }
        .admin-hero p {
            max-width: 620px;
            margin: 0;
            color: rgba(255, 250, 240, .78);
            line-height: 1.8;
        }
        .admin-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 24px; }
        .admin-hero-logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            border: 1px solid rgba(255, 250, 240, .36);
            border-radius: 10px;
            padding: 8px 13px;
            color: #fffaf0;
            background: rgba(255, 250, 240, .12);
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
        }
        .admin-hero-logout:hover {
            transform: translateY(-2px);
            background: rgba(255, 250, 240, .2);
        }
        .admin-hero aside {
            display: grid;
            align-content: center;
            border: 1px solid rgba(255, 250, 240, .18);
            border-radius: 18px;
            padding: 22px;
            background: rgba(255, 250, 240, .12);
            backdrop-filter: blur(12px);
        }
        .admin-hero aside strong { font-size: 56px; line-height: 1; }
        .admin-hero aside span {
            display: block;
            margin: 10px 0 18px;
            padding: 0;
            color: rgba(255, 250, 240, .78);
            background: transparent;
            letter-spacing: 0;
            text-transform: none;
            font-size: 13px;
        }
        .admin-hero aside a {
            width: max-content;
            border-radius: 999px;
            padding: 9px 13px;
            color: #5b0303;
            background: #fffaf0;
            font-size: 12px;
            font-weight: 900;
        }
        .admin-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-top: 20px;
        }
        .admin-stat-card {
            position: relative;
            overflow: hidden;
            border: 1px solid #e7d8c2;
            border-radius: 18px;
            padding: 18px;
            background: #fffdf8;
            box-shadow: 0 16px 36px rgba(91, 3, 3, .08);
        }
        .admin-stat-card::after {
            content: "";
            position: absolute;
            inset: auto -28px -44px auto;
            width: 92px;
            height: 92px;
            border-radius: 50%;
            background: color-mix(in srgb, var(--stat-accent, #8a4540) 16%, transparent);
        }
        .admin-stat-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            margin-bottom: 14px;
            border-radius: 12px;
            color: #fffaf0;
            background: var(--stat-accent, #5b0303);
            font-weight: 900;
        }
        .admin-stat-card span {
            color: #8a4540;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .admin-stat-card strong {
            display: block;
            margin-top: 10px;
            color: #3a1714;
            font-size: 34px;
            line-height: 1;
        }
        .admin-stat-card small {
            display: block;
            margin-top: 10px;
            color: #7e7065;
            line-height: 1.45;
        }
        .admin-dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
            gap: 18px;
            margin-top: 20px;
        }
        .admin-quick-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-top: 20px;
        }
        .admin-quick-card {
            min-height: 118px;
            display: grid;
            align-content: space-between;
            border: 1px solid #e7d8c2;
            border-radius: 16px;
            padding: 18px;
            background: #fffdf8;
            box-shadow: 0 14px 32px rgba(91, 3, 3, .07);
            transition: .2s ease;
        }
        .admin-quick-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 42px rgba(91, 3, 3, .12);
        }
        .admin-quick-card span {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            color: #fffaf0;
            background: #5b0303;
            font-weight: 900;
        }
        .admin-quick-card strong {
            display: block;
            margin-top: 16px;
            color: #3a1714;
            line-height: 1.25;
        }
        .admin-quick-card small {
            display: block;
            margin-top: 4px;
            color: #7e7065;
            line-height: 1.45;
        }
        .admin-panel {
            border: 1px solid #e7d8c2;
            border-radius: 20px;
            padding: 22px;
            background: #fffdf8;
            box-shadow: 0 16px 36px rgba(91, 3, 3, .08);
        }
        .admin-panel-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
        }
        .admin-panel-head span {
            color: #8a4540;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .admin-panel-head h3 {
            margin: 5px 0 0;
            color: #3a1714;
            font-size: 22px;
        }
        .admin-panel-head a {
            border-radius: 999px;
            padding: 7px 11px;
            color: #5b0303;
            background: #f0e4d2;
            font-size: 12px;
            font-weight: 900;
        }
        .admin-bars { display: grid; gap: 16px; }
        .admin-bar-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            color: #3a1714;
            font-size: 13px;
            font-weight: 900;
        }
        .admin-bar-track {
            height: 12px;
            overflow: hidden;
            border-radius: 999px;
            background: #f0e4d2;
        }
        .admin-bar-track i {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #5b0303, #b87556);
        }
        .admin-activity-list { display: grid; gap: 12px; }
        .admin-activity {
            display: grid;
            grid-template-columns: 44px minmax(0, 1fr) auto;
            gap: 12px;
            align-items: center;
            border: 1px solid #eadcc8;
            border-radius: 14px;
            padding: 12px;
            background: #fffaf0;
        }
        .admin-activity b {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            color: #fffaf0;
            background: #5b0303;
        }
        .admin-activity strong,
        .admin-activity span { display: block; }
        .admin-activity strong { color: #3a1714; line-height: 1.25; }
        .admin-activity span {
            overflow: hidden;
            color: #7e7065;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 12px;
        }
        .admin-activity em {
            border-radius: 999px;
            padding: 6px 9px;
            font-size: 11px;
            font-style: normal;
            font-weight: 900;
            text-transform: capitalize;
        }
        .admin-activity em.ok { color: #198754; background: rgba(25, 135, 84, .12); }
        .admin-activity em.warn { color: #b7791f; background: rgba(183, 121, 31, .14); }
        .admin-profile {
            display: grid;
            grid-template-columns: 330px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }
        .profile-summary {
            overflow: hidden;
            position: relative;
            color: #fffaf0;
            background: linear-gradient(145deg, #5b0303, #8a4540);
        }
        .profile-summary::after {
            content: "";
            position: absolute;
            inset: auto -40px -70px auto;
            width: 170px;
            height: 170px;
            border-radius: 50%;
            background: rgba(255, 250, 240, .12);
        }
        .profile-avatar {
            width: 74px;
            height: 74px;
            display: grid;
            place-items: center;
            border-radius: 20px;
            color: #5b0303;
            background: #fffaf0;
            font-size: 22px;
            font-weight: 900;
        }
        .profile-summary h2 { margin: 20px 0 6px; }
        .profile-summary p { margin: 0 0 22px; color: #f0d6c9; }
        .profile-meta {
            display: grid;
            gap: 8px;
            color: #fffaf0;
            font-size: 13px;
            font-weight: 700;
        }
        .profile-form .btn { margin-top: 18px; }
        .review-admin-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }
        .review-admin-card {
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 20px;
            background: #fffdf8;
            box-shadow: 0 16px 34px rgba(91, 3, 3, .08);
        }
        .review-admin-head,
        .review-admin-foot {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }
        .review-admin-head span {
            color: #8a4540;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .review-admin-head h3 {
            margin: 5px 0 0;
            color: #3a1714;
            font-size: 20px;
            line-height: 1.25;
        }
        .review-admin-head strong { color: #b8751b; white-space: nowrap; }
        .review-admin-card p {
            min-height: 70px;
            margin: 18px 0;
            color: #62544b;
            line-height: 1.7;
        }
        .review-admin-foot {
            border-top: 1px solid var(--line);
            padding-top: 14px;
        }
        .review-admin-foot b { display: block; color: #3a1714; }
        .review-admin-foot small { color: var(--muted); }
        @media (max-width: 860px) {
            .user-app .sidebar {
                position: static;
                align-items: flex-start;
                flex-direction: column;
            }
            .user-app .nav { flex-wrap: wrap; margin-left: 0; }
            .dashboard-shell,
            .detail-layout,
            .detail-top {
                grid-template-columns: 1fr;
            }
            .book-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .admin-hero,
            .admin-dashboard-grid,
            .admin-profile,
            .admin-quick-grid,
            .review-admin-grid {
                grid-template-columns: 1fr;
            }
            .admin-stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .summary-grid { grid-template-columns: 1fr; }
            .section-heading { align-items: flex-start; flex-direction: column; }
            .history-list article { grid-template-columns: 1fr; }
            .detail-main { padding: 28px 22px; }
            .detail-cover-frame { width: max-content; max-width: 100%; }
            .detail-facts { grid-template-columns: 1fr; }
            .detail-actions { justify-content: stretch; }
            .detail-borrow { width: 100%; }
            .borrow-card { padding: 32px 22px; }
        }
        @media (max-width: 560px) {
            .book-grid { grid-template-columns: 1fr; }
            .best-item { grid-template-columns: 48px 1fr; }
            .best-item span:last-child { display: none; }
            .review-panel { padding: 24px 18px; }
            .review-heading { align-items: flex-start; flex-direction: column; }
            .review-form { grid-template-columns: 1fr; }
            .admin-stat-grid { grid-template-columns: 1fr; }
            .admin-activity { grid-template-columns: 44px minmax(0, 1fr); }
            .admin-activity em { grid-column: 2; width: max-content; }
        }
    </style>
</head>
<body class="{{ auth()->user()?->role === 'user' ? 'user-theme' : '' }} {{ auth()->user()?->role === 'admin' ? 'admin-theme' : '' }}">
<div class="loader" id="loader"><div class="spinner"></div></div>
<div class="app {{ auth()->user()?->role === 'user' ? 'user-app' : '' }} {{ auth()->user()?->role === 'admin' ? 'admin-app' : '' }}">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard.beranda') }}"><span class="brand-mark">PK</span><span>PustakaKita</span></a>
        <div class="nav-title">Menu</div>
        <nav class="nav">
            @if(auth()->user()?->role === 'admin')
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="{{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a>
                <a class="{{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">Laporan</a>
                <a class="{{ request()->routeIs('borrowings.*') ? 'active' : '' }}" href="{{ route('borrowings.index') }}">Peminjaman</a>
                <a class="{{ request()->routeIs('returns.*') ? 'active' : '' }}" href="{{ route('returns.index') }}">Pengembalian</a>
                <a class="{{ request()->routeIs('users.*') && request('role') === 'user' ? 'active' : '' }}" href="{{ route('users.index', ['role' => 'user']) }}">Data Pengguna</a>
                <a class="{{ request()->routeIs('users.*') && request('role') === 'petugas' ? 'active' : '' }}" href="{{ route('users.index', ['role' => 'petugas']) }}">Data Petugas</a>
                <a class="{{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">Profile</a>
                <a class="{{ request()->routeIs('reviews.*') ? 'active' : '' }}" href="{{ route('reviews.index') }}">Ulasan</a>
                <a class="{{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">Koleksi Buku</a>
            @elseif(auth()->user()?->role === 'petugas')
                <a class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}" href="{{ route('petugas.dashboard') }}">Dashboard</a>
            @else
                <a class="{{ request()->routeIs('user.home') ? 'active' : '' }}" href="{{ route('user.home') }}">Dashboard</a>
                <a class="{{ request()->routeIs('user.catalog') || request()->routeIs('user.books.*') ? 'active' : '' }}" href="{{ route('user.catalog') }}">Katalog</a>
                <a class="{{ request()->routeIs('user.profile') ? 'active' : '' }}" href="{{ route('user.profile') }}">Profil</a>
            @endif
            @if(auth()->user()?->role === 'petugas')
                <a class="{{ request()->routeIs('petugas.books.*') ? 'active' : '' }}" href="{{ route('petugas.books.index') }}">Kelola Buku</a>
                <a class="{{ request()->routeIs('petugas.borrowings.*') ? 'active' : '' }}" href="{{ route('petugas.borrowings.index') }}">Peminjaman</a>
                <a class="{{ request()->routeIs('petugas.returns.*') ? 'active' : '' }}" href="{{ route('petugas.returns.index') }}">Pengembalian</a>
                <a class="{{ request()->routeIs('petugas.reports.*') ? 'active' : '' }}" href="{{ route('petugas.reports.index') }}">Generate Laporan</a>
            @endif
        </nav>
        <form class="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-button" type="submit">Logout</button>
        </form>
    </aside>
    <main class="main">
        <header class="topbar">
            <div>
                <h1 class="page-title">@yield('title', 'PustakaKita')</h1>
                <div class="muted">@yield('subtitle', 'Sistem perpustakaan modern')</div>
            </div>
            <div class="topbar-actions">
                <button class="theme-toggle" type="button" id="themeToggle">Mode</button>
                <div class="user-chip"><span class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'PK', 0, 2)) }}</span>{{ auth()->user()->name ?? 'PustakaKita' }}</div>
                @if(auth()->user()?->role === 'admin')
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="admin-top-logout" type="submit">Logout</button>
                    </form>
                @endif
            </div>
        </header>
        <section class="content">@yield('content')</section>
    </main>
</div>
@if(session('success')) <div class="toast">{{ session('success') }}</div> @endif
@if($errors->any()) <div class="toast">{{ $errors->first() }}</div> @endif
<script>
    window.addEventListener('load', function () {
        document.getElementById('loader').classList.add('hidden');
    });
    const toggle = document.getElementById('themeToggle');
    const savedTheme = localStorage.getItem('pustakakita-theme');
    if (savedTheme) document.documentElement.dataset.theme = savedTheme;
    toggle.addEventListener('click', function () {
        const next = document.documentElement.dataset.theme === 'dark' ? '' : 'dark';
        document.documentElement.dataset.theme = next;
        localStorage.setItem('pustakakita-theme', next);
    });
</script>
@stack('scripts')
</body>
</html>
