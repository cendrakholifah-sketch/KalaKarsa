<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Laporan Timeline Kepengurusan — KalaKarsa</title>
  <style>
    body { font-family: 'Segoe UI', Arial, sans-serif; color: #18181b; padding: 32px; max-width: 1000px; margin: 0 auto; }
    .head { display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 2px solid #18181b; padding-bottom: 14px; margin-bottom: 24px; }
    h1 { font-size: 22px; margin: 0 0 4px; }
    .meta { font-size: 12px; color: #52525b; }
    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th, td { border: 1px solid #d4d4d8; padding: 9px 10px; text-align: left; }
    th { background: #f4f4f5; font-weight: 700; }
    .no-print { margin-bottom: 20px; display: flex; gap: 10px; }
    .btn { padding: 8px 14px; border: 1px solid #18181b; background: #18181b; color: #fff; border-radius: 6px; cursor: pointer; font-size: 13px; text-decoration: none; }
    .btn-outline { background: #fff; color: #18181b; }
    @media print { .no-print { display: none; } body { padding: 0; } }
  </style>
</head>
<body>
  <div class="no-print">
    <button class="btn" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
    <a class="btn btn-outline" href="{{ route('workspace') }}">Kembali ke Workspace</a>
  </div>

  <div class="head">
    <div>
      <h1>Laporan Timeline Program Kerja Kepengurusan</h1>
      <div class="meta">Diekspor dari KalaKarsa • Dicetak pada {{ $printedAt }}</div>
    </div>
    <div class="meta">Total Program: <strong>{{ $prokers->count() }}</strong></div>
  </div>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Program Kerja</th>
        <th>Divisi</th>
        <th>Penanggung Jawab</th>
        <th>Periode</th>
        <th>Tanggal Pelaksanaan</th>
        <th>Status</th>
        <th>Progress</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($prokers as $idx => $p)
        <tr>
          <td>{{ $idx + 1 }}</td>
          <td>
            <strong>{{ $p->title }}</strong>
            @if ($p->description)
              <div style="font-size:11px; color:#52525b; margin-top:2px;">{{ $p->description }}</div>
            @endif
          </td>
          <td>{{ $p->division }}</td>
          <td>{{ $p->pic_name }}</td>
          <td>{{ $p->period }}</td>
          <td>{{ $p->start_date->format('d/m/Y') }} – {{ $p->end_date->format('d/m/Y') }}</td>
          <td>{{ ucfirst($p->status) }}</td>
          <td>{{ $p->progress }}%</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
