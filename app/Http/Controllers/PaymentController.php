<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\Keranjang;
use App\Models\Produk;

class PaymentController extends Controller
{
    // Tampilkan form pembayaran
    public function index()
    {
        if (!session()->has('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $metode_list = ['Transfer Bank', 'E-Wallet', 'Kartu Kredit'];

        // Cek jenis checkout
        if (session('direct_checkout')) {
            // Direct checkout dari detail produk
            $produk = session('direct_checkout_produk');
            $quantity = session('direct_checkout_quantity', 1);
            $total_keranjang = session('direct_checkout_total', $produk->harga);

            $items = collect([
                (object)[
                    'produk' => $produk,
                    'quantity' => $quantity,
                    'subtotal' => $total_keranjang
                ]
            ]);

            $checkout_type = 'direct';
        } else {
            // Checkout dari keranjang
            $selectedItems = session('selected_checkout_items', []);

            if (empty($selectedItems)) {
                return redirect()->route('keranjang.index')->with('error', 'Tidak ada item yang dipilih untuk checkout.');
            }

            $items = Keranjang::with('produk')
                ->whereIn('id', $selectedItems)
                ->where('user_id', session('user_id'))
                ->get();

            if ($items->isEmpty()) {
                return redirect()->route('keranjang.index')->with('error', 'Item yang dipilih tidak ditemukan.');
            }

            $total_keranjang = $items->sum('subtotal');
            $checkout_type = 'cart';
        }

        return view('pembayaran', [
            'metode_list' => $metode_list,
            'total_keranjang' => $total_keranjang,
            'items' => $items, // GANTI $keranjang_list MENJADI $items
            'checkout_type' => $checkout_type
        ]);
    }

    // Checkout dari keranjang
    public function checkoutFromCart(Request $request)
    {
        $request->validate([
            'selected_items' => 'required|array|min:1',
            'selected_items.*' => 'exists:keranjangs,id'
        ]);

        // Hapus session direct checkout jika ada
        session()->forget([
            'direct_checkout',
            'direct_checkout_produk_id',
            'direct_checkout_quantity',
            'direct_checkout_total',
            'direct_checkout_produk'
        ]);

        // Simpan selected items ke session
        session(['selected_checkout_items' => $request->selected_items]);

        return redirect()->route('form.pembayaran');
    }

    // Simpan pembayaran
    public function simpan(Request $request)
    {
        $request->validate([
            'nama_pengguna' => 'required',
            'metode_pembayaran' => 'required',
            'total_pembayaran' => 'required|numeric'
        ]);

        $bukti_pembayaran = $request->file('bukti_pembayaran')
            ? $request->file('bukti_pembayaran')->getClientOriginalName()
            : null;

        // Buat record pembayaran
        $pembayaran = Pembayaran::create([
            'user_id' => session('user_id'),
            'nama_pengguna' => $request->nama_pengguna,
            'metode_pembayaran' => $request->metode_pembayaran,
            'total_pembayaran' => $request->total_pembayaran,
            'status' => 'menunggu',
            'bukti_pembayaran' => $bukti_pembayaran,
        ]);

        // Proses berdasarkan jenis checkout
        if (session('direct_checkout')) {
            // Direct checkout - kurangi stok produk
            $produk = Produk::find(session('direct_checkout_produk_id'));
            if ($produk) {
                $produk->stok -= session('direct_checkout_quantity', 1);
                $produk->save();
            }

            // Hapus session direct checkout
            session()->forget([
                'direct_checkout',
                'direct_checkout_produk_id',
                'direct_checkout_quantity',
                'direct_checkout_total',
                'direct_checkout_produk'
            ]);
        } else {
            // Checkout dari keranjang - hapus item & kurangi stok
            $selectedItems = session('selected_checkout_items', []);
            $keranjangItems = Keranjang::with('produk')
                ->whereIn('id', $selectedItems)
                ->where('user_id', session('user_id'))
                ->get();

            foreach ($keranjangItems as $item) {
                // Kurangi stok produk
                $item->produk->stok -= $item->quantity;
                $item->produk->save();
            }

            // Hapus dari keranjang
            Keranjang::whereIn('id', $selectedItems)
                ->where('user_id', session('user_id'))
                ->delete();

            session()->forget('selected_checkout_items');
        }

        return view('pembayaran_berhasil', ['pembayaran' => $pembayaran]);
    }

    // Riwayat pembayaran
    public function riwayat()
    {
        $pembayaran_list = Pembayaran::where('user_id', session('user_id'))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('riwayat_pembayaran', ['pembayaran_list' => $pembayaran_list]);
    }

    public function ubahStatus(Request $request, $id)
    {
        if (session('user_role') !== 'admin_user') {
            return redirect()->back()->with('error', 'Akses ditolak. Hanya admin user yang dapat mengubah status.');
        }

        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,dibatalkan'
        ]);

        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->status = $request->status;
        $pembayaran->save();

        return redirect()->route('riwayat.pembayaran')->with('success', 'Status pembayaran berhasil diubah.');
    }
}
