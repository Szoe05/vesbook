<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class MenuItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'price_cents',
        'photo_path',
        'stock',
        'is_available',
        'category_id',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'price_cents' => 'integer',
    ];

    public function getPriceAttribute(): string
    {
        return number_format($this->price_cents / 100, 2, '.', '');
    }

    public function setPriceAttribute($value): void
    {
        $this->attributes['price_cents'] = (int) round($value * 100);
    }

    protected static function booted()
    {
        static::creating(function (self $menu) {
            if (empty($menu->slug)) {
                $menu->slug = Str::slug($menu->name);
            }
        });
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }
}
