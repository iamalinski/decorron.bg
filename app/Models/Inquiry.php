<?php

namespace App\Models;

use App\Enums\InquiryStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'phone', 'email', 'event_type', 'event_date', 'place', 'product_id', 'product_name',
        'message', 'consent_at', 'status', 'notes', 'ip', 'user_agent',
    ];

    protected $attributes = [
        'status' => 'new',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'consent_at' => 'datetime',
            'status' => InquiryStatus::class,
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
