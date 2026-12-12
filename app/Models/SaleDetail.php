<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleDetail extends Model
{
    protected $fillable = ['sale_id', 'film_id', 'qty', 'price', 'subtotal'];
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
    public function film()
    {
        return $this->belongsTo(Film::class);
    }
}
