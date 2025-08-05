<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockIn extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'tanggal',
        'quantity',
        'is_awal'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
