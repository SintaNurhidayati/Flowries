<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Ulasan;

class ProdukController extends Controller
{
    // READ - Menampilkan semua produk
    public function index()
    {
        $produk_list = Produk::all();
        $kategori_list = Produk::select('kategori')->distinct()->get();
        
        return view('produk.index', compact('produk_list', 'kategori_list'));
    }

    // READ - Menampilkan detail produk
    public function show($id)
    {
        $produk = Produk::findOrFail($id);
        
        // Ambil ulasan untuk produk ini
        $ulasan_list = Ulasan::with('user')
            ->where('produk_id', $id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        $rating_avg = $ulasan_list->avg('rating');
        $total_ulasan = Ulasan::where('produk_id', $id)->count();
        
        // Produk terkait (same category)
        $produk_terkait = Produk::where('kategori', $produk->kategori)
            ->where('id', '!=', $id)
            ->take(4)
            ->get();

        return view('produk.show', compact(
            'produk', 
            'ulasan_list', 
            'rating_avg', 
            'total_ulasan',
            'produk_terkait'
        ));
    }

    // READ - Filter by kategori
    public function byKategori($kategori)
    {
        $produk_list = Produk::where('kategori', $kategori)->get();
        $kategori_list = Produk::select('kategori')->distinct()->get();
        
        return view('produk.index', compact('produk_list', 'kategori_list'));
    }
}