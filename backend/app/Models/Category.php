<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'distance_km',
        'price',
        'quota',
        'bib_prefix',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'distance_km' => 'float',
            'price' => 'float',
            'quota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function getSoldTicketsCountAttribute(): int
    {
        return $this->tickets()->whereHas('order', function ($q) {
            $q->where('payment_status', 'paid');
        })->count();
    }

    public function getRemainingQuotaAttribute(): int
    {
        return max(0, $this->quota - $this->sold_tickets_count);
    }
}
