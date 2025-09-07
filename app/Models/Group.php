<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

class Group extends Model
{
    /** @use HasFactory<\Database\Factories\GroupFactory> */
    use HasFactory;

    protected $guarded = [];
    protected $casts = [
        'code' => 'string'
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->code)) {
                $model->code = (string)Str::orderedUuid();
            }
        });
    }

    public function owner(): MorphTo
    {
        return $this->morphTo();
    }
    public function parentGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'parent_group_id');
    }
    public function childGroups(): HasMany
    {
        return $this->hasMany(Group::class, 'parent_group_id');
    }

    public function memberships(): MorphMany
    {
        return $this->morphMany(Membership::class, 'membershipable');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'memberships', 'membershipable_id')
            ->where('membershipable_type', self::class)
            ->withPivot('role_id')
            ->withTimestamps();
    }

}
