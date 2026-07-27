<?php

namespace App\Http\Controllers;
use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $items = Stock::all();
        return view('dashboard',compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'nullable',
            'merek' => 'nullable',
            'tipe'   => 'nullable',
            'jumlah' => 'nullable',
            'date'   => 'nullable',
        ]);

        Stock::create([
            'nama'    => $request->nama,
            'merek'   => $request->merek,
            'tipe'    => $request->tipe,
            'jumlah'  => $request->jumlah,
            'date'    => $request->date,
        ]);

        return redirect()
        ->route('dashboard')
        ->with('success', 'Data berhasil disimpan.');
    }

    public function edit($id)
    {
        $item = Stock::findOrFail($id);
        return view('edit',compact('item'));

    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'   => 'nullable',
            'merek'   => 'nullable',
            'tipe' => 'nullable',
            'jumlah'   => 'nullable',
            'date'    => 'nullable',
        ]);

        $item = Stock::findOrFail($id);

        $item->update([
            'nama'    => $request->nama,
            'merek'   => $request->merek,
            'tipe'    => $request->tipe,
            'jumlah'  => $request->jumlah,
            'date'    => $request->date,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = Stock::findOrFail($id);

        $item->delete();

        return redirect()->route('dashboard')->with('success', 'Data berhasil dihapus.');
    }
}
