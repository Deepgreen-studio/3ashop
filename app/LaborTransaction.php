<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaborTransaction extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * Get the labor that owns the LaborTransaction
     */
    public function labor()
    {
        return $this->belongsTo(Labor::class);
    }

    /**
     * Get the transaction that owns the LaborTransaction
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
