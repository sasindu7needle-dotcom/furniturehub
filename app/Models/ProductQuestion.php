<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductQuestion extends Model
{
    protected $fillable = ['product_id', 'name', 'email', 'question', 'answer', 'is_approved', 'answered_at'];

    protected function casts(): array
    {
        return ['is_approved' => 'boolean', 'answered_at' => 'datetime'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
