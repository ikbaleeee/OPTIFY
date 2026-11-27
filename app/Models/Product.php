<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory, HasUuids;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'nama_produk',
        'kategori',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
        'material_frame',
        'teknologi_lensa',
        'bobot_frame',
        'bonus_kelengkapan',
        'garansi',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer',
    ];

    /**
     * Order details for this product.
     */
    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    /**
     * Formatted price in IDR.
     */
    public function getFormattedHargaAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->harga, 0, ',', '.');
    }

    /**
     * Image URL with prioritized admin-uploaded image.
     */
    public function getImageUrlAttribute(): string
    {
        // 1. If admin uploaded a file
        if (! empty($this->gambar)) {
            // If already a full URL
            if (str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://')) {
                return $this->gambar;
            }

            // If stored in public uploads
            if (file_exists(public_path('uploads/products/' . $this->gambar))) {
                return asset('uploads/products/' . $this->gambar);
            }

            // If stored in storage/app/public/products
            if (file_exists(public_path('storage/products/' . $this->gambar))) {
                return asset('storage/products/' . $this->gambar);
            }

            return asset('uploads/products/' . $this->gambar);
        }

        // 2. Curated fallback visual based on product hash
        $gallery = [
            'https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1577803645773-f96470509666?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1591076482161-42ce6da69f67?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1508296695146-257a814070b4?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1582142839970-2b9da5df977a?auto=format&fit=crop&w=900&q=80',
        ];

        $hash = abs(crc32((string) $this->id));
        $index = $hash % count($gallery);

        return $gallery[$index];
    }
}
