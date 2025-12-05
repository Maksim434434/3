<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'description', 'category_id'];

    public function setPriceAttribute($value)
    {
        
        if (is_float($value) || strpos($value, '.') !== false) {
            $value = (int) round($value);
        }

        $this->attributes['price'] = (int) $value;
    }

    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, '', ' ') . ' ₽';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name : 'Без категории';
    }
}
