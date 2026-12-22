<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    protected $table = 'menu_items';

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'spice_level',
        'is_available',
        'is_signature',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'spice_level' => 'integer',
            'is_available' => 'boolean',
            'is_signature' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
