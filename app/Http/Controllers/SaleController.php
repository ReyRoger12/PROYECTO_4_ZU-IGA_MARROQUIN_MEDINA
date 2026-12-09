<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleRequest;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(): View
    {
        return view('sales.index', [
            'sales' => Sale::with(['buyer', 'seller', 'product'])->orderByDesc('id')->simplePaginate(20),
        ]);
    }

    public function create(): View
    {
        $participants = User::query()->where('is_buyer', true)->orWhere('is_seller', true)
            ->orderBy('username')->get(['id', 'name', 'username', 'is_buyer', 'is_seller']);

        return view('sales.form', [
            'buyers' => $participants->where('is_buyer', true)->mapWithKeys(fn (User $user) => [$user->id => $user->name.' ('.$user->username.')']),
            'sellers' => $participants->where('is_seller', true)->mapWithKeys(fn (User $user) => [$user->id => $user->name.' ('.$user->username.')']),
            'products' => Product::query()->where('is_active', true)->where('stock', '>', 0)->orderBy('name')
                ->get()->mapWithKeys(fn (Product $product) => [
                    $product->id => $product->name.' ('.$product->sku.', disponibles: '.$product->stock.')',
                ]),
        ]);
    }

    public function store(SaleRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request): void {
            $participants = User::query()->whereKey([$data['buyer_id'], $data['seller_id']])
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            if (! $participants->get($data['buyer_id'])?->is_buyer) {
                throw ValidationException::withMessages(['buyer_id' => 'Selecciona un usuario habilitado como comprador.']);
            }

            if (! $participants->get($data['seller_id'])?->is_seller) {
                throw ValidationException::withMessages(['seller_id' => 'Selecciona un usuario habilitado como vendedor.']);
            }

            $product = Product::query()->lockForUpdate()->find($data['product_id']);

            if (! $product?->is_active) {
                throw ValidationException::withMessages(['product_id' => 'Selecciona un producto activo.']);
            }

            if ($product->stock < $data['quantity']) {
                throw ValidationException::withMessages(['quantity' => 'Solo quedan '.$product->stock.' unidades disponibles.']);
            }

            $product->decrement('stock', $data['quantity']);

            Sale::create([
                ...$data,
                'unit_price_cents' => $product->price_cents,
                'recorded_by' => $request->user()->id,
            ]);
        }, 3);

        return to_route('sales.index')->with('status', 'Venta registrada.');
    }
}
