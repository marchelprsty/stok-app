<?php

namespace App\Http\Controllers;

use App\Models\StockExit;
use App\Models\Item;
use Illuminate\Http\Request;

class StockExitController extends Controller
{
    public function index()
    {
        $stockExits = StockExit::with('item')->orderBy('date', 'desc')->get();
        return view('stock_exits.index', compact('stockExits'));
    }

    public function create()
    {
        $items = Item::all();
        return view('stock_exits.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
        ]);

        // Update stok item
        $item = Item::find($request->item_id);
        if ($item->stock < $request->quantity) {
            return back()->withErrors(['quantity' => 'Stok tidak mencukupi']);
        }

        // Catat barang keluar
        StockExit::create([
            'item_id' => $request->item_id,
            'quantity' => $request->quantity,
            'date' => $request->date,
        ]);

        // Kurangi stok
        $item->stock -= $request->quantity;
        $item->save();

        return redirect()->route('stock_exits.index')->with('success', 'Barang keluar berhasil dicatat');
    }
}
