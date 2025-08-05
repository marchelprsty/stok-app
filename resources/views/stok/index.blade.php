@extends('layouts.app')

@section('title', 'Data Stok Gudang')

@section('content')

    <form class="row g-3 mb-4" method="GET">
        <div class="col-md-3">
            <label>Nama Barang</label>
            <input type="text" name="nama" class="form-control" value="{{ request('nama') }}">
        </div>
        <div class="col-md-3">
            <label>Dari Tanggal</label>
            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>
        <div class="col-md-3">
            <label>Sampai Tanggal</label>
            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary me-2">Filter</button>
            <a href="{{ route('stok.export', request()->all()) }}" class="btn btn-danger">Export PDF</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
        <tr>
            <th style="width: 100px;">Kode</th>
            <th style="width: 220px;">Nama Barang</th>
            <th style="width: 120px;">Merk</th>
            <th style="width: 80px;">Satuan</th>
            <th style="width: 90px;">Stok Awal</th>
            <th style="width: 90px;">Masuk</th>
            <th style="width: 90px;">Keluar</th>
            <th style="width: 90px;">Stok Akhir</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
        <tr>
            <td>{{ $product['kode_barang'] }}</td>
            <td>{{ $product['nama_barang'] }}</td>
            <td>{{ $product['merk'] }}</td>
            <td>{{ $product['satuan'] }}</td>
            <td class="text-end">{{ $product['stock_awal'] }}</td>
            <td class="text-end">{{ $product['masuk'] }}</td>
            <td class="text-end">{{ $product['keluar'] }}</td>
            <td class="text-end">{{ $product['stock_akhir'] }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center">Tidak ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>

    </div>

@endsection
