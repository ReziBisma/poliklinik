<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Dokter</title>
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
    <h2>Data Dokter</h2>
    <div class="sub">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dokter</th>
                <th>Email</th>
                <th>No. KTP</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Poli</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dokters as $i => $dokter)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $dokter->nama }}</td>
                <td>{{ $dokter->email }}</td>
                <td>{{ $dokter->no_ktp ?? '-' }}</td>
                <td>{{ $dokter->no_hp ?? '-' }}</td>
                <td>{{ $dokter->alamat ?? '-' }}</td>
                <td>{{ $dokter->poli->nama_poli ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>