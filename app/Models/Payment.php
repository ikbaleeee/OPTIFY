<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory, HasUuids;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'order_id',
        'metode_pembayaran',
        'jumlah_bayar',
        'status_pembayaran',
        'bukti_transfer',
        'catatan_transfer',
        'tanggal_pembayaran',
    ];

    protected $casts = [
        'jumlah_bayar' => 'decimal:2',
        'tanggal_pembayaran' => 'date',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getFormattedJumlahAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->jumlah_bayar, 0, ',', '.');
    }

    public function getBuktiTransferUrlAttribute(): ?string
    {
        if ($this->bukti_transfer && file_exists(public_path('uploads/payments/' . $this->bukti_transfer))) {
            return asset('uploads/payments/' . $this->bukti_transfer);
        }

        return null;
    }

    public function hasBuktiTransfer(): bool
    {
        return ! empty($this->bukti_transfer) && file_exists(public_path('uploads/payments/' . $this->bukti_transfer));
    }
}
