<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $semua_kategori = Category::withCount('items')->get();
        return view('admin.category', compact('semua_kategori'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.create', compact('categories'));
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.edit', compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id = null)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'pj_divisi' => 'required'
        ], [
            'nama_kategori' => 'Kolom nama kategori wajib diisi.',
            'pj_divisi' => 'Pilih salah satu divisi.'
        ]);

        if ($id) {
            $category = Category::findOrFail($id);
            $category->update([
                'nama_kategori' => $request->nama_kategori,
                'pj_divisi' => $request->pj_divisi
            ]);
            $message = 'Data berhasil diperbarui!';
        } else {
            Category::create([
                'nama_kategori' => $request->nama_kategori,
                'pj_divisi' => $request->pj_divisi
            ]);
            $message = 'Data berhasil ditambahkan!';
        }

        return redirect()->route('admin.category')->with('message', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
