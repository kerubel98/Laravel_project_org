<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;

class Mailbox extends Model
{
    /** @use HasFactory<\Database\Factories\MailboxFactory> */
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'token_expires_at' => 'datetime',
    ];
    protected $hidden = [
        'access_token', 'refresh_token'
    ];

    public function organization():BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function emails(): HasMany
    {
      return  $this->hasMany(Email::class);
    }

    public function setAccessTokenAttribute(string $token): void
    {
        $this->attributes['access_token'] = Crypt::encryptString($token);
    }

    public function getAccessTokenAttribute(): string
    {
        return Crypt::decryptString($this->attributes['access_token']);
    }

    public function setRefreshTokenAttribute(string $token): void
    {
        $this->attributes['refresh_token'] = Crypt::encryptString($token);
    }
    public function getRefreshTokenAttribute(): string
    {
        return Crypt::decryptString($this->attributes['refresh_token']);
    }

}
