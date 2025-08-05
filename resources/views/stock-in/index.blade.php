@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Barang Masuk</h4>

    {{-- Filter --}}
    <form method="GET" action="{{ route('stock-in.index') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>
        <div class="col-md-3">
            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>
        <div class="col-md-4">
            <input type="text" name="nama" class="form-control" placeholder="Cari Nama Barang" value="{{ request('nama') }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    {{-- Export PDF --}}
    <div class="mb-3">
        <a href="{{ route('stock-in.export', request()->only(['from', 'to', 'nama'])) }}" class="btn btn-danger">
            Export PDF
        </a>
    </div>

    {{-- Tabel Barang Masuk --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm">
            <thead class="table-secondary">
                <tr>
                    <th>Tanggal</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Merk</th>
                    <th>Satuan</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($stockIns as $in)
                <tr>
                    <td>{{ $in->tanggal }}</td>
                    <td>{{ $in->product->kode_barang }}</td>
                    <td>{{ $in->product->nama_barang }}</td>
                    <td>{{ $in->product->merk }}</td>
                    <td>{{ $in->product->unit->nama }}</td>
                    <td>{{ $in->quantity }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Input Stok Awal --}}
    <div class="card my-4">
        <div class="card-header bg-warning text-dark">Input Stok Awal</div>
        <div class="card-body">
            <form method="POST" action="{{ route('stock-in.store') }}">
                @csrf
                <input type="hidden" name="is_awal" value="1">
                <div class="row g-3 align-items-end">
                    <div class="col-md-2">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label>Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label>Merk</label>
                        <input type="text" name="merk" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Satuan</label>
                        <select name="unit_id" class="form-select" required>
                            <option value="">-- Pilih Satuan --</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>Quantity</label>
                        <input type="number" name="quantity" class="form-control" required>
                    </div>
                    <div class="col-12 mt-3">
                        <button class="btn btn-warning">Simpan Stok Awal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Input Barang Masuk --}}
    <div class="card">
        <div class="card-header bg-success text-white">Input Barang Masuk</div>
        <div class="card-body">
            <form method="POST" action="{{ route('stock-in.store') }}">
                @csrf
                <input type="hidden" name="is_awal" value="0">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>Nama Barang</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->nama_barang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Satuan</label>
                        <select name="unit_id" class="form-select" required>
                            <option value="">-- Pilih Satuan --</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>Quantity</label>
                        <input type="number" name="quantity" class="form-control" required>
                    </div>
                    <div class="col-12 mt-3">
                        <button class="btn btn-success">Simpan Barang Masuk</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
