<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Unit;
use PDF;

class StockController extends Controller
{
    // Halaman utama stok
    public function index(Request $request)
    {
        $nama = $request->nama;
        $from = $request->from;
        $to = $request->to;

        $products = Product::with('unit')
            ->when($nama, fn($q) => $q->where('nama_barang', 'like', "%$nama%"))
            ->get()
            ->map(function ($product) use ($from, $to) {
                $stockAwal = $product->stockIns()->where('is_awal', true)->sum('quantity');
                $masuk = $product->stockIns()->where('is_awal', false)
                    ->when($from, fn($q) => $q->whereDate('tanggal', '>=', $from))
                    ->when($to, fn($q) => $q->whereDate('tanggal', '<=', $to))
                    ->sum('quantity');
                $keluar = $product->stockOuts()
                    ->when($from, fn($q) => $q->whereDate('tanggal', '>=', $from))
                    ->when($to, fn($q) => $q->whereDate('tanggal', '<=', $to))
                    ->sum('quantity');

                return [
                    'kode_barang' => $product->kode_barang,
                    'nama_barang' => $product->nama_barang,
                    'merk' => $product->merk,
                    'satuan' => $product->unit->nama,
                    'stock_awal' => $stockAwal,
                    'masuk' => $masuk,
                    'keluar' => $keluar,
                    'stock_akhir' => $stockAwal + $masuk - $keluar,
                ];
            });

        return view('stok.index', compact('products', 'nama', 'from', 'to'));
    }

    public function exportStock(Request $request)
    {
        $nama = $request->nama;
        $from = $request->from;
        $to = $request->to;

        $products = Product::with('unit')
            ->when($nama, fn($q) => $q->where('nama_barang', 'like', "%$nama%"))
            ->get()
            ->map(function ($product) use ($from, $to) {
                $stockAwal = $product->stockIns()->where('is_awal', true)->sum('quantity');
                $masuk = $product->stockIns()->where('is_awal', false)
                    ->when($from, fn($q) => $q->whereDate('tanggal', '>=', $from))
                    ->when($to, fn($q) => $q->whereDate('tanggal', '<=', $to))
                    ->sum('quantity');
                $keluar = $product->stockOuts()
                    ->when($from, fn($q) => $q->whereDate('tanggal', '>=', $from))
                    ->when($to, fn($q) => $q->whereDate('tanggal', '<=', $to))
                    ->sum('quantity');

                return [
                    'kode_barang' => $product->kode_barang,
                    'nama_barang' => $product->nama_barang,
                    'merk' => $product->merk,
                    'satuan' => $product->unit->nama,
                    'stock_awal' => $stockAwal,
                    'masuk' => $masuk,
                    'keluar' => $keluar,
                    'stock_akhir' => $stockAwal + $masuk - $keluar,
                ];
            });

        $pdf = PDF::loadView('stok.pdf', compact('products', 'from', 'to', 'nama'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('laporan_stok_barang.pdf');
    }

    // Barang Masuk
    public function stockIn(Request $request)
    {
        $nama = $request->nama;
        $from = $request->from;
        $to = $request->to;

        $stockIns = StockIn::with('product.unit')
            ->where('is_awal', false)
            ->when($nama, fn($q) => $q->whereHas('product', fn($q2) => $q2->where('nama_barang', 'like', "%$nama%")))
            ->when($from, fn($q) => $q->whereDate('tanggal', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('tanggal', '<=', $to))
            ->orderBy('tanggal', 'desc')
            ->get();

        $products = Product::with('unit')->get();
        $units = Unit::all();

        return view('stock-in.index', compact('stockIns', 'products', 'units', 'from', 'to', 'nama'));
    }

    public function storeStockIn(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'quantity' => 'required|numeric|min:1',
            'is_awal' => 'required|boolean',
        ]);

        if ($request->is_awal) {
            $request->validate([
                'kode_barang' => 'required|unique:products,kode_barang',
                'nama_barang' => 'required',
                'artikel' => 'nullable',
                'merk' => 'nullable',
                'unit_id' => 'required|exists:units,id',
            ]);

            $product = Product::create([
                'kode_barang' => $request->kode_barang,
                'nama_barang' => $request->nama_barang,
                'artikel' => $request->artikel,
                'merk' => $request->merk,
                'unit_id' => $request->unit_id,
            ]);
        } else {
            $request->validate([
                'product_id' => 'required|exists:products,id',
            ]);
            $product = Product::findOrFail($request->product_id);
        }

        StockIn::create([
            'tanggal' => $request->tanggal,
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'is_awal' => $request->is_awal,
        ]);

        return back()->with('success', 'Data berhasil disimpan.');
    }

    public function exportStockIn(Request $request)
    {
        $nama = $request->nama;
        $from = $request->from;
        $to = $request->to;

        $stockIns = StockIn::with('product.unit')
            ->where('is_awal', false)
            ->when($nama, fn($q) => $q->whereHas('product', fn($q2) => $q2->where('nama_barang', 'like', "%$nama%")))
            ->when($from, fn($q) => $q->whereDate('tanggal', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('tanggal', '<=', $to))
            ->orderBy('tanggal', 'desc')
            ->get();

        $pdf = PDF::loadView('stock-in.pdf', compact('stockIns', 'from', 'to', 'nama'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('laporan_barang_masuk.pdf');
    }

    // Barang Keluar
    public function stockOut(Request $request)
    {
        $nama = $request->nama;
        $artikel = $request->artikel;
        $from = $request->from;
        $to = $request->to;

        $stockOuts = StockOut::with('product.unit')
            ->when($nama, fn($q) => $q->whereHas('product', fn($q2) => $q2->where('nama_barang', 'like', "%$nama%")))
            ->when($artikel, fn($q) => $q->where('artikel', 'like', "%$artikel%"))
            ->when($from, fn($q) => $q->whereDate('tanggal', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('tanggal', '<=', $to))
            ->orderBy('tanggal', 'desc')
            ->get();

        $products = Product::with('unit')->get();

        return view('stock-out.index', compact('stockOuts', 'products', 'from', 'to', 'nama', 'artikel'));
    }

    public function storeStockOut(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'quantity' => 'required|numeric|min:1',
            'product_id' => 'required|exists:products,id',
            'artikel' => 'nullable|string|max:255',
        ]);

        StockOut::create([
            'tanggal' => $request->tanggal,
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'artikel' => $request->artikel,
        ]);

        return back()->with('success', 'Data berhasil disimpan.');
    }

    public function exportStockOut(Request $request)
    {
        $nama = $request->nama;
        $artikel = $request->artikel;
        $from = $request->from;
        $to = $request->to;

        $stockOuts = StockOut::with('product.unit')
            ->when($nama, fn($q) => $q->whereHas('product', fn($q2) => $q2->where('nama_barang', 'like', "%$nama%")))
            ->when($artikel, fn($q) => $q->where('artikel', 'like', "%$artikel%"))
            ->when($from, fn($q) => $q->whereDate('tanggal', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('tanggal', '<=', $to))
            ->orderBy('tanggal', 'desc')
            ->get();

        $pdf = PDF::loadView('stock-out.pdf', compact('stockOuts', 'from', 'to', 'nama', 'artikel'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('laporan_barang_keluar.pdf');
    }
}
