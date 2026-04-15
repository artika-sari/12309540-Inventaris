<?php

namespace App\Http\Controllers;

use App\Exports\ItemsExport;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ItemController extends Controller
{
    public function index()
    {
        $semua_item = Item::with(['category', 'lendings'])->get();
        return view('admin.item.index', compact('semua_item'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.item.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required',
            'nama' => 'required',
            'total' => 'required|integer'
        ]);

        Item::create([
            'kategori' => $request->kategori,
            'nama' => $request->nama,
            'total' => $request->total,
            'repair' => 0,
            'lending' => 0,
        ]);

        return redirect()->route('admin.item.index')
            ->with('success', 'Item berhasil ditambahkan');
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        $categories = Category::all();
        return view('admin.item.edit', compact('item', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'total' => 'required',
            'new_broke_item' => 'nullable|integer|min:0'
        ]);

        $item = Item::findOrFail($id);

        $item->update([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'total' => $request->total,
        ]);

        if ($request->new_broke_item > 0) {
            $item->increment('repair', $request->new_broke_item);
        }

        return redirect()->route('admin.item.index')
            ->with('success', 'Item berhasil diupdate');
    }

    public function lendings($id)
    {
        $item = Item::findOrFail($id);
        $item->load(['lendings.user']);

        return view('admin.item.lendings', compact('item'));
    }

    public function export()
    {
        return Excel::download(new ItemsExport, 'data-inventory-barang.xlsx');
    }
}
