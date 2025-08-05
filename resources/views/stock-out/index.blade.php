@extends('layouts.app')

@section('title', 'Barang Keluar')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">📦 Data Barang Keluar</h4>

    {{-- Filter --}}
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-3">
            <input type="text" name="nama" class="form-control" placeholder="Nama barang..." value="{{ request('nama') }}">
        </div>
        <div class="col-md-3">
            <input type="text" name="artikel" class="form-control" placeholder="Artikel..." value="{{ request('artikel') }}">
        </div>
        <div class="col-md-2">
            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>
        <div class="col-md-2">
            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>
        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-primary">🔍</button>
        </div>
        <div class="col-md-1 d-grid">
            <a href="{{ route('stock-out.export', request()->query()) }}" class="btn btn-danger" target="_blank">📄</a>
        </div>
    </form>

    {{-- Tabel --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Artikel</th> {{-- ✅ Kolom artikel --}}
                    <th>Merk</th>
                    <th>Satuan</th>
                    <th>Jumlah Keluar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stockOuts as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $item->product->kode_barang }}</td>
                        <td>{{ $item->product->nama_barang }}</td>
                        {{-- ✅ Artikel: pakai dari stockOut jika ada, fallback ke relasi product --}}
                        <td>{{ $item->artikel ?? $item->product->artikel ?? '-' }}</td>
                        <td>{{ $item->product->merk ?? '-' }}</td>
                        <td>{{ $item->product->unit->nama ?? '-' }}</td>
                        <td>{{ $item->quantity }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Form Tambah --}}
    <hr class="my-4">
    <h5>➕ Tambah Barang Keluar</h5>
    <form action="{{ route('stock-out.store') }}" method="POST" class="row g-3">
        @csrf
        <div class="col-md-2">
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', now()->toDateString()) }}">
        </div>
        <div class="col-md-4">
            <select name="product_id" class="form-select">
                <option value="">-- Pilih Barang --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>
                        {{ $product->nama_barang }} ({{ $product->kode_barang }}) - {{ $product->artikel }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
    <input type="text" name="artikel" class="form-control" placeholder="Artikel (opsional)" value="{{ old('artikel') }}">
</div>

        <div class="col-md-2">
            <input type="number" name="quantity" class="form-control" placeholder="Jumlah" min="1" value="{{ old('quantity') }}">
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-success">💾 Simpan</button>
        </div>
    </form>
</div>
@endsection
