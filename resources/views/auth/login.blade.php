<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#18181b" />
  <link rel="manifest" href="{{ asset('manifest.webmanifest') }}" />
  <link rel="icon" type="image/svg+xml" href="{{ asset('kalakarsa-icon.svg') }}" />
  <title>Masuk — KalaKarsa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #f7f6f2;
      --surface: #ffffff;
      --border: #e4e2da;
      --ink: #18181b;
      --muted: #6b6f76;
      --accent: #1d4ed8;
      --accent-hover: #1e40af;
      --danger: #dc2626;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      background: var(--bg);
      color: var(--ink);
      min-height: 100vh;
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
    }
    .hero {
      padding: 48px 56px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      border-right: 1px solid var(--border);
      background: radial-gradient(circle at 12% 18%, #eef2ff 0%, #f7f6f2 55%);
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      font-weight: 700;
      font-size: 18px;
      letter-spacing: -0.02em;
    }
    .brand-mark {
      width: 34px;
      height: 34px;
      border-radius: 9px;
      background: var(--ink);
      color: #fff;
      display: grid;
      place-items: center;
    }
    .hero-copy { max-width: 500px; }
    .hero-copy .eyebrow {
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--accent);
      margin-bottom: 14px;
      font-weight: 600;
    }
    .hero-copy h1 {
      font-size: 38px;
      line-height: 1.15;
      letter-spacing: -0.03em;
      margin-bottom: 16px;
    }
    .hero-copy p {
      color: var(--muted);
      font-size: 15px;
      line-height: 1.65;
    }
    .feature-pills {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-top: 28px;
    }
    .feature-pill {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 12px 14px;
      font-size: 13px;
    }
    .feature-pill strong { display: block; font-size: 13px; margin-bottom: 2px; }
    .feature-pill span { color: var(--muted); font-size: 12px; }
    .hero-foot { font-size: 12px; color: var(--muted); }

    .auth-panel {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 32px;
      background: var(--surface);
    }
    .auth-box { width: 100%; max-width: 390px; }
    .auth-box h2 { font-size: 24px; letter-spacing: -0.02em; margin-bottom: 6px; }
    .auth-box .sub { font-size: 14px; color: var(--muted); margin-bottom: 24px; }

    .field { margin-bottom: 14px; }
    .field label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: var(--ink); }
    .field input {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid var(--border);
      border-radius: 9px;
      font-size: 14px;
      font-family: inherit;
      outline: none;
      transition: border-color 0.15s;
    }
    .field input:focus { border-color: var(--accent); }

    .btn-primary {
      width: 100%;
      padding: 11px 16px;
      background: var(--ink);
      color: #fff;
      border: none;
      border-radius: 9px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 6px;
    }
    .btn-primary:hover { background: #27272a; }

    .error-box {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: var(--danger);
      padding: 10px 12px;
      border-radius: 9px;
      font-size: 13px;
      margin-bottom: 16px;
    }

    .divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 22px 0 14px;
      font-size: 11px;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }
    .divider::before, .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }

    .demo-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
    .demo-btn {
      width: 100%;
      padding: 9px 8px;
      border: 1px solid var(--border);
      background: var(--bg);
      border-radius: 9px;
      font-size: 12px;
      font-weight: 600;
      color: var(--ink);
      cursor: pointer;
      text-align: center;
      transition: 0.15s;
    }
    .demo-btn span { display: block; font-size: 10px; color: var(--muted); font-weight: 500; margin-top: 2px; }
    .demo-btn:hover { border-color: var(--accent); background: #eef2ff; }

    .switch-link { margin-top: 20px; text-align: center; font-size: 13px; color: var(--muted); }
    .switch-link a { color: var(--accent); font-weight: 600; text-decoration: none; }

    @media (max-width: 900px) {
      body { grid-template-columns: 1fr; }
      .hero { display: none; }
    }
  </style>
</head>
<body>
  <div class="hero">
    <div class="brand">
      <div class="brand-mark" style="background:#18181b;color:#f59e0b;">
        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-label="Logo KalaKarsa">
          <circle cx="12" cy="12" r="8.5" stroke="#ffffff" stroke-opacity="0.35"/>
          <path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3" stroke="#f59e0b"/>
          <path d="M5.3 5.3l2.1 2.1M16.6 16.6l2.1 2.1M18.7 5.3l-2.1 2.1M7.4 16.6l-2.1 2.1" stroke="#ffffff" stroke-opacity="0.65"/>
          <polygon points="12,7.2 13.8,12 12,16.8 10.2,12" fill="#f59e0b" stroke="none"/>
          <circle cx="12" cy="12" r="1.4" fill="#18181b" stroke="none"/>
        </svg>
      </div>
      <span>KalaKarsa</span>
    </div>

    <div class="hero-copy">
      <div class="eyebrow">Workspace Manajemen Waktu &amp; Organisasi</div>
      <h1>Kendalikan jadwal harian hingga roadmap satu periode kepengurusan.</h1>
      <p>Dirancang untuk pengurus organisasi yang butuh kejelasan waktu dari level jam, hari, bulan, hingga tahun — lengkap dengan deteksi bentrok, pengingat otomatis, dan mode fokus.</p>

      <div class="feature-pills">
        <div class="feature-pill">
          <strong>Multi-Skala Kalender</strong>
          <span>Tampilan Jam, Minggu, Bulan &amp; Tahun</span>
        </div>
        <div class="feature-pill">
          <strong>Timeline Kepengurusan</strong>
          <span>Gantt divisi &amp; sinkronisasi milestone</span>
        </div>
        <div class="feature-pill">
          <strong>Deteksi Bentrok &amp; Fokus</strong>
          <span>Cegah jadwal tabrakan + timer Pomodoro</span>
        </div>
        <div class="feature-pill">
          <strong>Digest Telegram &amp; Export</strong>
          <span>Pengingat otomatis + ekspor CSV/PDF</span>
        </div>
      </div>
    </div>

    <div class="hero-foot">KalaKarsa • Selaraskan Waktu &amp; Karya Kepengurusan</div>
  </div>

  <div class="auth-panel">
    <div class="auth-box">
      <h2>Selamat datang kembali</h2>
      <p class="sub">Masuk ke akun pengurus atau coba langsung dengan akun demo.</p>

      @if ($errors->any())
        <div class="error-box">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="field">
          <label>Email</label>
          <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@organisasi.id" required />
        </div>
        <div class="field">
          <label>Password</label>
          <input type="password" name="password" placeholder="••••••••" required />
        </div>
        <button type="submit" class="btn-primary">Masuk ke Workspace</button>
      </form>

      <div class="divider">Akses Cepat Demo Multi-Role</div>

      <div class="demo-grid">
        <form method="POST" action="{{ route('login.quick') }}">
          @csrf
          <input type="hidden" name="role" value="ketua" />
          <button type="submit" class="demo-btn">Ketua / BPH<span>Akses penuh</span></button>
        </form>
        <form method="POST" action="{{ route('login.quick') }}">
          @csrf
          <input type="hidden" name="role" value="kadiv" />
          <button type="submit" class="demo-btn">Kadiv<span>Kelola divisi</span></button>
        </form>
        <form method="POST" action="{{ route('login.quick') }}">
          @csrf
          <input type="hidden" name="role" value="anggota" />
          <button type="submit" class="demo-btn">Anggota<span>Jadwal pribadi</span></button>
        </form>
      </div>

      <div class="switch-link">
        Belum punya akun? <a href="{{ route('register') }}">Daftar pengurus baru</a>
      </div>
    </div>
  </div>
</body>
</html>
