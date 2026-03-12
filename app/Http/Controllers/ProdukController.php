<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
{
    // Mengambil semua data produk
    $produk = Produk::all(); 

    // Pastikan 'produk' ada di dalam compact()
    return view('produk.index', compact('produk'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
return view('produk.create');
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{

$file = $request->file('foto')->store('produk','public');

Produk::create([

'nama_produk' => $request->nama_produk,
'deskripsi' => $request->deskripsi,
'foto' => $file

]);

return redirect('/produk');

}

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Mencari produk berdasarkan ID
        $produk = Produk::findOrFail($id); 

        // Mengirim data ke file view detail.blade.php
        return view('detail', compact('produk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $produk = Produk::find($id);
    return view('produk.edit', compact('produk'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $produk = Produk::find($id);

    if($request->file('foto')){
        $file = $request->file('foto')->store('produk','public');
    } else {
        $file = $produk->foto;
    }

    $produk->update([
        'nama_produk' => $request->nama_produk,
        'deskripsi' => $request->deskripsi,
        'foto' => $file
    ]);

    return redirect('/produk');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $produk = \App\Models\Produk::findOrFail($id);
    $produk->delete();

    return redirect()->back()->with('success', 'Produk berhasil dihapus!');
}
}
