<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Mewakili status pengguna yang dapat memiliki sejumlah catatan history.
 */
#[Fillable([ 'user_id', 'status', 'description' ])]
class Status extends Model
{
    /**
     * Menghubungkan status ini ke pengguna pemiliknya melalui user_id.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mengambil catatan history yang merujuk status ini melalui status_id.
     */
    public function histories(): HasMany
    {
        return $this->hasMany(History::class);
    }
}
