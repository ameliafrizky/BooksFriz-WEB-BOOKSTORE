<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar seluruh riwayat pesanan milik pelanggan yang sedang login.
     */
    public function index()
    {
        // Ambil hanya pesanan milik user yang sedang aktif (Auth::id())
        // Menggunakan eager loading with('items') agar query database hemat dan cepat
        $orders = Order::where('user_id', Auth::id())
            ->with('items')
            ->orderBy('id', 'desc')
            ->get();

        return view('orders.index', compact('orders'));
    }

    /**
     * Menampilkan rincian spesifik satu pesanan pelanggan.
     */
    public function show($id)
    {
        // Pastikan hanya pemilik pesanan yang bisa membuka nota pesanan ini (where user_id = Auth::id())
        $order = Order::where('user_id', Auth::id())
            ->with(['items.book'])
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    /**
     * Halaman ucapan sukses / konfirmasi sesaat setelah checkout berhasil dibuat.
     */
    public function success($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with('items.book')
            ->findOrFail($id);

        return view('orders.success', compact('order'));
    }

    /**
     * Unggah atau unggah ulang bukti pembayaran oleh pemilik pesanan.
     */
    public function uploadProof(Request $request, $id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if (in_array($order->order_status, ['Selesai', 'Dibatalkan']) || $order->payment_status === 'Lunas') {
            return back()->with('warning', 'Bukti pembayaran tidak dapat diubah karena status pesanan sudah ' . $order->payment_status . '.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'payment_proof.required' => 'Silakan pilih file gambar bukti pembayaran terlebih dahulu.',
            'payment_proof.image'    => 'File bukti pembayaran harus berupa gambar yang valid.',
            'payment_proof.mimes'    => 'Format bukti pembayaran harus JPG, JPEG, PNG, atau WEBP.',
            'payment_proof.max'      => 'Ukuran file bukti pembayaran maksimal 2 MB.',
        ]);

        $oldProof = $order->payment_proof;
        $newProof = Order::storePaymentProof($request->file('payment_proof'));

        $order->update([
            'payment_proof'            => $newProof,
            'payment_status'           => 'Sudah Dibayar (Menunggu Verifikasi)',
            'payment_verified_at'      => null,
            'payment_rejection_reason' => null,
            'order_status'             => 'Menunggu Konfirmasi',
        ]);

        if ($oldProof && $oldProof !== $newProof) {
            Order::deletePaymentProofFile($oldProof);
        }

        return back()->with('success', 'Bukti pembayaran berhasil diunggah dan sedang menunggu verifikasi Admin.');
    }
}
