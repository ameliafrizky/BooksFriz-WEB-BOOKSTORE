<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $table = 'orders';
    public $timestamps = false;

    protected $fillable = [
        'order_number',
        'user_id',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'payment_method',
        'payment_proof',
        'payment_status',
        'payment_verified_at',
        'payment_rejection_reason',
        'order_status',
        'total_amount',
        'notes',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount'        => 'float',
            'payment_verified_at' => 'datetime',
            'created_at'          => 'datetime',
        ];
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        if (!empty($this->payment_proof)) {
            return asset('uploads/payment_proofs/' . $this->payment_proof);
        }
        return null;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    // Relasi Many-to-Many: Satu Order berisi banyak Buku melalui tabel pivot order_items
    public function books()
    {
        return $this->belongsToMany(Book::class, 'order_items', 'order_id', 'book_id')
                    ->withPivot(['quantity', 'price', 'subtotal']);
    }

    /**
     * Simpan file bukti pembayaran ke public/uploads/payment_proofs.
     */
    public static function storePaymentProof(UploadedFile $file): string
    {
        $ext = $file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg';
        $filename = 'proof_' . time() . '_' . Str::random(8) . '.' . strtolower($ext);
        $dir = public_path('uploads/payment_proofs');

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file->move($dir, $filename);
        return $filename;
    }

    /**
     * Hapus file bukti pembayaran jika ada di disk.
     */
    public static function deletePaymentProofFile(?string $filename): void
    {
        if (!empty($filename)) {
            $path = public_path('uploads/payment_proofs/' . $filename);
            if (file_exists($path)) {
                @unlink($path);
            }
        }
    }
}
