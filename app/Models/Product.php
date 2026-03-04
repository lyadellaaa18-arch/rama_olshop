<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\OrderDetail;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'stock',
        'category',
        'image'
    ];


    // =========================
    // RELASI KE ORDER DETAIL
    // =========================
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
}
