<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Keluar</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px 8px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
        h2, p {
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body>
    <h2>Laporan Barang Keluar</h2>
    <p>Periode:
        {{ $from ? \Carbon\Carbon::parse($from)->format('d/m/Y') : 'Awal' }}
        - {{ $to ? \Carbon\Carbon::parse($to)->format('d/m/Y') : 'Sekarang' }}
    </p>

    @if($nama)
        <p>Filter Nama Barang: <strong>{{ $nama }}</strong></p>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Artikel</th> {{-- ✅ Tambahan --}}
                <th>Merk</th>
                <th>Satuan</th>
                <th>Jumlah Keluar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockOuts as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $item->product->kode_barang }}</td>
                <td>{{ $item->product->nama_barang }}</td>
                <td>{{ $item->product->artikel }}</td> {{-- ✅ Tambahan --}}
                <td>{{ $item->product->merk }}</td>
                <td>{{ $item->product->unit->nama }}</td>
                <td>{{ $item->quantity }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
