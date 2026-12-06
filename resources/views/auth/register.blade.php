<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Daftar Pengurus — KalaKarsa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root { --bg: #f7f6f2; --surface: #ffffff; --border: #e4e2da; --ink: #18181b; --muted: #6b6f76; --accent: #1d4ed8; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--ink); min-height: 100vh; display: grid; place-items: center; padding: 24px; }
    .card { width: 100%; max-width: 440px; background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 32px; }
    h2 { font-size: 22px; margin-bottom: 6px; letter-spacing: -0.02em; }
    .sub { font-size: 13px; color: var(--muted); margin-bottom: 20px; }
    .field { margin-bottom: 13px; }
    .field label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 5px; }
    .field input, .field select { width: 100%; padding: 9px 12px; border: 1px solid var(--border); border-radius: 9px; font-size: 14px; font-family: inherit; }
    .row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .btn { width: 100%; padding: 11px; background: var(--ink); color: #fff; border: none; border-radius: 9px; font-size: 14px; font-weight: 600; cursor: pointer; margin-top: 8px; }
    .error-box { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 10px 12px; border-radius: 9px; font-size: 13px; margin-bottom: 14px; }
    .link { text-align: center; margin-top: 16px; font-size: 13px; color: var(--muted); }
    .link a { color: var(--accent); font-weight: 600; text-decoration: none; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Daftar Akun Pengurus</h2>
    <p class="sub">Buat akun untuk mulai mengatur jadwal dan timeline kepengurusan.</p>

    @if ($errors->any())
      <div class="error-box">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register.post') }}">
      @csrf
      <div class="field">
        <label>Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" required />
      </div>
      <div class="field">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required />
      </div>
      <div class="row">
        <div class="field">
          <label>Peran (Role)</label>
          <select name="role">
            <option value="anggota">Anggota</option>
            <option value="kadiv">Kepala Divisi</option>
            <option value="ketua">Ketua / BPH</option>
          </select>
        </div>
        <div class="field">
          <label>Divisi</label>
          <select name="division">
            <option value="BPH Inti">BPH Inti</option>
            <option value="Acara & Program">Acara &amp; Program</option>
            <option value="Humas & Media">Humas &amp; Media</option>
            <option value="PSDM">PSDM</option>
            <option value="Dana & Usaha">Dana &amp; Usaha</option>
          </select>
        </div>
      </div>
      <div class="row">
        <div class="field">
          <label>Password</label>
          <input type="password" name="password" required />
        </div>
        <div class="field">
          <label>Konfirmasi Password</label>
          <input type="password" name="password_confirmation" required />
        </div>
      </div>
      <button type="submit" class="btn">Buat Akun</button>
    </form>

    <div class="link">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
  </div>
</body>
</html>
