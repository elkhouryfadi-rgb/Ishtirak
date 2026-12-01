<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'reader_id'])]
class ReadingRoute extends Model
{
    use HasFactory;

    /** Assigned reader (null until assigned). */
    public function reader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reader_id');
    }

    public function subscribers(): HasMany
    {
        return $this->hasMany(Subscriber::class, 'route_id');
    }
}