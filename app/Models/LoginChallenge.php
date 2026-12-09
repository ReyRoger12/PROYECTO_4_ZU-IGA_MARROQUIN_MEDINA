<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'code_hash', 'credential_fingerprint', 'expires_at'])]
#[Hidden(['code_hash', 'credential_fingerprint'])]
class LoginChallenge extends Model
{
    use HasUuids, MassPrunable;

    public const SESSION_KEY = 'login_challenge';

    public const MAX_ATTEMPTS = 5;

    public const EXPIRATION_MINUTES = 5;

    public $timestamps = false;

    protected function casts(): array
    {
        return ['expires_at' => 'immutable_datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function prunable(): Builder
    {
        return static::query()->where('expires_at', '<=', now()->subDay());
    }
}
