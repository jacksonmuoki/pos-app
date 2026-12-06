<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',

        // Original order-item columns
        'product_name',
        'quantity',
        'unit_price',
        'line_total',

        // Newer POS order-item columns
        'name',
        'qty',
        'price',
    ];

    protected $casts = [
        'quantity'   => 'decimal:2',
        'qty'        => 'integer',
        'unit_price' => 'decimal:2',
        'price'      => 'decimal:2',
        'line_total' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Return the product name recorded in the transaction.
     */
    public function getRecordedProductNameAttribute(): string
    {
        return $this->name
            ?: ($this->product_name ?: 'Unknown product');
    }

    /**
     * Return the quantity recorded in the transaction.
     */
    public function getRecordedQuantityAttribute(): float
    {
        return (float) (
            $this->qty
            ?? $this->quantity
            ?? 0
        );
    }

    /**
     * Return the selling price recorded in the transaction.
     */
    public function getRecordedUnitPriceAttribute(): float
    {
        return (float) (
            $this->price
            ?? $this->unit_price
            ?? 0
        );
    }

    /**
     * Return the recorded line total or calculate it
     * from the historical quantity and selling price.
     */
    public function getRecordedLineTotalAttribute(): float
    {
        if ($this->line_total !== null) {
            return (float) $this->line_total;
        }

        return $this->recorded_quantity
            * $this->recorded_unit_price;
    }
}
