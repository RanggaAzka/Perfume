<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Refill extends Model
{
    use HasFactory;

    public const PRICE_PER_ML = 1000;

    /**
     * Available refill bottle sizes (in ml) mapped to their fixed price,
     * derived from PRICE_PER_ML.
     */
    public const BOTTLE_SIZES = [
        15 => 'Rp 15.000',
        30 => 'Rp 30.000',
        45 => 'Rp 45.000',
        100 => 'Rp 100.000',
    ];

    protected $fillable = [
        'name',
        'sort_order',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(RefillOrder::class);
    }

    public function fragranceNotes(): BelongsToMany
    {
        return $this->belongsToMany(FragranceNote::class)->withPivot('position')->withTimestamps();
    }

    /**
     * Notes grouped by their olfactive position for this refill fragrance.
     */
    public function notesByPosition(string $position): Collection
    {
        return $this->fragranceNotes
            ->filter(fn (FragranceNote $note) => $note->pivot->position === $position)
            ->values();
    }

    public function topNotes(): Collection
    {
        return $this->notesByPosition('top');
    }

    public function heartNotes(): Collection
    {
        return $this->notesByPosition('heart');
    }

    public function baseNotes(): Collection
    {
        return $this->notesByPosition('base');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public static function priceFor(int $ml): ?int
    {
        return isset(self::BOTTLE_SIZES[$ml]) ? $ml * self::PRICE_PER_ML : null;
    }

    public static function priceFormattedFor(int $ml): ?string
    {
        $price = self::priceFor($ml);

        return $price === null ? null : 'Rp ' . number_format($price, 0, ',', '.');
    }
}
