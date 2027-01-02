<?php

namespace App\Models;

use Database\Factories\RegionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'description', 'main_stop', 'altitude', 'min_days', 'max_days'])]
class Region extends Model
{
    /** @use HasFactory<RegionFactory> */
    use HasFactory;

    /**
     * The treks in this region.
     */
    public function treks(): HasMany
    {
        return $this->hasMany(Trek::class);
    }

    /**
     * The usual length of a trek, such as "7 to 10 days".
     */
    public function days(): string
    {
        if ($this->min_days === $this->max_days) {
            return $this->min_days.' '.($this->min_days === 1 ? 'day' : 'days');
        }

        return "{$this->min_days} to {$this->max_days} days";
    }

    /**
     * The short line on a card, such as "Base camp 4,130 m · 7 to 10 days".
     */
    public function facts(): string
    {
        return $this->main_stop.' '.number_format($this->altitude).' m · '.$this->days();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'altitude' => 'integer',
            'min_days' => 'integer',
            'max_days' => 'integer',
        ];
    }
}
