<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CropSale extends Model
{
    use HasFactory;
    protected $table = 'crop_sales';

    protected $fillable = [
        'user_id',
        'farm_id',
        'crop_name',
        'quantity',
        'unit',
        'price_per_unit',
        'total_price',
        'sale_date',
        'status',
        'buyer_name',
        'delivery_location',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }
}
