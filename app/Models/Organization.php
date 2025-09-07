<?php

namespace App\Models;

use App\View\Components\admin\organization\setting\organization\Department;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Organization extends Model
{
    /** @use HasFactory<\Database\Factories\OrganizationFactory> */
    use HasFactory;
    protected $guarded = [];


    public function getInitialsAttribute(): string
    {
        $name = $this->name;
        $initials = '';
        $words = preg_split("/\s+/", $name);

        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 2));
        }
        return substr($initials, 0, 2);
    }

    public function owner():BelongsTo
    {
       return $this->belongsTo(User::class, 'creator_id');
    }
    public function ownedGroups():MorphMany
    {
       return $this->morphMany(Group::class, 'owner');
    }

    public function units(): MorphMany
    {
        return $this->ownedGroups()->where('type', 'units');
    }

    public function memberships(): MorphMany
    {
        return $this->morphMany(Membership::class, 'membershipable');
    }

    public function mailbox():HasMany
    {
        return $this->hasMany(EmailConfiguration::class, 'organization_id');
    }

    public function executive ():HasOne
    {
        return $this->hasOne (Executive::class);
    }

    public function department ():HasMany
    {
        return $this->hasMany(Department::class);
    }
    public function directorates ():HasMany
    {
        return $this->hasMany (Directorate::class);
    }
    public function teams ():HasMany
    {
        return $this->hasMany(Team::class);
    }
    public function positions():HasMany
    {
        return $this->hasMany(Position::class);
    }

    public function config(): HasOne
    {
        return $this->hasOne(OrganizationConfig::class);
    }
}
