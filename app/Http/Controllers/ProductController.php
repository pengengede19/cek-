<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Contracts\Service\Attribute\Required;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //tampilkan produk
        $products = \App\Models\product::all();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //menyimpan data
        $request->validate(
            [
                'nama_barang' => 'required',
                'harga' => 'required|numeric',
                'stok' =>  'required|numeric',
                'deskripsi' => 'required'
            ]
        );
        \App\Models\Product::create($request->all());
        return redirect()-> route('products.index')->with('success','barang berhasil ditambahkan');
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
        $request->validate(
            [
                'nama_barang' => 'required',
                'harga' => 'required|numeric',
                'stok' =>  'required|numeric',
                'deskripsi' => 'required'
            ]
        );
        $product =\App\Models\Product::findOrFail($id);
        $product->update($request->all());
        return redirect()->route('product.index')->with('barang berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage. 
     */
    public function destroy(string $id)
    {
        //hapur data berdasarkan id:
        $product =\App\Models\Product::findOrFail($id);
        $product->delete();
        return redirect()->route('product.index')->with('success', 'barang berhasil dihapus');
    }
}
