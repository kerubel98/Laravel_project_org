<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmailConfiguration extends Model
{
    /** @use HasFactory<\Database\Factories\EmailConfigurationFactory> */
    use HasFactory;

    protected $guarded = [];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function emails(): HasMany
    {
        return  $this->hasMany(Email::class);
    }
    public function attachemnts(): HasMany
    {
        return $this->hasMany(EmailAttachemnts::class);
    }
}
