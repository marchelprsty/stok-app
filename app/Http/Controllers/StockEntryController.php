<?php

namespace App\Http\Controllers;

use App\Models\StockEntry;
use App\Models\Item;
use Illuminate\Http\Request;

class StockEntryController extends Controller
{
    // Menampilkan daftar barang masuk
    public function index()
    {
        $entries = StockEntry::with('item.brand', 'item.unit')->orderByDesc('date')->get();
        return view('stock_entries.index', compact('entries'));
    }

    // Menampilkan form barang masuk
    public function create()
    {
        $items = Item::with('brand', 'unit')->get();
        return view('stock_entries.create', compact('items'));
    }

    // Menyimpan barang masuk
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'date' => 'required|date',
            'quantity' => 'required|numeric|min:1',
        ]);

        StockEntry::create([
            'item_id' => $request->item_id,
            'date' => $request->date,
            'quantity' => $request->quantity,
            'type' => 'masuk', // Tambahkan kolom type jika dibedakan
        ]);

        return redirect()->route('stock_entries.index')->with('success', 'Barang masuk berhasil ditambahkan.');
    }

    // Menampilkan form input stok lama
    public function createInitial()
    {
        $items = Item::with('brand', 'unit')->get();
        return view('stock_entries.initial', compact('items'));
    }

    // Menyimpan stok lama
    public function storeInitial(Request $request)
    {
        $request->validate([
            'initial_stocks' => 'required|array',
            'initial_stocks.*.item_id' => 'required|exists:items,id',
            'initial_stocks.*.stock' => 'required|numeric|min:0',
        ]);

        foreach ($request->initial_stocks as $stockData) {
            $item = Item::find($stockData['item_id']);
            $item->initial_stock = $stockData['stock'];
            $item->save();
        }

        return redirect()->route('stock_entries.index')->with('success', 'Stok awal berhasil disimpan.');
    }
}
