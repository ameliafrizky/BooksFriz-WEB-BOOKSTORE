<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar pesanan masuk dengan filter status dan pencarian invoice/nama/telepon.
     */
    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = trim($request->get('q', ''));

        $query = Order::with('user');

        // Filter Status Pesanan
        if (!empty($status)) {
            $query->where('order_status', $status);
        }

        // Pencarian Kata Kunci
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('recipient_name', 'like', "%{$search}%")
                  ->orWhere('recipient_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->orderBy('id', 'desc')->paginate(15);

        return view('admin.orders.index', compact('orders', 'status', 'search'));
    }

    /**
     * Menampilkan halaman detail spesifik pesanan.
     */
    public function show($id)
    {
        $order = Order::with(['user', 'items.book'])->findOrFail($id);
        $isCompleted = ($order->order_status === 'Selesai');

        return view('admin.orders.show', compact('order', 'isCompleted'));
    }

    /**
     * Memperbarui status pesanan & status pembayaran secara tersinkronisasi.
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        // Jika pesanan sudah Selesai, kunci status secara permanen
        if ($order->order_status === 'Selesai') {
            return back()->with('warning', 'Pesanan ini sudah berstatus "Selesai" dan tidak dapat diubah lagi.');
        }

        $validated = $request->validate([
            'payment_status' => 'required|in:Menunggu Pembayaran,Sudah Dibayar (Menunggu Verifikasi),Lunas,Dibatalkan',
            'order_status'   => 'required|in:Menunggu Konfirmasi,Sedang Diproses,Sedang Dikirim,Selesai,Dibatalkan',
        ]);

        $oldOrderStatus = $order->order_status;
        $newOrderStatus = $validated['order_status'];
        $newPaymentStatus = $validated['payment_status'];

        // Fitur Smart Auto-Sync & Validasi Bukti Pembayaran:
        // 1. Jika pesanan dibatalkan (atau pembayaran dibatalkan), keduanya menjadi "Dibatalkan"
        if ($newOrderStatus === 'Dibatalkan' || $newPaymentStatus === 'Dibatalkan') {
            $newOrderStatus = 'Dibatalkan';
            $newPaymentStatus = 'Dibatalkan';
        }
        // 2. Pesanan hanya boleh dikirim/diselesaikan jika pembayaran sudah divalidasi Lunas
        elseif (in_array($newOrderStatus, ['Sedang Dikirim', 'Selesai']) && $newPaymentStatus !== 'Lunas') {
            return back()->with('warning', 'Pesanan belum dapat diubah ke "' . $newOrderStatus . '" sebelum bukti pembayaran divalidasi dan berstatus Lunas.');
        }

        try {
            // Gunakan Transaction untuk menjamin perubahan status & manajemen stok berjalan aman
            DB::transaction(function () use ($order, $newPaymentStatus, $oldOrderStatus, $newOrderStatus) {
                
                // Kasus A: Jika pesanan dibatalkan, kembalikan stok buku ke katalog
                if ($newOrderStatus === 'Dibatalkan' && $oldOrderStatus !== 'Dibatalkan') {
                    foreach ($order->items as $item) {
                        if ($item->book_id) {
                            Book::where('id', $item->book_id)->increment('stock', $item->quantity);
                        }
                    }
                }

                // Kasus B: Jika pesanan sebelumnya batal lalu diaktifkan kembali, kurangi kembali stoknya jika cukup
                if ($oldOrderStatus === 'Dibatalkan' && $newOrderStatus !== 'Dibatalkan') {
                    foreach ($order->items as $item) {
                        if ($item->book_id) {
                            $book = Book::where('id', $item->book_id)->lockForUpdate()->first();
                            if ($book) {
                                if ($book->stock < $item->quantity) {
                                    throw new \Exception("Stok buku '{$book->title}' tidak mencukupi untuk mengaktifkan kembali pesanan ini.");
                                }
                                $book->decrement('stock', $item->quantity);
                            }
                        }
                    }
                }

                // Simpan pembaruan status ke database
                $order->update([
                    'payment_status'           => $newPaymentStatus,
                    'order_status'             => $newOrderStatus,
                    'payment_verified_at'      => $newPaymentStatus === 'Lunas' ? ($order->payment_verified_at ?? now()) : null,
                    'payment_rejection_reason' => $newPaymentStatus === 'Lunas' ? null : $order->payment_rejection_reason,
                ]);
            });

            return back()->with('success', 'Status pesanan #' . $order->order_number . ' berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('danger', $e->getMessage());
        }
    }

    /**
     * Menyetujui bukti pembayaran pelanggan -> Lunas & Sedang Diproses.
     */
    public function approvePayment($id)
    {
        $order = Order::findOrFail($id);

        if (in_array($order->order_status, ['Selesai', 'Dibatalkan'])) {
            return back()->with('warning', 'Pesanan berstatus "' . $order->order_status . '" tidak dapat divalidasi lagi.');
        }

        if (empty($order->payment_proof)) {
            return back()->with('warning', 'Pesanan ini belum memiliki file bukti pembayaran.');
        }

        $order->update([
            'payment_status'           => 'Lunas',
            'payment_verified_at'      => now(),
            'payment_rejection_reason' => null,
            'order_status'             => $order->order_status === 'Menunggu Konfirmasi' ? 'Sedang Diproses' : $order->order_status,
        ]);

        return back()->with('success', 'Bukti pembayaran #' . $order->order_number . ' disetujui! Status pembayaran kini Lunas.');
    }

    /**
     * Menolak bukti pembayaran yang tidak valid/buram -> Meminta pelanggan unggah ulang.
     */
    public function rejectPayment(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if (in_array($order->order_status, ['Selesai', 'Dibatalkan']) || $order->payment_status === 'Lunas') {
            return back()->with('warning', 'Pembayaran untuk pesanan ini tidak dapat ditolak.');
        }

        $validated = $request->validate([
            'payment_rejection_reason' => 'required|string|max:500',
        ], [
            'payment_rejection_reason.required' => 'Alasan penolakan bukti pembayaran wajib diisi.',
        ]);

        $order->update([
            'payment_status'           => 'Menunggu Pembayaran',
            'order_status'             => 'Menunggu Konfirmasi',
            'payment_verified_at'      => null,
            'payment_rejection_reason' => trim($validated['payment_rejection_reason']),
        ]);

        return back()->with('info', 'Bukti pembayaran #' . $order->order_number . ' ditolak. Pelanggan diminta mengunggah ulang bukti transfer.');
    }
}
