<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Obat</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #222; }
        h2 { text-align: center; margin-bottom: 4px; }
        .sub { text-align: center; color: #666; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
        th { background: #e5e7eb; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h2>Data Obat</h2>
    <div class="sub">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Kemasan</th>
                <th class="right">Harga</th>
                <th class="right">Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse($obats as $i => $obat)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $obat->nama_obat }}</td>
                <td>{{ $obat->kemasan ?? '-' }}</td>
                <td class="right">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                <td class="right">{{ $obat->stok }}</td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>