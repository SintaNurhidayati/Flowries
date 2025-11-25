<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function create($pembayaran_id)
    {
        // Ambil pembayaran yang sudah selesai
        $pembayaran = Pembayaran::with('produk')
            ->where('id', $pembayaran_id)
            ->where('status', 'menunggu')
            ->first();

        if (!$pembayaran) {
            return redirect()->route('riwayat.pembayaran')
                ->with('error', 'Pembayaran tidak ditemukan atau belum selesai.');
        }

        // Cek jika ulasan sudah dibuat sebelumnya
        if (Ulasan::where('pembayaran_id', $pembayaran_id)->exists()) {
            return redirect()->route('riwayat.pembayaran')
                ->with('error', 'Anda sudah memberikan ulasan.');
        }

        return view('ulasan.create', compact('pembayaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pembayaran_id' => 'required|exists:pembayaran,id',
            'produk_id' => 'required|exists:produk,id',
            'rating' => 'required|integer|between:1,5',
            'komentar' => 'nullable|string|max:1000'
        ]);

        // Cegah duplikasi
        if (Ulasan::where('pembayaran_id', $request->pembayaran_id)->exists()) {
            return back()->with('error', 'Ulasan sudah pernah dibuat.');
        }

        Ulasan::create([
            'pembayaran_id' => $request->pembayaran_id,
            'produk_id' => $request->produk_id,
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'komentar' => $request->komentar
        ]);

        return redirect()->route('ulasan.my-reviews')
            ->with('success', 'Terima kasih! Ulasan kamu berhasil ditambahkan.');
    }

    public function myReviews()
    {
        $reviews = Ulasan::where('user_id', auth()->id())
            ->with('produk')
            ->latest()
            ->get();

        return view('ulasan.my-reviews', compact('reviews'));
    }

    public function destroy($id)
    {
        $review = Ulasan::where('user_id', auth()->id())->findOrFail($id);
        $review->delete();

        return redirect()->back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
