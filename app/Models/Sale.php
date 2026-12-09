<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['product_id', 'buyer_id', 'seller_id', 'recorded_by', 'quantity', 'unit_price_cents'])]
class Sale extends Model
{
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function formattedTotal(): string
    {
        $cents = $this->unit_price_cents * $this->quantity;

        return sprintf('%d.%02d', intdiv($cents, 100), $cents % 100);
    }
}
