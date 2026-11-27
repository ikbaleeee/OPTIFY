<?php

namespace App\Models;

use App\Services\OrderTrackingService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory, HasUuids;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'tanggal_pesanan',
        'total_harga',
        'status',
    ];

    protected $casts = [
        'tanggal_pesanan' => 'date',
        'total_harga' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->total_harga, 0, ',', '.');
    }

    /**
     * Compute subtotal of items in order.
     */
    public function getSubtotalAttribute(): float
    {
        if ($this->relationLoaded('orderDetails')) {
            return (float) $this->orderDetails->sum('subtotal');
        }

        return (float) $this->orderDetails()->sum('subtotal');
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    /**
     * Compute shipping cost (total_harga - subtotal).
     */
    public function getOngkirAttribute(): float
    {
        $diff = (float) $this->total_harga - $this->subtotal;

        return max(0, $diff);
    }

    public function getFormattedOngkirAttribute(): string
    {
        if ($this->ongkir <= 0) {
            return 'GRATIS ONGKIR';
        }

        return 'Rp ' . number_format($this->ongkir, 0, ',', '.');
    }

    /**
     * Extract clean payment method from payment's composite string.
     */
    public function getMetodeBayarUtamaAttribute(): string
    {
        $raw = $this->payment?->metode_pembayaran ?? 'Transfer Bank';
        if (str_contains($raw, '•')) {
            $parts = explode('•', $raw);
            return trim($parts[0]);
        }

        return $raw;
    }

    /**
     * Extract shipping address from payment's composite string.
     */
    public function getAlamatPengirimanAttribute(): ?string
    {
        $raw = $this->payment?->metode_pembayaran ?? '';
        if (preg_match('/Alamat:\s*([^•]+)/i', $raw, $matches)) {
            return trim($matches[1]);
        }

        return null;
    }

    /**
     * Get tracking payload for the order.
     *
     * @return array<string, mixed>
     */
    public function getTrackingDataAttribute(): array
    {
        return OrderTrackingService::getTracking($this);
    }

    /**
     * Courier Name (e.g. J&T Express, SiCepat).
     */
    public function getCourierNameAttribute(): string
    {
        return $this->tracking_data['courier'] ?? 'J&T Express';
    }

    /**
     * Courier Tracking Number (Nomor Resi).
     */
    public function getTrackingNumberAttribute(): string
    {
        return $this->tracking_data['tracking_number'] ?? ('OPT-JT' . strtoupper(substr(str_replace('-', '', (string) $this->id), 0, 8)));
    }

    /**
     * Checkpoints history timeline.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getTrackingCheckpointsAttribute(): array
    {
        return $this->tracking_data['checkpoints'] ?? [];
    }

    /**
     * Arrival timestamp confirmed by courier.
     */
    public function getArrivedAtAttribute(): ?Carbon
    {
        $arrived = $this->tracking_data['arrived_at'] ?? null;

        return $arrived ? Carbon::parse($arrived) : null;
    }

    /**
     * Is order currently marked as arrived by courier.
     */
    public function getIsArrivedAttribute(): bool
    {
        return $this->status === 'tiba';
    }

    /**
     * Auto complete deadline (7 days after courier arrival confirmation).
     */
    public function getAutoCompleteDeadlineAttribute(): ?Carbon
    {
        if (! $this->arrived_at) {
            return null;
        }

        return $this->arrived_at->copy()->addDays(7);
    }

    /**
     * Days remaining until 1-week auto-complete triggers.
     */
    public function getDaysUntilAutoCompleteAttribute(): int
    {
        if (! $this->auto_complete_deadline) {
            return 7;
        }

        return max(0, (int) ceil(now()->diffInHours($this->auto_complete_deadline, false) / 24));
    }

    /**
     * Display a clean short UUID identifier for invoice display.
     */
    public function getShortIdAttribute(): string
    {
        return strtoupper(substr(str_replace('-', '', (string) $this->id), 0, 8));
    }
}
