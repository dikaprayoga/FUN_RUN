<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'category_id',
        'ticket_code',
        'bib_number',
        'qr_code_hash',
        'runner_name',
        'runner_id_card',
        'runner_email',
        'runner_phone',
        'emergency_contact_name',
        'emergency_contact_phone',
        'blood_type',
        'jersey_size',
        'is_race_pack_collected',
        'race_pack_collected_at',
        'race_pack_admin_name',
        'is_checked_in',
        'checked_in_at',
        'check_in_admin_name',
    ];

    protected function casts(): array
    {
        return [
            'is_race_pack_collected' => 'boolean',
            'race_pack_collected_at' => 'datetime',
            'is_checked_in' => 'boolean',
            'checked_in_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
