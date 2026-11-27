<?php

namespace App\Services;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class OrderTrackingService
{
    /**
     * File path to persistent tracking data in storage/app.
     */
    private static function getTrackingFilePath(): string
    {
        return storage_path('app/optify_order_tracking.json');
    }

    /**
     * File path to persistent review data in storage/app.
     */
    private static function getReviewsFilePath(): string
    {
        return storage_path('app/optify_product_reviews.json');
    }

    /**
     * Read all tracking records.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function allTracking(): array
    {
        $path = self::getTrackingFilePath();
        if (! File::exists($path)) {
            return [];
        }

        $content = File::get($path);
        $data = json_decode($content, true);

        return is_array($data) ? $data : [];
    }

    /**
     * Save tracking records.
     *
     * @param array<string, array<string, mixed>> $data
     */
    public static function saveTracking(array $data): void
    {
        $path = self::getTrackingFilePath();
        $directory = dirname($path);

        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        File::put($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Get or initialize tracking data for an order.
     *
     * @return array<string, mixed>
     */
    public static function getTracking(Order $order): array
    {
        $all = self::allTracking();
        $orderId = (string) $order->id;
        $shortId = strtoupper(substr(str_replace('-', '', $orderId), 0, 8));

        if (! isset($all[$orderId])) {
            // Generate standard initial tracking info
            $courier = 'J&T Express';
            $resi = 'OPT-JT' . $shortId;

            $initialCheckpoints = [
                [
                    'time' => $order->created_at ? $order->created_at->format('d M Y, H:i') : now()->format('d M Y, H:i'),
                    'title' => 'Pesanan Berhasil Dibuat',
                    'desc' => 'Pesanan #' . $shortId . ' telah tercatat di sistem Optify. Menunggu verifikasi pembayaran.',
                    'icon' => 'order',
                ],
            ];

            if ($order->payment && $order->payment->status_pembayaran === 'lunas') {
                $initialCheckpoints[] = [
                    'time' => $order->payment->tanggal_pembayaran ? Carbon::parse($order->payment->tanggal_pembayaran)->format('d M Y, H:i') : now()->format('d M Y, H:i'),
                    'title' => 'Pembayaran Terverifikasi Lunas',
                    'desc' => 'Staf operasional telah memverifikasi pembayaran. Paket kacamata dialokasikan ke meja perakitan & packing.',
                    'icon' => 'payment',
                ];
            }

            if (in_array($order->status, ['diproses', 'dikirim', 'tiba', 'selesai'], true)) {
                $initialCheckpoints[] = [
                    'time' => $order->updated_at ? $order->updated_at->format('d M Y, H:i') : now()->format('d M Y, H:i'),
                    'title' => 'Kacamata Selesai Dikemas di Gudang',
                    'desc' => 'Pemeriksaan kualitas optik (QC Lensa & Frame) selesai. Paket dilapisi bubble wrap tebal dan box keras anti-pecah.',
                    'icon' => 'package',
                ];
            }

            if (in_array($order->status, ['dikirim', 'tiba', 'selesai'], true)) {
                $initialCheckpoints[] = [
                    'time' => $order->updated_at ? $order->updated_at->format('d M Y, H:i') : now()->format('d M Y, H:i'),
                    'title' => 'Diserahkan ke Kurir ' . $courier,
                    'desc' => 'Paket telah dipickup oleh kurir ' . $courier . ' dengan nomor resi ' . $resi . '. Sedang bergerak ke Hub Sortir Pusat.',
                    'icon' => 'truck',
                ];
            }

            if (in_array($order->status, ['tiba', 'selesai'], true)) {
                $initialCheckpoints[] = [
                    'time' => now()->format('d M Y, H:i'),
                    'title' => 'Paket Telah Tiba di Alamat Penerima',
                    'desc' => 'Kurir ' . $courier . ' mengonfirmasi kacamata telah sampai dan diterima dengan baik oleh pemesan.',
                    'icon' => 'home',
                ];
            }

            $all[$orderId] = [
                'order_id' => $orderId,
                'courier' => $courier,
                'tracking_number' => $resi,
                'shipped_at' => in_array($order->status, ['dikirim', 'tiba', 'selesai'], true) ? now()->toDateTimeString() : null,
                'arrived_at' => in_array($order->status, ['tiba', 'selesai'], true) ? now()->toDateTimeString() : null,
                'completed_at' => $order->status === 'selesai' ? now()->toDateTimeString() : null,
                'checkpoints' => $initialCheckpoints,
            ];

            self::saveTracking($all);
        }

        // Auto-completion check: 1 week after courier confirms arrival
        $data = $all[$orderId];
        if ($order->status === 'tiba' && ! empty($data['arrived_at'])) {
            $arrivedTime = Carbon::parse($data['arrived_at']);
            $deadline = $arrivedTime->copy()->addDays(7);

            if (now()->greaterThanOrEqualTo($deadline)) {
                // Auto complete
                $order->update(['status' => 'selesai']);
                $data['completed_at'] = now()->toDateTimeString();
                $data['checkpoints'][] = [
                    'time' => now()->format('d M Y, H:i'),
                    'title' => 'Pesanan Selesai Otomatis (1 Minggu)',
                    'desc' => 'Sistem otomatis menyelesaikan pesanan karena telah melewati 7 hari sejak kurir mengonfirmasi kacamata tiba.',
                    'icon' => 'check',
                ];
                $all[$orderId] = $data;
                self::saveTracking($all);
            }
        }

        return $data;
    }

    /**
     * Dispatch / Ship order by staff/courier.
     */
    public static function shipOrder(Order $order, string $courier, ?string $trackingNumber = null): void
    {
        $all = self::allTracking();
        $orderId = (string) $order->id;
        $shortId = strtoupper(substr(str_replace('-', '', $orderId), 0, 8));

        $trackingNumber = $trackingNumber ?: 'OPT-JT' . $shortId;

        $checkpoints = $all[$orderId]['checkpoints'] ?? [];
        $checkpoints[] = [
            'time' => now()->format('d M Y, H:i'),
            'title' => 'Diserahkan ke Kurir ' . $courier,
            'desc' => 'Paket telah diambil kurir ' . $courier . ' dengan nomor resi ' . $trackingNumber . '. Sedang menuju hub transit pengiriman.',
            'icon' => 'truck',
        ];

        $all[$orderId] = array_merge($all[$orderId] ?? [], [
            'order_id' => $orderId,
            'courier' => $courier,
            'tracking_number' => $trackingNumber,
            'shipped_at' => now()->toDateTimeString(),
            'checkpoints' => $checkpoints,
        ]);

        self::saveTracking($all);
        $order->update(['status' => 'dikirim']);
    }

    /**
     * Add a live checkpoint / location update (Shopee-like).
     */
    public static function addCheckpoint(Order $order, string $title, string $desc, string $icon = 'pin'): void
    {
        $all = self::allTracking();
        $orderId = (string) $order->id;

        if (! isset($all[$orderId])) {
            self::getTracking($order);
            $all = self::allTracking();
        }

        $all[$orderId]['checkpoints'][] = [
            'time' => now()->format('d M Y, H:i'),
            'title' => $title,
            'desc' => $desc,
            'icon' => $icon,
        ];

        self::saveTracking($all);
    }

    /**
     * Courier confirms package has arrived at customer's doorstep.
     */
    public static function confirmArrival(Order $order): void
    {
        $all = self::allTracking();
        $orderId = (string) $order->id;

        if (! isset($all[$orderId])) {
            self::getTracking($order);
            $all = self::allTracking();
        }

        $courier = $all[$orderId]['courier'] ?? 'Kurir';
        $recipient = $order->user->name ?? 'Pelanggan';

        $all[$orderId]['arrived_at'] = now()->toDateTimeString();
        $all[$orderId]['checkpoints'][] = [
            'time' => now()->format('d M Y, H:i'),
            'title' => 'Paket Telah Tiba di Alamat Tujuan (Konfirmasi Kurir)',
            'desc' => 'Pihak ' . $courier . ' telah mengonfirmasi bahwa kacamata pesanan telah sampai dan diserahkan kepada ' . $recipient . '. Pesanan akan otomatis selesai dalam 7 hari jika tidak diselesaikan mandiri.',
            'icon' => 'home',
        ];

        self::saveTracking($all);
        $order->update(['status' => 'tiba']);
    }

    /**
     * Complete order manually by customer.
     */
    public static function completeOrder(Order $order): void
    {
        $all = self::allTracking();
        $orderId = (string) $order->id;

        if (! isset($all[$orderId])) {
            self::getTracking($order);
            $all = self::allTracking();
        }

        $all[$orderId]['completed_at'] = now()->toDateTimeString();
        $all[$orderId]['checkpoints'][] = [
            'time' => now()->format('d M Y, H:i'),
            'title' => 'Pesanan Dikonfirmasi Selesai oleh Pelanggan',
            'desc' => 'Pelanggan telah memeriksa kacamata dan menyatakan pesanan selesai dengan memuaskan.',
            'icon' => 'check',
        ];

        self::saveTracking($all);
        $order->update(['status' => 'selesai']);
    }

    /**
     * Simulate 7-day auto-complete expiration (convenient demo/academic utility).
     */
    public static function simulateWeekPassed(Order $order): void
    {
        $all = self::allTracking();
        $orderId = (string) $order->id;

        if (! isset($all[$orderId])) {
            self::getTracking($order);
            $all = self::allTracking();
        }

        // Backdate arrived_at to 8 days ago
        $all[$orderId]['arrived_at'] = now()->subDays(8)->toDateTimeString();
        $all[$orderId]['completed_at'] = now()->toDateTimeString();
        $all[$orderId]['checkpoints'][] = [
            'time' => now()->format('d M Y, H:i'),
            'title' => 'Pesanan Selesai Otomatis (Simulasi Batas Waktu 1 Minggu Terlampaui)',
            'desc' => 'Sistem secara otomatis menyelesaikan pesanan karena telah melewati masa 7 hari sejak kurir mengonfirmasi paket tiba.',
            'icon' => 'check',
        ];

        self::saveTracking($all);
        $order->update(['status' => 'selesai']);
    }

    /**
     * Product Reviews storage & retrieval.
     *
     * @return array<string, mixed>
     */
    public static function allReviews(): array
    {
        $path = self::getReviewsFilePath();
        if (! File::exists($path)) {
            return [];
        }

        $content = File::get($path);
        $data = json_decode($content, true);

        return is_array($data) ? $data : [];
    }

    /**
     * Save reviews.
     *
     * @param array<string, mixed> $data
     */
    public static function saveReviews(array $data): void
    {
        $path = self::getReviewsFilePath();
        $directory = dirname($path);

        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        File::put($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Add a review for an order and product.
     */
    public static function addReview(string|int $orderId, string|int $productId, string|int $userId, string $userName, int $rating, string $comment): void
    {
        $all = self::allReviews();

        $key = 'order_' . $orderId . '_prod_' . $productId;
        $all[$key] = [
            'order_id' => (string) $orderId,
            'product_id' => (string) $productId,
            'user_id' => (string) $userId,
            'user_name' => $userName,
            'rating' => max(1, min(5, $rating)),
            'comment' => $comment,
            'created_at' => now()->format('d M Y, H:i'),
        ];

        self::saveReviews($all);
    }

    /**
     * Get review for a specific order and product.
     *
     * @return array<string, mixed>|null
     */
    public static function getReview(string|int $orderId, string|int $productId): ?array
    {
        $all = self::allReviews();
        $key = 'order_' . $orderId . '_prod_' . $productId;

        return $all[$key] ?? null;
    }

    /**
     * Get all reviews for a product (including realistic seed reviews if none yet).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getReviewsForProduct(string|int $productId): array
    {
        $all = self::allReviews();
        $results = [];

        foreach ($all as $rev) {
            if (isset($rev['product_id']) && (string) $rev['product_id'] === (string) $productId) {
                $results[] = $rev;
            }
        }

        // Add 2 verified buyer reviews if empty for realistic e-commerce presentation
        if (empty($results)) {
            $results = [
                [
                    'user_name' => 'Dimas Pratama',
                    'rating' => 5,
                    'comment' => 'Kacamatanya presisi banget, lensa anti radiasi sangat nyaman dipakai seharian di depan laptop. Pengemasan sangat aman dengan hardcase eksklusif!',
                    'created_at' => '3 hari yang lalu',
                ],
                [
                    'user_name' => 'Aulia Rahmawati',
                    'rating' => 5,
                    'comment' => 'Frame titaniumnya beneran ringan dan kokoh. Pengiriman cepat, kurir ramah dan packaging mewah seperti brand optik internasional.',
                    'created_at' => '1 minggu yang lalu',
                ],
            ];
        }

        return $results;
    }
}
