<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\PesananKatalog;
use App\Models\PesananCustom;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function dashboard() {
        $produkCount = Produk::count();
        $katalogCount = PesananKatalog::count();
        $customCount = PesananCustom::count();
        return view('dashboard', compact('produkCount', 'katalogCount', 'customCount'));
    }

    public function index() {
        $produk = Produk::all();
        return view('produk.index', compact('produk'));
    }

    public function create() {
        return view('produk.create');
    }

    public function store(Request $request) {
        $data = $request->all();
        
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('produk', $filename, 'public');
            $data['gambar'] = 'produk/' . $filename;
        }
        
        Produk::create($data);
        return redirect()->route('produk.index')->with('success','Produk berhasil ditambahkan!');
    }

    public function edit($id) {
        $produk = Produk::find($id);
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id) {
        $produk = Produk::find($id);
        $data = $request->all();
        
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('produk', $filename, 'public');
            $data['gambar'] = 'produk/' . $filename;
        } else {
            // Jika tidak ada file baru, gunakan gambar lama
            unset($data['gambar']);
        }
        
        $produk->update($data);
        return redirect()->route('produk.index')->with('success','Produk berhasil diperbarui!');
    }

    public function destroy($id) {
        $produk = Produk::find($id);
        
        // Hapus gambar jika ada
        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }
        
        $produk->delete();
        return back()->with('success','Produk dihapus!');
    }
}
