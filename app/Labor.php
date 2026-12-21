<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Labor extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * Get all of the transactions for the Labor
     */
    public function transactions()
    {
        return $this->hasMany(LaborTransaction::class);
    }
}
