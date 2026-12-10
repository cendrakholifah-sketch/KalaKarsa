<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <meta name="theme-color" content="#18181b" />
  <link rel="manifest" href="{{ asset('manifest.webmanifest') }}" />
  <link rel="icon" type="image/svg+xml" href="{{ asset('kalakarsa-icon.svg') }}" />
  <link rel="apple-touch-icon" href="{{ asset('kalakarsa-icon.svg') }}" />
  <title>KalaKarsa — Manajemen Waktu &amp; Kepengurusan</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    :root {
      --bg: #f7f6f2;
      --surface: #ffffff;
      --surface-2: #faf9f6;
      --border: #e4e2da;
      --border-strong: #d4d1c7;
      --ink: #18181b;
      --muted: #6b6f76;
      --accent: #1d4ed8;
      --accent-soft: #eff6ff;
      --emerald: #059669;
      --emerald-soft: #ecfdf5;
      --amber: #b45309;
      --amber-soft: #fffbeb;
      --danger: #dc2626;
      --danger-soft: #fef2f2;
      --radius: 10px;
      --shadow-sm: 0 1px 2px rgba(24, 24, 27, 0.04);
      --shadow-md: 0 8px 24px rgba(24, 24, 27, 0.08);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      background: var(--bg);
      color: var(--ink);
      min-height: 100vh;
      display: flex;
      font-size: 14px;
      line-height: 1.5;
    }
    .mono { font-family: 'JetBrains Mono', monospace; }

    /* Sidebar */
    .sidebar {
      width: 264px;
      background: var(--surface);
      border-right: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      padding: 18px 14px;
      height: 100vh;
      position: sticky;
      top: 0;
      flex-shrink: 0;
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 4px 8px 16px;
      border-bottom: 1px solid var(--border);
      margin-bottom: 14px;
    }
    .brand-mark {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      background: var(--ink);
      color: #fff;
      display: grid;
      place-items: center;
    }
    .brand-info strong { display: block; font-size: 15px; letter-spacing: -0.02em; }
    .brand-info span { display: block; font-size: 11px; color: var(--muted); }

    .nav-label {
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.07em;
      color: var(--muted);
      padding: 10px 10px 5px;
    }
    .nav-btn {
      width: 100%;
      display: flex;
      align-items: center;
      gap: 9px;
      padding: 8px 10px;
      border: none;
      background: transparent;
      border-radius: 8px;
      color: var(--ink);
      font-size: 13.5px;
      font-weight: 500;
      cursor: pointer;
      transition: background 0.12s ease;
      text-align: left;
      margin-bottom: 2px;
      font-family: inherit;
    }
    .nav-btn svg { width: 16px; height: 16px; color: var(--muted); flex-shrink: 0; }
    .nav-btn:hover { background: var(--surface-2); }
    .nav-btn.active { background: var(--ink); color: #fff; font-weight: 600; }
    .nav-btn.active svg { color: #fff; }
    .nav-badge {
      margin-left: auto;
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      font-weight: 600;
      padding: 1px 6px;
      border-radius: 999px;
      background: var(--danger-soft);
      color: var(--danger);
    }
    .nav-btn.active .nav-badge { background: rgba(255,255,255,0.2); color: #fff; }

    .kbd {
      margin-left: auto;
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      color: var(--muted);
      border: 1px solid var(--border);
      border-radius: 4px;
      padding: 0 5px;
    }

    .user-card {
      margin-top: auto;
      border: 1px solid var(--border);
      background: var(--surface-2);
      border-radius: var(--radius);
      padding: 12px;
    }
    .user-card-top { display: flex; align-items: center; gap: 10px; }
    .avatar {
      width: 34px;
      height: 34px;
      border-radius: 8px;
      background: var(--accent-soft);
      color: var(--accent);
      font-weight: 700;
      font-size: 13px;
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }
    .user-meta strong { display: block; font-size: 13px; line-height: 1.2; }
    .user-meta span { font-size: 11px; color: var(--muted); }
    .role-tag {
      display: inline-block;
      margin-top: 8px;
      font-size: 10.5px;
      font-weight: 600;
      padding: 2px 8px;
      border-radius: 999px;
      background: var(--surface);
      border: 1px solid var(--border);
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }
    .logout-form { margin-top: 10px; }
    .logout-btn {
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 6px 10px;
      border: 1px solid var(--border);
      background: var(--surface);
      border-radius: 7px;
      font-size: 12px;
      font-weight: 600;
      color: var(--muted);
      cursor: pointer;
      font-family: inherit;
    }
    .logout-btn:hover { color: var(--danger); border-color: #fecaca; }

    /* Main Layout */
    .main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
    .topbar {
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      padding: 12px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      position: sticky;
      top: 0;
      z-index: 30;
    }
    .topbar-left { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
    .topbar-title { font-size: 17px; font-weight: 700; letter-spacing: -0.02em; }
    .search-box {
      display: flex;
      align-items: center;
      gap: 8px;
      background: var(--surface-2);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 6px 11px;
      width: 240px;
    }
    .search-box svg { width: 15px; height: 15px; color: var(--muted); }
    .search-box input {
      border: none;
      background: transparent;
      outline: none;
      font-size: 13px;
      width: 100%;
      font-family: inherit;
      color: var(--ink);
    }

    .topbar-right { display: flex; align-items: center; gap: 8px; position: relative; }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 7px 12px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 600;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--ink);
      cursor: pointer;
      font-family: inherit;
      text-decoration: none;
      transition: 0.12s ease;
    }
    .btn svg { width: 15px; height: 15px; }
    .btn:hover { background: var(--surface-2); border-color: var(--border-strong); }
    .btn-primary { background: var(--ink); border-color: var(--ink); color: #fff; }
    .btn-primary:hover { background: #27272a; }
    .btn-accent { background: var(--accent); border-color: var(--accent); color: #fff; }
    .btn-accent:hover { background: #1e40af; }
    .btn-sm { padding: 5px 10px; font-size: 12px; }
    .btn-danger { background: var(--danger-soft); color: var(--danger); border-color: #fecaca; }

    .focus-pill {
      display: none;
      align-items: center;
      gap: 6px;
      padding: 5px 10px;
      border-radius: 999px;
      background: var(--emerald-soft);
      border: 1px solid #a7f3d0;
      color: var(--emerald);
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
    }
    .focus-pill.active { display: inline-flex; }

    .notif-popover {
      position: absolute;
      top: 44px;
      right: 0;
      width: 360px;
      max-height: 440px;
      overflow-y: auto;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      box-shadow: var(--shadow-md);
      padding: 14px;
      z-index: 60;
      display: none;
    }
    .notif-popover.open { display: block; }

    /* Content */
    .content { padding: 20px 24px 40px; flex: 1; }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      margin-bottom: 18px;
    }
    .stat-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 14px 16px;
      box-shadow: var(--shadow-sm);
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
    }
    .stat-card .label { font-size: 12px; color: var(--muted); font-weight: 500; }
    .stat-card .value { font-size: 24px; font-weight: 700; margin-top: 2px; letter-spacing: -0.02em; }
    .stat-card .sub { font-size: 11px; color: var(--muted); margin-top: 2px; }
    .stat-icon {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      background: var(--surface-2);
      border: 1px solid var(--border);
      display: grid;
      place-items: center;
      color: var(--muted);
    }
    .stat-icon svg { width: 16px; height: 16px; }

    /* View Bar */
    .view-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 14px;
    }
    .segmented {
      display: inline-flex;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 9px;
      padding: 3px;
      gap: 2px;
    }
    .segmented button {
      border: none;
      background: transparent;
      padding: 5px 12px;
      border-radius: 6px;
      font-size: 12.5px;
      font-weight: 600;
      color: var(--muted);
      cursor: pointer;
      font-family: inherit;
    }
    .segmented button.active { background: var(--ink); color: #fff; }

    .date-nav { display: flex; align-items: center; gap: 6px; }
    .date-nav h2 { font-size: 15px; font-weight: 700; min-width: 190px; text-align: center; }

    .panel {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      box-shadow: var(--shadow-sm);
      overflow: hidden;
    }

    /* Schedule Views */
    .hour-row {
      display: grid;
      grid-template-columns: 78px 1fr;
      border-bottom: 1px solid var(--border);
      min-height: 52px;
    }
    .hour-row:last-child { border-bottom: none; }
    .hour-label {
      padding: 10px 12px;
      font-size: 12px;
      color: var(--muted);
      border-right: 1px solid var(--border);
      background: var(--surface-2);
    }
    .hour-slot {
      padding: 6px 12px;
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      align-items: center;
      cursor: pointer;
    }
    .hour-slot:hover { background: #fbfaf8; }

    .event-chip {
      padding: 5px 10px;
      border-radius: 7px;
      font-size: 12px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      cursor: pointer;
      border: 1px solid transparent;
    }
    .event-chip.completed { opacity: 0.55; text-decoration: line-through; }
    .cat-rapat { background: var(--accent-soft); color: var(--accent); border-color: #bfdbfe; }
    .cat-proker { background: #f5f3ff; color: #6d28d9; border-color: #ddd6fe; }
    .cat-pribadi { background: var(--emerald-soft); color: var(--emerald); border-color: #a7f3d0; }
    .cat-deadline { background: var(--danger-soft); color: var(--danger); border-color: #fecaca; }
    .cat-akademik { background: #f0fdfa; color: #0f766e; border-color: #99f6e4; }
    .cat-ujian { background: #fdf2f8; color: #be185d; border-color: #fbcfe8; }
    .cat-kepanitiaan { background: #f0f9ff; color: #0369a1; border-color: #bae6fd; }
    .cat-keuangan { background: var(--amber-soft); color: var(--amber); border-color: #fde68a; }
    .cat-ibadah { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }

    .check-dot {
      width: 15px;
      height: 15px;
      border-radius: 4px;
      border: 1.5px solid currentColor;
      display: inline-grid;
      place-items: center;
      flex-shrink: 0;
    }

    .week-grid { display: grid; grid-template-columns: repeat(7, 1fr); }
    .week-col { border-right: 1px solid var(--border); min-height: 360px; display: flex; flex-direction: column; }
    .week-col:last-child { border-right: none; }
    .week-col-header {
      padding: 10px 8px;
      text-align: center;
      border-bottom: 1px solid var(--border);
      background: var(--surface-2);
      font-size: 12px;
      font-weight: 700;
    }
    .week-col-header.today { background: var(--accent-soft); color: var(--accent); }
    .week-col-body { padding: 8px; display: flex; flex-direction: column; gap: 6px; flex: 1; cursor: pointer; }

    .month-weekdays {
      display: grid;
      grid-template-columns: repeat(7, minmax(0, 1fr));
      background: var(--surface-2);
      border-bottom: 1px solid var(--border);
    }
    .month-weekdays div { padding: 9px; text-align: center; font-size: 11.5px; font-weight: 700; color: var(--muted); }
    .month-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); }
    .month-cell {
      min-width: 0;
      overflow: hidden;
      min-height: 104px;
      border-right: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
      padding: 6px;
      cursor: pointer;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }
    .month-cell:nth-child(7n) { border-right: none; }
    .month-cell:hover { background: #fbfaf8; }
    .month-cell.other-month { background: #faf9f6; color: #a1a1aa; }
    .month-day-num {
      font-size: 11.5px;
      font-weight: 700;
      width: 22px;
      height: 22px;
      display: grid;
      place-items: center;
      border-radius: 6px;
    }
    .month-day-num.today { background: var(--ink); color: #fff; }
    .month-pill {
      font-size: 11px;
      padding: 2px 6px;
      border-radius: 5px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      font-weight: 600;
    }

    .year-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; padding: 16px; }
    .year-month-card {
      border: 1px solid var(--border);
      border-radius: 9px;
      padding: 12px;
      cursor: pointer;
      background: var(--surface-2);
      transition: 0.12s;
    }
    .year-month-card:hover { border-color: var(--ink); background: var(--surface); }
    .year-month-card h4 { font-size: 13.5px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center; }
    .year-count { font-size: 11px; padding: 1px 7px; border-radius: 999px; background: var(--surface); border: 1px solid var(--border); }
    .year-mini-list { font-size: 11.5px; color: var(--muted); display: flex; flex-direction: column; gap: 4px; }

    /* Gantt */
    .timeline-head {
      padding: 16px;
      border-bottom: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
    }
    .gantt-wrap { overflow-x: auto; }
    .gantt-table { width: 100%; min-width: 980px; border-collapse: collapse; }
    .gantt-table th, .gantt-table td {
      border-bottom: 1px solid var(--border);
      border-right: 1px solid var(--border);
      padding: 9px 7px;
      font-size: 12px;
    }
    .gantt-table th { background: var(--surface-2); font-weight: 700; text-align: center; color: var(--muted); }
    .gantt-table th:first-child, .gantt-table td:first-child {
      text-align: left;
      width: 270px;
      padding: 10px 14px;
      position: sticky;
      left: 0;
      background: var(--surface);
      z-index: 2;
    }
    .gantt-table th:first-child { background: var(--surface-2); z-index: 3; }
    .gantt-bar {
      height: 26px;
      border-radius: 6px;
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      padding: 0 9px;
      font-size: 11px;
      font-weight: 600;
      color: #fff;
      cursor: pointer;
    }
    .gantt-bar-fill {
      position: absolute;
      inset: 0 auto 0 0;
      background: rgba(255, 255, 255, 0.22);
      pointer-events: none;
    }
    .status-pill {
      display: inline-block;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 999px;
      margin-top: 4px;
    }
    .st-berjalan { background: var(--accent-soft); color: var(--accent); }
    .st-selesai { background: var(--emerald-soft); color: var(--emerald); }
    .st-direncanakan { background: var(--amber-soft); color: var(--amber); }
    .st-tertunda { background: var(--danger-soft); color: var(--danger); }

    /* Notifications & Focus */
    .split-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 16px; }
    .card-pad { padding: 18px; }
    .notif-item {
      padding: 11px 12px;
      border-radius: 9px;
      border: 1px solid var(--border);
      background: var(--surface-2);
      margin-bottom: 8px;
      font-size: 13px;
    }
    .notif-item.urgent { border-left: 3px solid var(--danger); background: var(--danger-soft); }
    .notif-item.soon { border-left: 3px solid var(--amber); background: var(--amber-soft); }
    .notif-item.upcoming { border-left: 3px solid var(--accent); }

    .focus-clock {
      font-size: 56px;
      font-weight: 700;
      letter-spacing: -0.04em;
      text-align: center;
      margin: 18px 0;
    }

    /* Form & Modal */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(24, 24, 27, 0.45);
      display: none;
      place-items: center;
      z-index: 100;
      padding: 16px;
    }
    .modal-backdrop.open { display: grid; }
    .modal {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      width: 100%;
      max-width: 500px;
      padding: 22px;
      box-shadow: var(--shadow-md);
      max-height: 92vh;
      overflow-y: auto;
    }
    .modal h3 { font-size: 17px; margin-bottom: 14px; letter-spacing: -0.01em; }
    .form-group { margin-bottom: 12px; }
    .form-group label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 4px; color: var(--muted); }
    .form-group input, .form-group select, .form-group textarea {
      width: 100%;
      padding: 8px 10px;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-size: 13.5px;
      font-family: inherit;
      background: var(--surface);
      color: var(--ink);
    }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .modal-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px; }

    .conflict-box {
      display: none;
      background: var(--amber-soft);
      border: 1px solid #fcd34d;
      color: var(--amber);
      border-radius: 8px;
      padding: 10px 12px;
      font-size: 12.5px;
      margin-bottom: 12px;
    }
    .conflict-box.show { display: block; }

    .toast-container {
      position: fixed;
      bottom: 20px;
      right: 20px;
      display: flex;
      flex-direction: column;
      gap: 8px;
      z-index: 200;
    }
    .toast {
      background: var(--ink);
      color: #fff;
      padding: 11px 15px;
      border-radius: 9px;
      font-size: 13px;
      box-shadow: var(--shadow-md);
      max-width: 340px;
    }

    .mobile-nav {
      display: none;
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background: var(--surface);
      border-top: 1px solid var(--border);
      z-index: 80;
      padding: 6px 4px;
      justify-content: space-around;
    }
    .mobile-nav button {
      border: none;
      background: transparent;
      color: var(--muted);
      font-size: 10.5px;
      font-weight: 600;
      font-family: inherit;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 3px;
      padding: 4px 8px;
      border-radius: 8px;
      cursor: pointer;
    }
    .mobile-nav button svg { width: 18px; height: 18px; }
    .mobile-nav button.active { color: var(--ink); background: var(--surface-2); }

    @media (max-width: 960px) {
      .sidebar { display: none; }
      .mobile-nav { display: flex; }
      .content { padding: 14px 14px 82px; }
      .topbar { padding: 10px 14px; }
      .search-box { width: 150px; }
      .stats-grid, .year-grid { grid-template-columns: repeat(2, 1fr); }
      .split-grid { grid-template-columns: 1fr; }
      .week-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="brand">
      <div class="brand-mark" style="background:#18181b;color:#f59e0b;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-label="Logo KalaKarsa">
          <circle cx="12" cy="12" r="8.5" stroke="#ffffff" stroke-opacity="0.35"/>
          <path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3" stroke="#f59e0b"/>
          <path d="M5.3 5.3l2.1 2.1M16.6 16.6l2.1 2.1M18.7 5.3l-2.1 2.1M7.4 16.6l-2.1 2.1" stroke="#ffffff" stroke-opacity="0.65"/>
          <polygon points="12,7.2 13.8,12 12,16.8 10.2,12" fill="#f59e0b" stroke="none"/>
          <circle cx="12" cy="12" r="1.4" fill="#18181b" stroke="none"/>
        </svg>
      </div>
      <div class="brand-info">
        <strong>KalaKarsa</strong>
        <span>Waktu &amp; Karya Organisasi</span>
      </div>
    </div>

    <div class="nav-label">Menu Utama</div>
    <button class="nav-btn active" data-page="schedule" onclick="switchPage('schedule', this)">
      <i data-lucide="calendar-days"></i> Atur Jadwal
    </button>
    <button class="nav-btn" data-page="timeline" onclick="switchPage('timeline', this)">
      <i data-lucide="gantt-chart"></i> Timeline Kepengurusan
    </button>
    <button class="nav-btn" data-page="academic" onclick="switchPage('academic', this)">
      <i data-lucide="graduation-cap"></i> Kalender Akademik
    </button>
    <button class="nav-btn" data-page="notifications" onclick="switchPage('notifications', this)">
      <i data-lucide="bell-ring"></i> Notifikasi &amp; Digest
      <span class="nav-badge" id="sidebarNotifBadge">0</span>
    </button>
    <button class="nav-btn" data-page="focus" onclick="switchPage('focus', this)">
      <i data-lucide="timer"></i> Mode Fokus
    </button>

    <div class="nav-label" style="margin-top: 8px;">Skala Kalender</div>
    <button class="nav-btn" onclick="jumpToScale('day')"><i data-lucide="clock"></i> Per Jam <span class="kbd">1</span></button>
    <button class="nav-btn" onclick="jumpToScale('week')"><i data-lucide="columns-3"></i> Mingguan <span class="kbd">2</span></button>
    <button class="nav-btn" onclick="jumpToScale('month')"><i data-lucide="grid-3x3"></i> Bulanan <span class="kbd">3</span></button>
    <button class="nav-btn" onclick="jumpToScale('year')"><i data-lucide="compass"></i> Tahunan <span class="kbd">4</span></button>

    <div class="user-card">
      <div class="user-card-top">
        <div class="avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
        <div class="user-meta">
          <strong>{{ $user->name }}</strong>
          <span>{{ $user->division }}</span>
        </div>
      </div>
      <span class="role-tag">Role: {{ strtoupper($user->role) }}</span>
      <form class="logout-form" method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">
          <i data-lucide="log-out" style="width:13px;height:13px;"></i> Keluar
        </button>
      </form>
    </div>
  </aside>

  <!-- Main -->
  <div class="main">
    <header class="topbar">
      <div class="topbar-left">
        <div class="topbar-title" id="pageTitle">Atur Jadwal</div>
        <div class="search-box">
          <i data-lucide="search"></i>
          <input type="text" id="searchInput" placeholder="Cari jadwal atau proker..." oninput="renderAll()" />
        </div>
      </div>

      <div class="topbar-right">
        <button class="btn btn-sm" id="btnInstallApp" style="display:none;" onclick="installPwaApp()" title="Install KalaKarsa ke perangkat">
          <i data-lucide="download"></i> Install App
        </button>
        <button class="focus-pill mono" id="topbarFocusPill" onclick="switchPage('focus')">
          <i data-lucide="play-circle" style="width:14px;height:14px;"></i>
          <span id="topbarFocusTime">25:00</span>
        </button>
        <button class="btn btn-primary" onclick="openScheduleModal()">
          <i data-lucide="plus"></i> Jadwal Baru <span class="kbd" style="color:#d4d4d8;border-color:#52525b;">N</span>
        </button>
        <button class="btn" onclick="toggleNotifPopover()" title="Notifikasi Mendatang">
          <i data-lucide="bell"></i>
          <span class="mono" id="topbarNotifCount" style="font-size:12px;">0</span>
        </button>

        <div class="notif-popover" id="notifPopover">
          <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:10px;border-bottom:1px solid var(--border);margin-bottom:10px;">
            <strong style="font-size:13px;">Jadwal 7 Hari ke Depan</strong>
            <button class="btn btn-sm" onclick="enableBrowserNotif()">Izin Browser</button>
          </div>
          <div id="notifPopoverList"></div>
        </div>
      </div>
    </header>

    <div class="content">
      <!-- Stats -->
      <div class="stats-grid">
        <div class="stat-card">
          <div>
            <div class="label">Jadwal Hari Ini</div>
            <div class="value mono" id="statToday">0</div>
            <div class="sub">Agenda aktif</div>
          </div>
          <div class="stat-icon"><i data-lucide="calendar-check"></i></div>
        </div>
        <div class="stat-card">
          <div>
            <div class="label">Mendatang (7 Hari)</div>
            <div class="value mono" id="statUpcoming">0</div>
            <div class="sub">Siap diingatkan</div>
          </div>
          <div class="stat-icon"><i data-lucide="bell"></i></div>
        </div>
        <div class="stat-card">
          <div>
            <div class="label">Proker Berjalan</div>
            <div class="value mono" id="statProkerActive">0</div>
            <div class="sub">Progress rata-rata <span id="statProkerAvg">0%</span></div>
          </div>
          <div class="stat-icon"><i data-lucide="layers"></i></div>
        </div>
        <div class="stat-card">
          <div>
            <div class="label">Waktu Fokus Hari Ini</div>
            <div class="value mono" id="statFocusMins">0m</div>
            <div class="sub">Sesi Pomodoro tercatat</div>
          </div>
          <div class="stat-icon"><i data-lucide="flame"></i></div>
        </div>
      </div>

      <!-- PAGE: SCHEDULE -->
      <section id="page-schedule">
        <div class="view-bar">
          <div class="segmented" id="scaleSegmented">
            <button data-scale="day" class="active" onclick="setScale('day')">Jam</button>
            <button data-scale="week" onclick="setScale('week')">Minggu</button>
            <button data-scale="month" onclick="setScale('month')">Bulan</button>
            <button data-scale="year" onclick="setScale('year')">Tahun</button>
          </div>

          <div class="date-nav">
            <button class="btn btn-sm" onclick="navigateDate(-1)"><i data-lucide="chevron-left"></i></button>
            <h2 id="currentDateLabel" class="mono"></h2>
            <button class="btn btn-sm" onclick="navigateDate(1)"><i data-lucide="chevron-right"></i></button>
            <button class="btn btn-sm" onclick="goToday()">Hari Ini</button>
          </div>

          <select id="categoryFilter" class="btn btn-sm" onchange="renderSchedule()">
            <option value="all">Semua Kategori</option>
            <option value="rapat">Rapat &amp; Koordinasi</option>
            <option value="proker">Program Kerja</option>
            <option value="akademik">Kalender Akademik (Kampus)</option>
            <option value="ujian">Ujian / Kuis</option>
            <option value="deadline">Deadline</option>
            <option value="kepanitiaan">Kepanitiaan / Event</option>
            <option value="keuangan">Keuangan / Danus</option>
            <option value="ibadah">Ibadah</option>
            <option value="pribadi">Pribadi &amp; Kesehatan</option>
          </select>
        </div>

        <div class="panel" id="scheduleContainer"></div>
      </section>

      <!-- PAGE: TIMELINE KEPENGURUSAN -->
      <section id="page-timeline" style="display:none;">
        <div class="panel">
          <div class="timeline-head">
            <div>
              <h2 style="font-size:16px;">Timeline Kepengurusan</h2>
              <p style="font-size:12px;color:var(--muted);">Kelola program kerja lintas divisi, sinkronkan milestone ke kalender, dan ekspor laporan.</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
              <select id="divisionFilter" class="btn btn-sm" onchange="renderTimeline()">
                <option value="all">Semua Divisi</option>
                <option value="BPH Inti">BPH Inti</option>
                <option value="Acara & Program">Acara &amp; Program</option>
                <option value="Humas & Media">Humas &amp; Media</option>
                <option value="PSDM">PSDM</option>
                <option value="Dana & Usaha">Dana &amp; Usaha</option>
              </select>
              <a class="btn btn-sm" href="{{ route('prokers.export.csv') }}"><i data-lucide="file-spreadsheet"></i> Export CSV</a>
              <a class="btn btn-sm" href="{{ route('prokers.export.print') }}" target="_blank"><i data-lucide="printer"></i> Cetak / PDF</a>
              @if ($user->isKetua() || $user->isKadiv())
                <button class="btn btn-primary btn-sm" onclick="openProkerModal()"><i data-lucide="plus"></i> Tambah Proker</button>
              @endif
            </div>
          </div>
          <div class="gantt-wrap">
            <table class="gantt-table" id="ganttTable"></table>
          </div>
        </div>
      </section>

      <!-- PAGE: KALENDER AKADEMIK -->
      <section id="page-academic" style="display:none;">
        <div class="panel card-pad">
          <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:16px;padding-bottom:14px;border-bottom:1px solid var(--border);">
            <div>
              <h2 style="font-size:16px;">Kalender Akademik &amp; Agenda Kampus</h2>
              <p style="font-size:12px;color:var(--muted);">Catat jadwal KRS, UTS, UAS, seminar jurusan, atau libur akademik agar tidak bentrok dengan agenda himpunan.</p>
            </div>
            <button class="btn btn-primary btn-sm" onclick="openScheduleModal(null, null, '08:00', 'akademik')">
              <i data-lucide="plus"></i> Tambah Agenda Kampus
            </button>
          </div>
          <div id="academicList"></div>
        </div>
      </section>

      <!-- PAGE: NOTIFICATIONS & EXTERNAL DIGEST -->
      <section id="page-notifications" style="display:none;">
        <div class="split-grid">
          <div class="panel card-pad">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
              <div>
                <h2 style="font-size:16px;">Jadwal Mendatang (30 Hari)</h2>
                <p style="font-size:12px;color:var(--muted);">Diurutkan berdasarkan tanggal terdekat dan pengingat aktif.</p>
              </div>
              <button class="btn btn-sm" onclick="enableBrowserNotif()"><i data-lucide="bell-ring"></i> Izin Browser</button>
            </div>
            <div id="fullNotifList"></div>
          </div>

          <div class="panel card-pad">
            <h2 style="font-size:16px;margin-bottom:4px;">Pengingat Eksternal &amp; Digest Harian</h2>
            <p style="font-size:12px;color:var(--muted);margin-bottom:14px;">Kirim ringkasan jadwal otomatis ke Telegram atau Email setiap pagi.</p>

            <div class="form-group">
              <label>Jam Pengiriman Digest Harian</label>
              <input type="time" id="cfgDigestTime" value="07:00" />
            </div>
            <div class="form-group">
              <label>Telegram Bot Token (Opsional)</label>
              <input type="password" id="cfgTgToken" placeholder="123456:ABC-DEF..." />
            </div>
            <div class="form-group">
              <label>Telegram Chat ID</label>
              <input type="text" id="cfgTgChat" placeholder="Contoh: 987654321" />
            </div>
            <div class="form-group">
              <label>Nomor WhatsApp</label>
              <input type="text" id="cfgWa" placeholder="62812xxxx" />
            </div>

            <div style="display:flex;flex-direction:column;gap:6px;margin-bottom:14px;font-size:13px;">
              <label><input type="checkbox" id="cfgNotifyTg" /> Aktifkan Notifikasi Telegram</label>
              <label><input type="checkbox" id="cfgNotifyEmail" /> Aktifkan Digest Email</label>
              <label><input type="checkbox" id="cfgNotifyBrowser" /> Aktifkan Notifikasi Browser</label>
            </div>

            <div style="display:flex;gap:8px;margin-bottom:18px;">
              <button class="btn btn-primary btn-sm" onclick="saveNotifSettings()"><i data-lucide="save"></i> Simpan Pengaturan</button>
              <button class="btn btn-sm" onclick="sendTestDigest()"><i data-lucide="send"></i> Kirim Tes Ringkasan</button>
            </div>

            <h3 style="font-size:13px;margin-bottom:8px;">Riwayat Pengiriman</h3>
            <div id="notifLogsList" style="max-height:220px;overflow-y:auto;"></div>
          </div>
        </div>
      </section>

      <!-- PAGE: FOCUS MODE -->
      <section id="page-focus" style="display:none;">
        <div class="split-grid">
          <div class="panel card-pad" style="text-align:center;">
            <h2 style="font-size:16px;">Mode Fokus (Pomodoro)</h2>
            <p style="font-size:12px;color:var(--muted);">Pilih agenda atau tugas untuk dikerjakan tanpa distraksi.</p>

            <div class="form-group" style="max-width:340px;margin:16px auto 0;text-align:left;">
              <label>Target Fokus</label>
              <select id="focusTargetSelect"></select>
            </div>

            <div class="segmented" style="margin-top:14px;">
              <button class="active" onclick="setFocusDuration(25, this)">25 Menit</button>
              <button onclick="setFocusDuration(50, this)">50 Menit</button>
              <button onclick="setFocusDuration(15, this)">15 Menit</button>
            </div>

            <div class="focus-clock mono" id="focusClockDisplay">25:00</div>

            <div style="display:flex;justify-content:center;gap:8px;">
              <button class="btn btn-primary" id="btnFocusStart" onclick="toggleFocusTimer()"><i data-lucide="play"></i> Mulai</button>
              <button class="btn" onclick="resetFocusTimer()"><i data-lucide="rotate-ccw"></i> Reset</button>
              <button class="btn" onclick="completeFocusNow()"><i data-lucide="check"></i> Catat Selesai</button>
            </div>
          </div>

          <div class="panel card-pad">
            <h2 style="font-size:16px;margin-bottom:4px;">Riwayat Sesi Fokus</h2>
            <p style="font-size:12px;color:var(--muted);margin-bottom:14px;">Total fokus hari ini: <strong class="mono" id="focusTodayTotal">0 menit</strong></p>
            <div id="focusSessionsList"></div>
          </div>
        </div>
      </section>
    </div>
  </div>

  <!-- Modal: Schedule -->
  <div class="modal-backdrop" id="scheduleModal">
    <div class="modal">
      <h3 id="scheduleModalTitle">Tambah Jadwal Baru</h3>
      <input type="hidden" id="schedId" />

      <div class="conflict-box" id="conflictBox"></div>

      <div class="form-group">
        <label>Nama Kegiatan / Jadwal</label>
        <input type="text" id="schedTitle" placeholder="Contoh: Rapat Koordinasi Divisi" />
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Tanggal</label>
          <input type="date" id="schedDate" onchange="checkScheduleConflict()" />
        </div>
        <div class="form-group">
          <label>Kategori</label>
          <select id="schedCategory">
            <option value="rapat">Rapat &amp; Koordinasi</option>
            <option value="proker">Program Kerja</option>
            <option value="akademik">Kalender Akademik (Kampus)</option>
            <option value="ujian">Ujian / Kuis</option>
            <option value="deadline">Deadline</option>
            <option value="kepanitiaan">Kepanitiaan / Event</option>
            <option value="keuangan">Keuangan / Danus</option>
            <option value="ibadah">Ibadah</option>
            <option value="pribadi">Pribadi &amp; Kesehatan</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Jam Mulai</label>
          <input type="time" id="schedStart" value="09:00" onchange="checkScheduleConflict()" />
        </div>
        <div class="form-group">
          <label>Jam Selesai</label>
          <input type="time" id="schedEnd" value="10:30" onchange="checkScheduleConflict()" />
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Pengingat</label>
          <select id="schedReminder">
            <option value="15m">15 menit sebelumnya</option>
            <option value="1h">1 jam sebelumnya</option>
            <option value="1d" selected>H-1 (1 hari sebelumnya)</option>
            <option value="3d">H-3 (3 hari sebelumnya)</option>
          </select>
        </div>
        <div class="form-group">
          <label>Pengulangan</label>
          <select id="schedRepeat">
            <option value="none">Sekali saja</option>
            <option value="daily">Harian</option>
            <option value="weekly">Mingguan</option>
            <option value="monthly">Bulanan</option>
            <option value="yearly">Tahunan</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Catatan</label>
        <textarea id="schedNotes" rows="2" placeholder="Lokasi, tautan meeting, atau agenda..."></textarea>
      </div>
      <div class="modal-actions">
        <button class="btn btn-danger" id="btnDeleteSched" style="margin-right:auto;display:none;" onclick="deleteSchedule()">Hapus</button>
        <button class="btn" onclick="closeModal('scheduleModal')">Batal</button>
        <button class="btn btn-primary" onclick="saveSchedule(false)">Simpan Jadwal</button>
      </div>
    </div>
  </div>

  <!-- Modal: Proker -->
  <div class="modal-backdrop" id="prokerModal">
    <div class="modal">
      <h3 id="prokerModalTitle">Tambah Program Kerja</h3>
      <input type="hidden" id="prokerId" />
      <div class="form-group">
        <label>Nama Program Kerja</label>
        <input type="text" id="prokerTitle" placeholder="Contoh: Seminar Nasional" />
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Divisi</label>
          <select id="prokerDivision" {{ $user->isKadiv() ? 'disabled' : '' }}>
            <option value="BPH Inti">BPH Inti</option>
            <option value="Acara & Program">Acara &amp; Program</option>
            <option value="Humas & Media">Humas &amp; Media</option>
            <option value="PSDM">PSDM</option>
            <option value="Dana & Usaha">Dana &amp; Usaha</option>
          </select>
        </div>
        <div class="form-group">
          <label>Penanggung Jawab (PJ)</label>
          <input type="text" id="prokerPic" placeholder="Nama PJ" />
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Tanggal Mulai</label>
          <input type="date" id="prokerStartDate" />
        </div>
        <div class="form-group">
          <label>Tanggal Selesai</label>
          <input type="date" id="prokerEndDate" />
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Status</label>
          <select id="prokerStatus">
            <option value="direncanakan">Direncanakan</option>
            <option value="berjalan">Berjalan</option>
            <option value="selesai">Selesai</option>
            <option value="tertunda">Tertunda</option>
          </select>
        </div>
        <div class="form-group">
          <label>Progress (%)</label>
          <input type="number" id="prokerProgress" min="0" max="100" value="0" />
        </div>
      </div>
      <div class="form-group">
        <label>Deskripsi</label>
        <textarea id="prokerDesc" rows="2"></textarea>
      </div>
      <div class="form-group" style="font-size:13px;">
        <label style="display:flex;align-items:center;gap:8px;color:var(--ink);">
          <input type="checkbox" id="prokerSync" checked style="width:auto;" />
          Sinkronkan milestone otomatis ke kalender (H-7, Hari-H, Deadline LPJ)
        </label>
      </div>
      <div class="modal-actions">
        <button class="btn btn-danger" id="btnDeleteProker" style="margin-right:auto;display:none;" onclick="deleteProker()">Hapus</button>
        <button class="btn" onclick="closeModal('prokerModal')">Batal</button>
        <button class="btn btn-primary" onclick="saveProker()">Simpan Proker</button>
      </div>
    </div>
  </div>

  <div class="toast-container" id="toastContainer"></div>

  <!-- Mobile Bottom Nav -->
  <nav class="mobile-nav" id="mobileNav">
    <button class="active" data-page="schedule" onclick="switchPage('schedule')">
      <i data-lucide="calendar-days"></i><span>Jadwal</span>
    </button>
    <button data-page="timeline" onclick="switchPage('timeline')">
      <i data-lucide="gantt-chart"></i><span>Proker</span>
    </button>
    <button data-page="academic" onclick="switchPage('academic')">
      <i data-lucide="graduation-cap"></i><span>Kampus</span>
    </button>
    <button data-page="notifications" onclick="switchPage('notifications')">
      <i data-lucide="bell-ring"></i><span>Notif</span>
    </button>
    <button data-page="focus" onclick="switchPage('focus')">
      <i data-lucide="timer"></i><span>Fokus</span>
    </button>
  </nav>

  <script>
    const BASE_URL = @json(url('/'));
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;
    const USER_ROLE = @json($user->role);
    const USER_DIVISION = @json($user->division);

    const MONTHS_ID = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const DAYS_ID = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

    let schedules = [];
    let prokers = [];
    let upcomingData = [];
    let currentScale = 'day';
    let currentDate = new Date();

    // Focus timer state
    let focusTotalSeconds = 25 * 60;
    let focusRemaining = 25 * 60;
    let focusInterval = null;

    async function api(url, method = 'GET', body = null) {
      const targetUrl = url.startsWith('http') ? url : `${BASE_URL}${url}`;
      const opts = {
        method,
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': CSRF,
        },
      };
      if (body !== null) opts.body = JSON.stringify(body);
      const res = await fetch(targetUrl, opts);
      const data = await res.json().catch(() => ({}));
      return { ok: res.ok, status: res.status, data };
    }

    function formatDateISO(d) {
      const y = d.getFullYear();
      const m = String(d.getMonth() + 1).padStart(2, '0');
      const day = String(d.getDate()).padStart(2, '0');
      return `${y}-${m}-${day}`;
    }

    function addDays(date, days) {
      const d = new Date(date);
      d.setDate(d.getDate() + days);
      return d;
    }

    function showToast(msg) {
      const wrap = document.getElementById('toastContainer');
      const el = document.createElement('div');
      el.className = 'toast';
      el.textContent = msg;
      wrap.appendChild(el);
      setTimeout(() => el.remove(), 4000);
    }

    async function loadAllData() {
      const [sRes, pRes, nRes, fRes] = await Promise.all([
        api('/api/schedules'),
        api('/api/prokers'),
        api('/api/notifications/upcoming'),
        api('/api/focus-sessions'),
      ]);
      if (sRes.ok) schedules = sRes.data.schedules || [];
      if (pRes.ok) prokers = pRes.data.prokers || [];
      if (nRes.ok) {
        upcomingData = nRes.data.upcoming || [];
        renderNotifications(nRes.data);
      }
      if (fRes.ok) renderFocusSessions(fRes.data);
      renderAll();
    }

    function switchPage(page, btnEl = null) {
      document.querySelectorAll('section[id^="page-"]').forEach(s => s.style.display = 'none');
      document.getElementById(`page-${page}`).style.display = 'block';
      document.querySelectorAll('.sidebar .nav-btn[data-page], #mobileNav button[data-page]').forEach(b => {
        b.classList.toggle('active', b.dataset.page === page);
      });

      const titles = {
        schedule: 'Atur Jadwal',
        timeline: 'Timeline Kepengurusan',
        academic: 'Kalender Akademik',
        notifications: 'Notifikasi & Digest',
        focus: 'Mode Fokus',
      };
      document.getElementById('pageTitle').textContent = titles[page] || 'KalaKarsa';
      if (page === 'timeline') renderTimeline();
      if (page === 'academic') renderAcademic();
    }

    function jumpToScale(scale) {
      switchPage('schedule');
      setScale(scale);
    }

    function setScale(scale) {
      currentScale = scale;
      document.querySelectorAll('#scaleSegmented button').forEach(b => b.classList.toggle('active', b.dataset.scale === scale));
      renderSchedule();
    }

    function navigateDate(dir) {
      if (currentScale === 'day') currentDate = addDays(currentDate, dir);
      else if (currentScale === 'week') currentDate = addDays(currentDate, dir * 7);
      else if (currentScale === 'month') currentDate = new Date(currentDate.getFullYear(), currentDate.getMonth() + dir, 1);
      else if (currentScale === 'year') currentDate = new Date(currentDate.getFullYear() + dir, currentDate.getMonth(), 1);
      renderSchedule();
    }

    function goToday() {
      currentDate = new Date();
      renderSchedule();
    }

    function getFilteredSchedules() {
      const q = document.getElementById('searchInput').value.toLowerCase().trim();
      const cat = document.getElementById('categoryFilter').value;
      return schedules.filter(s => {
        const mQ = !q || s.title.toLowerCase().includes(q) || (s.notes || '').toLowerCase().includes(q);
        const mC = cat === 'all' || s.category === cat;
        return mQ && mC;
      });
    }

    function renderSchedule() {
      const container = document.getElementById('scheduleContainer');
      const label = document.getElementById('currentDateLabel');
      const filtered = getFilteredSchedules();

      if (currentScale === 'day') {
        const iso = formatDateISO(currentDate);
        label.textContent = `${DAYS_ID[currentDate.getDay()]}, ${currentDate.getDate()} ${MONTHS_ID[currentDate.getMonth()]} ${currentDate.getFullYear()}`;
        const dayEvents = filtered.filter(s => s.date === iso);

        let html = '';
        for (let h = 6; h <= 22; h++) {
          const hh = String(h).padStart(2, '0');
          const slotEvents = dayEvents.filter(e => parseInt(e.start_time.split(':')[0], 10) === h);
          html += `
            <div class="hour-row">
              <div class="hour-label mono">${hh}:00</div>
              <div class="hour-slot" onclick="openScheduleModal(null, '${iso}', '${hh}:00')">
                ${slotEvents.map(e => `
                  <div class="event-chip cat-${e.category} ${e.is_completed ? 'completed' : ''}" onclick="event.stopPropagation(); openScheduleModal(${e.id})">
                    <span class="check-dot" onclick="event.stopPropagation(); toggleScheduleComplete(${e.id})" title="Tandai selesai">${e.is_completed ? '✓' : ''}</span>
                    <span class="mono">${e.start_time}-${e.end_time}</span>
                    <span>${escapeHtml(e.title)}</span>
                  </div>
                `).join('')}
              </div>
            </div>
          `;
        }
        container.innerHTML = html;
      } else if (currentScale === 'week') {
        const startOfWeek = addDays(currentDate, -currentDate.getDay() + 1);
        const endOfWeek = addDays(startOfWeek, 6);
        label.textContent = `${startOfWeek.getDate()} ${MONTHS_SHORT[startOfWeek.getMonth()]} - ${endOfWeek.getDate()} ${MONTHS_SHORT[endOfWeek.getMonth()]} ${endOfWeek.getFullYear()}`;
        const todayISO = formatDateISO(new Date());

        let html = '<div class="week-grid">';
        for (let i = 0; i < 7; i++) {
          const d = addDays(startOfWeek, i);
          const iso = formatDateISO(d);
          const dayEvents = filtered.filter(s => s.date === iso);
          html += `
            <div class="week-col">
              <div class="week-col-header ${iso === todayISO ? 'today' : ''}">${DAYS_ID[d.getDay()]} ${d.getDate()}/${d.getMonth() + 1}</div>
              <div class="week-col-body" onclick="openScheduleModal(null, '${iso}', '09:00')">
                ${dayEvents.map(e => `
                  <div class="event-chip cat-${e.category} ${e.is_completed ? 'completed' : ''}" style="width:100%;" onclick="event.stopPropagation(); openScheduleModal(${e.id})">
                    <span class="mono">${e.start_time}</span>
                    <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${escapeHtml(e.title)}</span>
                  </div>
                `).join('')}
              </div>
            </div>
          `;
        }
        html += '</div>';
        container.innerHTML = html;
      } else if (currentScale === 'month') {
        const y = currentDate.getFullYear();
        const m = currentDate.getMonth();
        label.textContent = `${MONTHS_ID[m]} ${y}`;
        const firstDay = new Date(y, m, 1);
        const startGrid = addDays(firstDay, -firstDay.getDay());
        const todayISO = formatDateISO(new Date());

        let html = '<div class="month-weekdays">' + DAYS_ID.map(d => `<div>${d}</div>`).join('') + '</div><div class="month-grid">';
        for (let i = 0; i < 42; i++) {
          const d = addDays(startGrid, i);
          const iso = formatDateISO(d);
          const dayEvents = filtered.filter(s => s.date === iso);
          html += `
            <div class="month-cell ${d.getMonth() !== m ? 'other-month' : ''}" onclick="openScheduleModal(null, '${iso}', '09:00')">
              <div class="month-day-num ${iso === todayISO ? 'today' : ''}">${d.getDate()}</div>
              ${dayEvents.slice(0, 3).map(e => `<div class="month-pill cat-${e.category}" onclick="event.stopPropagation(); openScheduleModal(${e.id})">${e.start_time} ${escapeHtml(e.title)}</div>`).join('')}
              ${dayEvents.length > 3 ? `<div style="font-size:10px;color:var(--muted);">+${dayEvents.length - 3} lainnya</div>` : ''}
            </div>
          `;
        }
        html += '</div>';
        container.innerHTML = html;
      } else if (currentScale === 'year') {
        const y = currentDate.getFullYear();
        label.textContent = `Tahun ${y}`;
        let html = '<div class="year-grid">';
        for (let m = 0; m < 12; m++) {
          const prefix = `${y}-${String(m + 1).padStart(2, '0')}`;
          const mEvents = filtered.filter(s => s.date.startsWith(prefix));
          html += `
            <div class="year-month-card" onclick="currentDate = new Date(${y}, ${m}, 1); setScale('month');">
              <h4><span>${MONTHS_ID[m]}</span><span class="year-count mono">${mEvents.length}</span></h4>
              <div class="year-mini-list">
                ${mEvents.slice(0, 3).map(e => `<div>${e.date.slice(8)}: ${escapeHtml(e.title)}</div>`).join('') || '<div>Belum ada jadwal</div>'}
              </div>
            </div>
          `;
        }
        html += '</div>';
        container.innerHTML = html;
      }
    }

    function formatShortDate(dateStr) {
      if (!dateStr) return '-';
      const d = new Date(dateStr + 'T00:00:00');
      return `${String(d.getDate()).padStart(2, '0')} ${MONTHS_SHORT[d.getMonth()]} ${d.getFullYear()}`;
    }

    function renderAcademic() {
      const q = document.getElementById('searchInput').value.toLowerCase().trim();
      const items = schedules
        .filter(s => s.category === 'akademik' && (!q || s.title.toLowerCase().includes(q) || (s.notes || '').toLowerCase().includes(q)))
        .sort((a, b) => a.date.localeCompare(b.date) || a.start_time.localeCompare(b.start_time));

      const todayISO = formatDateISO(new Date());
      const todayDate = new Date(todayISO + 'T00:00:00');
      const el = document.getElementById('academicList');

      if (!items.length) {
        el.innerHTML = '<p style="font-size:13px;color:var(--muted);">Belum ada agenda akademik kampus. Klik <strong>Tambah Agenda Kampus</strong> untuk menambahkan jadwal KRS, UTS, UAS, atau deadline kuliah.</p>';
        return;
      }

      el.innerHTML = items.map(s => {
        const d = new Date(s.date + 'T00:00:00');
        const diff = Math.round((d - todayDate) / (1000 * 60 * 60 * 24));
        const badge = diff < 0 ? 'Selesai / Lewat' : diff === 0 ? 'Hari Ini' : diff === 1 ? 'Besok' : `H-${diff}`;
        return `
          <div class="notif-item" style="border-left: 3px solid #0f766e; cursor:pointer;" onclick="openScheduleModal(${s.id})">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;">
              <strong>${escapeHtml(s.title)}</strong>
              <span class="mono" style="font-size:11px;font-weight:700;color:#0f766e;">${badge}</span>
            </div>
            <div style="font-size:12px;color:var(--muted);margin-top:4px;">
              <span class="mono">${formatShortDate(s.date)} • ${s.start_time} - ${s.end_time}</span>
              ${s.notes ? ` • ${escapeHtml(s.notes)}` : ''}
            </div>
          </div>
        `;
      }).join('');
    }

    function renderTimeline() {
      const divFilter = document.getElementById('divisionFilter').value;
      const q = document.getElementById('searchInput').value.toLowerCase().trim();
      const filtered = prokers.filter(p => (divFilter === 'all' || p.division === divFilter) && (!q || p.title.toLowerCase().includes(q)));

      const table = document.getElementById('ganttTable');
      let html = `<thead><tr><th>Program Kerja &amp; Tanggal</th>${MONTHS_SHORT.map(m => `<th>${m}</th>`).join('')}</tr></thead><tbody>`;

      filtered.forEach(p => {
        const sMonth = new Date(p.start_date + 'T00:00:00').getMonth() + 1;
        const eMonth = Math.max(sMonth, new Date(p.end_date + 'T00:00:00').getMonth() + 1);
        const canEdit = USER_ROLE === 'ketua' || (USER_ROLE === 'kadiv' && p.division === USER_DIVISION);
        const dateRangeLabel = `${formatShortDate(p.start_date)} – ${formatShortDate(p.end_date)}`;

        html += `<tr>`;
        html += `
          <td style="${canEdit ? 'cursor:pointer;' : ''}" ${canEdit ? `onclick="openProkerModal(${p.id})"` : ''}>
            <div style="font-weight:700;">${escapeHtml(p.title)}</div>
            <div style="font-size:11px;color:var(--muted);">${escapeHtml(p.division)} • PJ: ${escapeHtml(p.pic_name)}</div>
            <div class="mono" style="font-size:10.5px;color:var(--ink);margin-top:3px;">${dateRangeLabel}</div>
            <span class="status-pill st-${p.status}">${p.status.toUpperCase()} (${p.progress}%)</span>
          </td>
        `;

        for (let m = 1; m <= 12; m++) {
          if (m === sMonth) {
            const span = Math.max(1, eMonth - sMonth + 1);
            html += `
              <td colspan="${span}" style="padding:6px;">
                <div class="gantt-bar" style="background:${p.color};" title="${escapeHtml(p.title)} (${dateRangeLabel})" ${canEdit ? `onclick="openProkerModal(${p.id})"` : ''}>
                  <div class="gantt-bar-fill" style="width:${p.progress}%;"></div>
                  <span style="position:relative;z-index:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${escapeHtml(p.title)} • ${dateRangeLabel}</span>
                </div>
              </td>
            `;
            m = eMonth;
          } else {
            html += `<td></td>`;
          }
        }
        html += `</tr>`;
      });

      html += `</tbody>`;
      table.innerHTML = html;
    }

    function renderNotifications(payload) {
      const upcoming = payload.upcoming || [];
      const next7 = upcoming.filter(u => u.diff_days <= 7);
      document.getElementById('sidebarNotifBadge').textContent = next7.length;
      document.getElementById('topbarNotifCount').textContent = next7.length;

      const buildItem = u => {
        const cls = u.diff_days === 0 ? 'urgent' : u.diff_days <= 2 ? 'soon' : 'upcoming';
        const tag = u.diff_days === 0 ? 'Hari Ini' : u.diff_days === 1 ? 'Besok' : `H+${u.diff_days} (${u.date})`;
        return `
          <div class="notif-item ${cls}">
            <div style="display:flex;justify-content:space-between;gap:8px;">
              <strong>${escapeHtml(u.title)}</strong>
              <span class="mono" style="font-size:11px;font-weight:600;">${tag}</span>
            </div>
            <div style="font-size:12px;color:var(--muted);margin-top:3px;">
              ${u.start_time} - ${u.end_time} • Pengingat: ${u.reminder_lead}
            </div>
          </div>
        `;
      };

      document.getElementById('notifPopoverList').innerHTML = next7.map(buildItem).join('') || '<p style="font-size:12px;color:var(--muted);">Tidak ada agenda 7 hari ke depan.</p>';
      document.getElementById('fullNotifList').innerHTML = upcoming.map(buildItem).join('') || '<p style="font-size:13px;color:var(--muted);">Belum ada jadwal mendatang.</p>';

      if (payload.settings) {
        document.getElementById('cfgDigestTime').value = payload.settings.daily_digest_time || '07:00';
        document.getElementById('cfgTgChat').value = payload.settings.telegram_chat_id || '';
        document.getElementById('cfgWa').value = payload.settings.whatsapp_number || '';
        document.getElementById('cfgNotifyTg').checked = !!payload.settings.notify_telegram;
        document.getElementById('cfgNotifyEmail').checked = !!payload.settings.notify_email;
        document.getElementById('cfgNotifyBrowser').checked = !!payload.settings.notify_browser;
      }

      const logs = payload.logs || [];
      document.getElementById('notifLogsList').innerHTML = logs.map(l => `
        <div class="notif-item" style="font-size:12px;">
          <div style="display:flex;justify-content:space-between;">
            <strong class="mono">${l.channel.toUpperCase()} • ${l.status}</strong>
            <span class="mono" style="color:var(--muted);">${new Date(l.sent_at).toLocaleString('id-ID')}</span>
          </div>
          <pre style="white-space:pre-wrap;font-family:inherit;margin-top:4px;color:var(--muted);">${escapeHtml(l.message)}</pre>
        </div>
      `).join('') || '<p style="font-size:12px;color:var(--muted);">Belum ada riwayat pengiriman.</p>';
    }

    function renderStats() {
      const todayISO = formatDateISO(new Date());
      const todayCount = schedules.filter(s => s.date === todayISO).length;
      const next7Count = upcomingData.filter(u => u.diff_days <= 7).length;
      const activeProkers = prokers.filter(p => p.status === 'berjalan').length;
      const avgProg = prokers.length ? Math.round(prokers.reduce((a, b) => a + Number(b.progress || 0), 0) / prokers.length) : 0;

      document.getElementById('statToday').textContent = todayCount;
      document.getElementById('statUpcoming').textContent = next7Count;
      document.getElementById('statProkerActive').textContent = activeProkers;
      document.getElementById('statProkerAvg').textContent = `${avgProg}%`;

      // Populate focus target dropdown
      const sel = document.getElementById('focusTargetSelect');
      const todayScheds = schedules.filter(s => s.date === todayISO);
      sel.innerHTML = `<option value="">Fokus Bebas (Tanpa Jadwal)</option>` +
        todayScheds.map(s => `<option value="${s.id}">${escapeHtml(s.title)} (${s.start_time})</option>`).join('');
    }

    function renderFocusSessions(data) {
      document.getElementById('statFocusMins').textContent = `${data.today_minutes || 0}m`;
      document.getElementById('focusTodayTotal').textContent = `${data.today_minutes || 0} menit`;
      const list = data.sessions || [];
      document.getElementById('focusSessionsList').innerHTML = list.map(s => `
        <div class="notif-item">
          <div style="display:flex;justify-content:space-between;">
            <strong>${escapeHtml(s.label)}</strong>
            <span class="mono">${s.duration_minutes} menit</span>
          </div>
          <div style="font-size:11px;color:var(--muted);">${new Date(s.completed_at).toLocaleString('id-ID')}</div>
        </div>
      `).join('') || '<p style="font-size:12px;color:var(--muted);">Belum ada sesi fokus tercatat.</p>';
    }

    // Schedule CRUD + Conflict Check
    async function checkScheduleConflict() {
      const date = document.getElementById('schedDate').value;
      const start_time = document.getElementById('schedStart').value;
      const end_time = document.getElementById('schedEnd').value;
      const ignore_id = document.getElementById('schedId').value || null;
      const box = document.getElementById('conflictBox');

      if (!date || !start_time || !end_time || end_time <= start_time) {
        box.classList.remove('show');
        return;
      }

      const res = await api('/api/schedules/check-conflict', 'POST', { date, start_time, end_time, ignore_id });
      if (res.ok && res.data.conflict) {
        const list = res.data.conflicts.map(c => `${c.title} (${c.start_time}-${c.end_time})`).join(', ');
        box.innerHTML = `<strong>Peringatan Bentrok Jadwal:</strong> Jam ini bertabrakan dengan <em>${escapeHtml(list)}</em>. <button type="button" class="btn btn-sm" style="margin-top:6px;" onclick="saveSchedule(true)">Tetap Simpan</button>`;
        box.classList.add('show');
      } else {
        box.classList.remove('show');
      }
    }

    function openScheduleModal(id = null, defaultDate = null, defaultStart = '09:00', defaultCategory = 'rapat') {
      document.getElementById('conflictBox').classList.remove('show');
      const btnDel = document.getElementById('btnDeleteSched');
      if (id) {
        const s = schedules.find(x => x.id === id);
        if (!s) return;
        document.getElementById('scheduleModalTitle').textContent = 'Edit Jadwal';
        document.getElementById('schedId').value = s.id;
        document.getElementById('schedTitle').value = s.title;
        document.getElementById('schedDate').value = s.date;
        document.getElementById('schedCategory').value = s.category;
        document.getElementById('schedStart').value = s.start_time;
        document.getElementById('schedEnd').value = s.end_time;
        document.getElementById('schedReminder').value = s.reminder_lead;
        document.getElementById('schedRepeat').value = s.repeat_rule;
        document.getElementById('schedNotes').value = s.notes || '';
        btnDel.style.display = 'inline-flex';
      } else {
        document.getElementById('scheduleModalTitle').textContent = defaultCategory === 'akademik' ? 'Tambah Agenda Kampus' : 'Tambah Jadwal Baru';
        document.getElementById('schedId').value = '';
        document.getElementById('schedTitle').value = '';
        document.getElementById('schedDate').value = defaultDate || formatDateISO(currentDate);
        document.getElementById('schedCategory').value = defaultCategory;
        document.getElementById('schedStart').value = defaultStart;
        const endH = String(Math.min(23, parseInt(defaultStart.split(':')[0], 10) + 1)).padStart(2, '0');
        document.getElementById('schedEnd').value = `${endH}:00`;
        document.getElementById('schedReminder').value = '1d';
        document.getElementById('schedRepeat').value = 'none';
        document.getElementById('schedNotes').value = '';
        btnDel.style.display = 'none';
      }
      document.getElementById('scheduleModal').classList.add('open');
      checkScheduleConflict();
    }

    async function saveSchedule(force = false) {
      const id = document.getElementById('schedId').value;
      const payload = {
        title: document.getElementById('schedTitle').value.trim(),
        date: document.getElementById('schedDate').value,
        category: document.getElementById('schedCategory').value,
        start_time: document.getElementById('schedStart').value,
        end_time: document.getElementById('schedEnd').value,
        reminder_lead: document.getElementById('schedReminder').value,
        repeat_rule: document.getElementById('schedRepeat').value,
        notes: document.getElementById('schedNotes').value.trim(),
        force,
      };
      if (!payload.title) return showToast('Nama jadwal wajib diisi.');

      const res = await api(id ? `/api/schedules/${id}` : '/api/schedules', id ? 'PUT' : 'POST', payload);
      if (res.status === 409) {
        checkScheduleConflict();
        return showToast('Jadwal bentrok! Klik "Tetap Simpan" jika memang disengaja.');
      }
      if (!res.ok) return showToast(res.data.message || 'Gagal menyimpan jadwal.');

      closeModal('scheduleModal');
      showToast('Jadwal berhasil disimpan.');
      await loadAllData();
    }

    async function toggleScheduleComplete(id) {
      const res = await api(`/api/schedules/${id}/toggle`, 'PATCH');
      if (res.ok) await loadAllData();
    }

    async function deleteSchedule() {
      const id = document.getElementById('schedId').value;
      const res = await api(`/api/schedules/${id}`, 'DELETE');
      if (res.ok) {
        closeModal('scheduleModal');
        showToast('Jadwal dihapus.');
        await loadAllData();
      }
    }

    // Proker CRUD
    function openProkerModal(id = null) {
      const btnDel = document.getElementById('btnDeleteProker');
      if (id) {
        const p = prokers.find(x => x.id === id);
        if (!p) return;
        document.getElementById('prokerModalTitle').textContent = 'Edit Program Kerja';
        document.getElementById('prokerId').value = p.id;
        document.getElementById('prokerTitle').value = p.title;
        document.getElementById('prokerDivision').value = p.division;
        document.getElementById('prokerPic').value = p.pic_name;
        document.getElementById('prokerStartDate').value = p.start_date;
        document.getElementById('prokerEndDate').value = p.end_date;
        document.getElementById('prokerStatus').value = p.status;
        document.getElementById('prokerProgress').value = p.progress;
        document.getElementById('prokerDesc').value = p.description || '';
        document.getElementById('prokerSync').checked = !!p.sync_to_calendar;
        btnDel.style.display = 'inline-flex';
      } else {
        const today = formatDateISO(new Date());
        document.getElementById('prokerModalTitle').textContent = 'Tambah Program Kerja';
        document.getElementById('prokerId').value = '';
        document.getElementById('prokerTitle').value = '';
        document.getElementById('prokerDivision').value = USER_ROLE === 'kadiv' ? USER_DIVISION : 'Acara & Program';
        document.getElementById('prokerPic').value = '';
        document.getElementById('prokerStartDate').value = today;
        document.getElementById('prokerEndDate').value = formatDateISO(addDays(new Date(), 30));
        document.getElementById('prokerStatus').value = 'direncanakan';
        document.getElementById('prokerProgress').value = 0;
        document.getElementById('prokerDesc').value = '';
        document.getElementById('prokerSync').checked = true;
        btnDel.style.display = 'none';
      }
      document.getElementById('prokerModal').classList.add('open');
    }

    async function saveProker() {
      const id = document.getElementById('prokerId').value;
      const payload = {
        title: document.getElementById('prokerTitle').value.trim(),
        division: document.getElementById('prokerDivision').value,
        pic_name: document.getElementById('prokerPic').value.trim(),
        period: `${new Date().getFullYear()}/${new Date().getFullYear() + 1}`,
        start_date: document.getElementById('prokerStartDate').value,
        end_date: document.getElementById('prokerEndDate').value,
        status: document.getElementById('prokerStatus').value,
        progress: parseInt(document.getElementById('prokerProgress').value || '0', 10),
        sync_to_calendar: document.getElementById('prokerSync').checked,
        description: document.getElementById('prokerDesc').value.trim(),
      };
      if (!payload.title || !payload.pic_name) return showToast('Nama proker dan PJ wajib diisi.');

      const res = await api(id ? `/api/prokers/${id}` : '/api/prokers', id ? 'PUT' : 'POST', payload);
      if (!res.ok) return showToast(res.data.message || 'Gagal menyimpan proker.');

      closeModal('prokerModal');
      showToast('Program kerja disimpan & disinkronkan.');
      await loadAllData();
    }

    async function deleteProker() {
      const id = document.getElementById('prokerId').value;
      const res = await api(`/api/prokers/${id}`, 'DELETE');
      if (res.ok) {
        closeModal('prokerModal');
        showToast('Program kerja dihapus.');
        await loadAllData();
      }
    }

    // Notifications Settings
    function toggleNotifPopover() {
      document.getElementById('notifPopover').classList.toggle('open');
    }

    function enableBrowserNotif() {
      if (!('Notification' in window)) return showToast('Browser tidak mendukung Notification API.');
      Notification.requestPermission().then(p => showToast(p === 'granted' ? 'Notifikasi browser aktif!' : 'Izin notifikasi ditolak.'));
    }

    async function saveNotifSettings() {
      const res = await api('/api/notifications/settings', 'PUT', {
        daily_digest_time: document.getElementById('cfgDigestTime').value,
        telegram_bot_token: document.getElementById('cfgTgToken').value.trim(),
        telegram_chat_id: document.getElementById('cfgTgChat').value.trim(),
        whatsapp_number: document.getElementById('cfgWa').value.trim(),
        notify_telegram: document.getElementById('cfgNotifyTg').checked,
        notify_email: document.getElementById('cfgNotifyEmail').checked,
        notify_browser: document.getElementById('cfgNotifyBrowser').checked,
      });
      if (res.ok) showToast('Pengaturan notifikasi disimpan.');
    }

    async function sendTestDigest() {
      const res = await api('/api/notifications/test-digest', 'POST');
      if (res.ok) {
        showToast(`Tes ringkasan dikirim (${res.data.channel} • ${res.data.status}).`);
        await loadAllData();
      }
    }

    // Focus Timer
    function updateFocusClockUI() {
      const m = String(Math.floor(focusRemaining / 60)).padStart(2, '0');
      const s = String(focusRemaining % 60).padStart(2, '0');
      const txt = `${m}:${s}`;
      document.getElementById('focusClockDisplay').textContent = txt;
      document.getElementById('topbarFocusTime').textContent = txt;
    }

    function setFocusDuration(mins, btn) {
      if (focusInterval) toggleFocusTimer();
      focusTotalSeconds = mins * 60;
      focusRemaining = focusTotalSeconds;
      btn.parentElement.querySelectorAll('button').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      updateFocusClockUI();
    }

    function toggleFocusTimer() {
      const pill = document.getElementById('topbarFocusPill');
      const btn = document.getElementById('btnFocusStart');
      if (focusInterval) {
        clearInterval(focusInterval);
        focusInterval = null;
        btn.textContent = 'Lanjutkan';
        return;
      }
      pill.classList.add('active');
      btn.textContent = 'Jeda';
      focusInterval = setInterval(async () => {
        focusRemaining--;
        updateFocusClockUI();
        if (focusRemaining <= 0) {
          clearInterval(focusInterval);
          focusInterval = null;
          pill.classList.remove('active');
          await completeFocusNow();
        }
      }, 1000);
    }

    function resetFocusTimer() {
      if (focusInterval) { clearInterval(focusInterval); focusInterval = null; }
      focusRemaining = focusTotalSeconds;
      document.getElementById('topbarFocusPill').classList.remove('active');
      document.getElementById('btnFocusStart').textContent = 'Mulai';
      updateFocusClockUI();
    }

    async function completeFocusNow() {
      const sel = document.getElementById('focusTargetSelect');
      const schedule_id = sel.value || null;
      const label = schedule_id ? sel.options[sel.selectedIndex].text : 'Sesi Fokus Mandiri';
      const duration_minutes = Math.max(1, Math.round(focusTotalSeconds / 60));

      const res = await api('/api/focus-sessions', 'POST', { schedule_id, label, duration_minutes });
      if (res.ok) {
        showToast(`Sesi fokus ${duration_minutes} menit tercatat!`);
        resetFocusTimer();
        await loadAllData();
      }
    }

    function closeModal(id) { document.getElementById(id).classList.remove('open'); }

    function escapeHtml(str) {
      return String(str ?? '').replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
    }

    function renderAll() {
      renderSchedule();
      renderTimeline();
      renderAcademic();
      renderStats();
      lucide.createIcons();
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', e => {
      if (['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) return;
      if (e.key.toLowerCase() === 'n') { e.preventDefault(); openScheduleModal(); }
      if (e.key === '1') jumpToScale('day');
      if (e.key === '2') jumpToScale('week');
      if (e.key === '3') jumpToScale('month');
      if (e.key === '4') jumpToScale('year');
    });

    loadAllData();

    // PWA Service Worker & Install Prompt
    let deferredInstallPrompt = null;
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register('{{ asset('sw.js') }}').catch(() => {});
    }
    window.addEventListener('beforeinstallprompt', (e) => {
      e.preventDefault();
      deferredInstallPrompt = e;
      const btn = document.getElementById('btnInstallApp');
      if (btn) btn.style.display = 'inline-flex';
    });
    async function installPwaApp() {
      if (!deferredInstallPrompt) return;
      deferredInstallPrompt.prompt();
      const { outcome } = await deferredInstallPrompt.userChoice;
      if (outcome === 'accepted') {
        document.getElementById('btnInstallApp').style.display = 'none';
        showToast('KalaKarsa berhasil di-install ke perangkat!');
      }
      deferredInstallPrompt = null;
    }
  </script>
</body>
</html>
