<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Pasien</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #222; }
        h2 { text-align: center; margin-bottom: 4px; }
        .sub { text-align: center; color: #666; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
        th { background: #e5e7eb; }
    </style>
</head>
<body>
    <h2>Data Pasien</h2>
    <div class="sub">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pasien</th>
                <th>Email</th>
                <th>No. KTP</th>
                <th>No. HP</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pasiens as $i => $pasien)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $pasien->nama }}</td>
                <td>{{ $pasien->email }}</td>
                <td>{{ $pasien->no_ktp ?? '-' }}</td>
                <td>{{ $pasien->no_hp ?? '-' }}</td>
                <td>{{ $pasien->alamat ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>