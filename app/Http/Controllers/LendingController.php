<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Lending;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LendingsExport;

class LendingController extends Controller
{
    public function index()
    {
        $lendings = Lending::with(['item', 'user'])
            ->latest()
            ->get();

        return view('lending.index', compact('lendings'));
    }

    public function create()
    {
        $available_items = Item::where('total', '>', 0)->get();
        return view('lending.create', compact('available_items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'items' => 'required|array',
            'items.*' => 'required|exists:items,id',
            'totals' => 'required|array',
            'totals.*' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        foreach ($request->items as $key => $item_id) {

            $item = Item::findOrFail($item_id);
            $qty = $request->totals[$key];

            // ❗ cek stok cukup
            if ($item->total < $qty) {
                return back()->with('error', "Stok {$item->nama} tidak cukup");
            }

            // 🔥 kurangi stok item
            $item->decrement('total', $qty);

            // 🔥 tambah total lending di item
            $item->increment('lending', $qty);

            Lending::create([
                'name' => $request->name,
                'item_id' => $item_id,
                'total' => $qty,
                'notes' => $request->notes,
                'date' => now(),
                'user_id' => Auth::id(),
            ]);
        }

        return redirect()->route('lending.index')
            ->with('success', 'Lending berhasil dibuat');
    }

    public function return($id)
    {
        $lending = Lending::with('item')->findOrFail($id);

        $item = $lending->item;

        // 🔁 rollback stok
        $item->increment('total', $lending->total);

        // 🔁 kurangi lending
        $item->decrement('lending', $lending->total);

        $lending->update([
            'returned_at' => now()
        ]);

        return back()->with('success', 'Barang berhasil dikembalikan');
    }

    public function delete($id)
    {
        $lending = Lending::with('item')->findOrFail($id);

        $item = $lending->item;

        // kalau belum return, rollback dulu
        if (!$lending->returned_at) {
            $item->increment('total', $lending->total);
            $item->decrement('lending', $lending->total);
        }

        $lending->delete();

        return redirect()->route('lending.index')
            ->with('success', 'Data berhasil dihapus');
    }

    public function show($id)
    {
        $lending = Lending::with(['item.category', 'user'])
            ->findOrFail($id);

        return view('lending.show', compact('lending'));
    }

    public function export()
    {
        return Excel::download(new LendingsExport, 'data-lendings.xlsx');
    }
}
