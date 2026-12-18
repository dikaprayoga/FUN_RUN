<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'event_date',
        'start_time',
        'location',
        'location_map_url',
        'banner_image',
        'route_image',
        'registration_start',
        'registration_end',
        'rpc_start_date',
        'rpc_end_date',
        'rpc_location',
        'rpc_rules',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'registration_start' => 'date',
            'registration_end' => 'date',
            'rpc_start_date' => 'date',
            'rpc_end_date' => 'date',
        ];
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }
}
