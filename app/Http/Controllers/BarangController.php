<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangs = barang::all();
        return view('barangs.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barangs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'=> 'required|string',
            'stock'=> 'required|integer',
            'harga'=> 'required|numeric',
            'exp_date'=> 'required|date',
        ]);
        Barang::create($request->all());

        return redirect()->route('barangs.index')
        ->with('succes','mantappp diks');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
    return view('barangs.edit', compact('barang')); // Kirim ke view
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, barang $Barang)
    {
        $request->validate([
            'nama'=> 'required|string',
            'stock'=> 'required|integer',
            'harga'=> 'required|numeric',
            'exp_date'=> 'required|date',
        ]);
        $Barang->update($request->all());

        return redirect()->route('barangs.index')
        ->with('succes','mantappp diks');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function export()
    {
        return Excel::download(new BarangsExport, 'daftar-barang.xlsx');
    }
}
