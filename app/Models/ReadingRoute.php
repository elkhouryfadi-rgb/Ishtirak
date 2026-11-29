<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReadingRoute extends Model
{
    protected $fillable = ['name', 'reader_id'];

    public function reader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reader_id');
    }

    public function subscribers(): HasMany
    {
        return $this->hasMany(Subscriber::class, 'route_id');
    }
}
