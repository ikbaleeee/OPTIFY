<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Show cart view (Blocked for Admin).
     */
    public function index(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Administrator tidak diperbolehkan memesan maupun membeli barang. Halaman keranjang hanya untuk customer.');
        }

        if (Auth::check() && Auth::user()->isOwner()) {
            return redirect()->route('owner.dashboard')
                ->with('error', 'Owner tidak diperbolehkan memesan barang. Halaman keranjang hanya untuk customer.');
        }

        session()->forget('direct_checkout');

        $cart = session()->get('cart', []);
        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['harga'] * $item['jumlah'];
        }

        return view('cart.index', compact('cart', 'totalPrice'));
    }

    /**
     * Add product to cart (Blocked for Admin).
     */
    public function add(Request $request): RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Akun Administrator tidak dapat memesan maupun membeli barang.');
        }

        if (Auth::check() && Auth::user()->isOwner()) {
            return redirect()->route('owner.dashboard')
                ->with('error', 'Akun Owner tidak dapat memesan maupun membeli barang.');
        }

        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'jumlah' => ['nullable', 'integer', 'min:1'],
        ]);

        $productId = (string) $request->input('product_id');
        $product = Product::findOrFail($productId);
        $qty = max(1, (int) $request->input('jumlah', 1));

        if ($product->stok < $qty) {
            return back()->with('error', 'Maaf, stok ' . $product->nama_produk . ' tersisa ' . $product->stok . ' unit.');
        }

        // If 'buy_now' flag is set, store temporary direct checkout session
        if ($request->boolean('buy_now')) {
            session()->put('direct_checkout', [
                $product->id => [
                    'product_id' => $product->id,
                    'nama' => $product->nama_produk,
                    'harga' => (float) $product->harga,
                    'jumlah' => $qty,
                    'image' => $product->image_url,
                ],
            ]);

            return redirect()->route('checkout.index');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $newQty = $cart[$product->id]['jumlah'] + $qty;
            if ($newQty > $product->stok) {
                return back()->with('error', 'Stok tidak mencukupi untuk jumlah yang diminta.');
            }
            $cart[$product->id]['jumlah'] = $newQty;
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'nama' => $product->nama_produk,
                'harga' => (float) $product->harga,
                'jumlah' => $qty,
                'image' => $product->image_url,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', $product->nama_produk . ' berhasil ditambahkan ke keranjang!');
    }

    /**
     * Update quantity in cart.
     */
    public function update(Request $request): RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Akun Administrator tidak dapat melakukan pemesanan.');
        }

        if (Auth::check() && Auth::user()->isOwner()) {
            return redirect()->route('owner.dashboard')
                ->with('error', 'Akun Owner tidak dapat melakukan pemesanan.');
        }

        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $productId = (string) $request->input('product_id');
        $qty = (int) $request->input('jumlah');
        $product = Product::findOrFail($productId);

        if ($product->stok < $qty) {
            return back()->with('error', 'Stok produk hanya tersedia ' . $product->stok . ' unit.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['jumlah'] = $qty;
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Jumlah pesanan kacamata diperbarui.');
    }

    /**
     * Remove item from cart.
     */
    public function remove(Request $request): RedirectResponse
    {
        $productId = (string) $request->input('product_id');
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Kacamata berhasil dikeluarkan dari keranjang belanja.');
    }

    /**
     * Clear all items in cart.
     */
    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return back()->with('success', 'Keranjang belanja Anda telah dikosongkan.');
    }
}
