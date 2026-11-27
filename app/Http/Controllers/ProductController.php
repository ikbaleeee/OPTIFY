<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\OrderTrackingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of products with search and sorting.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if (Auth::check() && Auth::user()->isOwner()) {
            return redirect()->route('owner.dashboard');
        }

        $query = Product::query();

        // Search filter
        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'ilike', "%{$search}%")
                  ->orWhere('deskripsi', 'ilike', "%{$search}%")
                  ->orWhere('kategori', 'ilike', "%{$search}%")
                  ->orWhere('material_frame', 'ilike', "%{$search}%");
            });
        }

        // Sorting
        $sort = $request->input('sort', 'terbaru');
        match ($sort) {
            'termurah' => $query->orderBy('harga', 'asc'),
            'termahal' => $query->orderBy('harga', 'desc'),
            'nama_az' => $query->orderBy('nama_produk', 'asc'),
            default => $query->orderBy('created_at', 'desc'),
        };

        $products = $query->paginate(9)->withQueryString();

        return view('products.index', compact('products'));
    }

    /**
     * Display the specified product with customer reviews and dynamic specs.
     */
    public function show(string $id): View
    {
        $product = Product::findOrFail($id);
        $relatedProducts = Product::where('id', '!=', $id)->inRandomOrder()->take(3)->get();
        $reviews = OrderTrackingService::getReviewsForProduct($id);

        return view('products.show', compact('product', 'relatedProducts', 'reviews'));
    }
}
