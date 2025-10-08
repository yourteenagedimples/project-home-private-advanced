<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LuasController extends Controller
{

    public function index()
    {
        return view('luas.index');
    }

    public function hitung(Request $request)
    {
        $request->validate([
            'bangun' => 'required',
        ]);
        $hasil = null;
        $bangun = $request->bangun;
        
        switch ($bangun) {
            case 'persegi_panjang':
                $request->validate([
                    'panjang'=> 'required|numeric',
                    'lebar'=> 'required|numeric',
                ]);
                $hasil = $request->panjang * $request->lebar;
                break;

            case 'segitiga':
                $request->validate([
                    'alas'=> 'required|numeric',
                    'tinggi'=> 'required|numeric',
                ]);
                $hasil = 0.5* $request->alas *$request->tinggi;
                break;

            case 'lingkaran':
                $request->validate([
                    'jari'=> 'required|numeric',
                ]);
                $hasil = 3.14 *pow($request->jari,2);
                break;
        }
        return view('luas.index', compact('hasil', 'bangun'));
    }
    

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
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
