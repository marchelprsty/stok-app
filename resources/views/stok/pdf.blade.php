<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Barang</title>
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
    <h2>Laporan Stok Barang</h2>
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
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Merk</th>
                <th>Satuan</th>
                <th>Stok Awal</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>Stok Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item['kode_barang'] }}</td>
                <td>{{ $item['nama_barang'] }}</td>
                <td>{{ $item['merk'] }}</td>
                <td>{{ $item['satuan'] }}</td>
                <td>{{ $item['stock_awal'] }}</td>
                <td>{{ $item['masuk'] }}</td>
                <td>{{ $item['keluar'] }}</td>
                <td>{{ $item['stock_akhir'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
