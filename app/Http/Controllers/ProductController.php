<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('products.index', ['products' => Product::with('category')->orderBy('name')->orderBy('id')->simplePaginate(20)]);
    }

    public function create(): View
    {
        return $this->form(new Product(['is_active' => true, 'stock' => 0]));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        try {
            Product::create($request->productData());
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['sku' => $request->messages()['sku.unique']]);
        }

        return to_route('products.index')->with('status', 'Producto registrado.');
    }

    public function edit(Product $product): View
    {
        return $this->form($product);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->productData();
        $originalStock = (int) $request->validated('original_stock');
        $stockChanged = (int) $data['stock'] !== $originalStock;
        $query = Product::query()->whereKey($product->id);

        if ($stockChanged) {
            $query->where('stock', $originalStock);
        } else {
            unset($data['stock']);
        }

        try {
            $updated = $query->update($data);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['sku' => $request->messages()['sku.unique']]);
        }

        if ($stockChanged && ! $updated) {
            throw ValidationException::withMessages(['stock' => 'Las existencias cambiaron. Revisa la cantidad actual e inténtalo de nuevo.']);
        }

        return to_route('products.index')->with('status', 'Producto actualizado.');
    }

    private function form(Product $product): View
    {
        return view('products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->pluck('name', 'id'),
        ]);
    }
}
