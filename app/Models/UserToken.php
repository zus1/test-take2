<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $token
 * @property string $created_at
 * @property string $expires_at
 * @property bool $is_used
 * @property string $type
 * @property User $user
 */
class UserToken extends Model
{
    use HasFactory;

    public $timestamps = false;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    protected function casts(): array
    {
        return [
            'is_used' => 'boolean',
            'created_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }
}
