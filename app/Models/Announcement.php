<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Mewakili pengumuman yang dibuat oleh seorang pengguna.
 */
#[Fillable([ 'user_id', 'title', 'content', 'is_active', 'published_at' ])]
class Announcement extends Model
{
    /**
     * Menghubungkan pengumuman ini ke pembuatnya melalui user_id.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
