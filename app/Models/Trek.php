<?php

namespace App\Models;

use Database\Factories\TrekFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['region_id', 'title', 'description', 'difficulty', 'days', 'price'])]
class Trek extends Model
{
    /** @use HasFactory<TrekFactory> */
    use HasFactory;

    public const DIFFICULTIES = ['easy', 'moderate', 'hard'];

    /**
     * The region this trek is in.
     */
    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * The agency that runs this trek.
     */
    public function agency(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The short line on a card, such as "12 days · Moderate".
     */
    public function facts(): string
    {
        return $this->days.($this->days === 1 ? ' day' : ' days').' · '.ucfirst($this->difficulty);
    }

    /**
     * The price for one person, such as "Rs 85,000".
     */
    public function priceText(): string
    {
        return 'Rs '.number_format($this->price);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'region_id' => 'integer',
            'days' => 'integer',
            'price' => 'integer',
        ];
    }
}
