<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use SoftDeletes;

    protected $fillable = ['category_id', 'name', 'description', 'price', 'stock', 'spice_level', 'image', 'is_available'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'stock' => 'integer', 'is_available' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Menu yang boleh dipesan: tersedia & stok > 0. */
    public function scopeOrderable(Builder $q): Builder
    {
        return $q->where('is_available', true)->where('stock', '>', 0);
    }

    /** Bentuk data untuk JS (sama dengan dummy data lama). Pastikan relasi category sudah di-load. */
    public function toFrontend(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category?->name ?? '',
            'price' => (int) $this->price,
            'spice_level' => $this->spice_level,
            'stock' => $this->stock,
            'is_available' => $this->is_available,
            'image' => $this->image ?: 'placeholder.svg',
            'description' => (string) $this->description,
        ];
    }
}
