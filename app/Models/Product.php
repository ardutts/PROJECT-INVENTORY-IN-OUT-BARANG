<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'price', 'stock', 'display_stock', 'image'];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}