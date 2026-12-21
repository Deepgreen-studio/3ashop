<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnableProductStock extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * Get the product that owns the Returnable Product Stock
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
