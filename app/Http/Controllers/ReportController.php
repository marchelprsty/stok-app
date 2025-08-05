<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['brand', 'unit', 'stockEntries', 'stockExits']);

        // Filter berdasarkan nama barang
        if ($request->filled('nama_barang')) {
            $query->where('name', 'like', '%' . $request->nama_barang . '%');
        }

        // Filter berdasarkan rentang tanggal
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $start = $request->tanggal_mulai;
            $end = $request->tanggal_selesai;

            $query->whereHas('stockEntries', function ($q) use ($start, $end) {
                $q->whereBetween('date', [$start, $end]);
            })->orWhereHas('stockExits', function ($q) use ($start, $end) {
                $q->whereBetween('date', [$start, $end]);
            });
        }

        $items = $query->get();

        return view('reports.index', compact('items'));
    }

    public function exportPdf(Request $request)
    {
        $query = Item::with(['brand', 'unit', 'stockEntries', 'stockExits']);

        if ($request->filled('nama_barang')) {
            $query->where('name', 'like', '%' . $request->nama_barang . '%');
        }

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $start = $request->tanggal_mulai;
            $end = $request->tanggal_selesai;

            $query->whereHas('stockEntries', function ($q) use ($start, $end) {
                $q->whereBetween('date', [$start, $end]);
            })->orWhereHas('stockExits', function ($q) use ($start, $end) {
                $q->whereBetween('date', [$start, $end]);
            });
        }

        $items = $query->get();

        $pdf = Pdf::loadView('reports.pdf', compact('items'));
        return $pdf->download('laporan-stok-barang.pdf');
    }
}
