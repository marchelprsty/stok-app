<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Brand;
use App\Models\Unit;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('brand', 'unit')->get();
        return view('items.index', compact('items'));
    }

    public function create()
    {
        $brands = Brand::all();
        $units = Unit::all();
        return view('items.create', compact('brands', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'brand_id' => 'required|exists:brands,id',
            'unit_id' => 'required|exists:units,id',
        ]);

        Item::create($request->all());

        return redirect()->route('items.index')->with('success', 'Item berhasil ditambahkan');
    }

    public function edit(Item $item)
    {
        $brands = Brand::all();
        $units = Unit::all();
        return view('items.edit', compact('item', 'brands', 'units'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'name' => 'required',
            'brand_id' => 'required|exists:brands,id',
            'unit_id' => 'required|exists:units,id',
        ]);

        $item->update($request->all());

        return redirect()->route('items.index')->with('success', 'Item berhasil diperbarui');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Item berhasil dihapus');
    }
}
