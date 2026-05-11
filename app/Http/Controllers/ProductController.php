<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        $products = Product::query()
            ->where('store_id', $request->user()->store->id)
            ->withCount(['batches as active_batches_count' => fn ($query) => $query->active()])
            ->orderBy('name')
            ->get();

        return Inertia::render('Products/Index', [
            'products' => $products,
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $request->user()->store->products()->create($request->validated());

        return back()->with('success', 'Produto cadastrado.');
    }

    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        abort_unless($product->store_id === $request->user()->store->id, 403);

        $product->update($request->validated());

        return back()->with('success', 'Produto atualizado.');
    }
}
