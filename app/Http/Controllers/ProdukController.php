<?php

namespace App\Http\Controllers;
use App\Models\product;
use App\Models\category;
use Illuminate\http\request;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = product::all();
        return view('produk.index',compact('produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            
        ]);

        $produk = new product();
        $produk->name = $request->name;
        $produk->price = $request->price;

    }


    public function create()
    {
        $categories = category::all();
        return view('produk.create',compact('categories'));
    }

     public function edit($id){
    
        $produk= product::findOrfi;
        return view('produk.edit',compact('produk', 'categories'));
    }

     public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id'=> 'required|exists:categories,id',
        ]);

        $produk->update([
        'name' => $request->name,
        'price' => $request|price,
        'category_id'=> $request->category_id,
        ]);

        return redirect()->route('produk.index')->with('sucses','produk berhasil diperbarui');

}
}

