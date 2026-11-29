<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscriber extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'route_id', 'full_name', 'building', 'unit', 'phone',
        'billing_type', 'amperage', 'meter_number', 'initial_reading',
    ];

    protected function casts(): array
    {
        return ['initial_reading' => 'decimal:1', 'amperage' => 'integer'];
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(ReadingRoute::class, 'route_id');
    }

    public function readings(): HasMany
    {
        return $this->hasMany(Reading::class);
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }

    public function isMetered(): bool
    {
        return $this->billing_type === 'metered';
    }
}
