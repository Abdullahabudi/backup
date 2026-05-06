<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{

    public function index()
    {
        $items = Item::latest()->get();
        return view('items', compact('items'));
    }


    public function create()
    {
        return view('create');
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_barang' => 'required',
            'kode_barang' => 'required|unique:items',
            'stok_barang' => 'required|numeric',
            'harga_barang' => 'required|numeric',
        ]);

        Item::create($validatedData);
        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Item $item)
    {
        return view('edit', compact('item'));
    }


    public function update(Request $request, Item $item)
    {
        $validatedData = $request->validate([
            'nama_barang' => 'required',
            'kode_barang' => 'required|unique:items,kode_barang,' . $item->id,
            'stok_barang' => 'required|numeric',
            'harga_barang' => 'required|numeric',
        ]);

        $item->update($validatedData);
        return redirect()->route('items.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus.');
    }
}