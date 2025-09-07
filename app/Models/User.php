<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function ownedOrganizations():HasMany
    {
        return $this->hasMany(Organization::class, 'creator_id')->chaperone();
    }

    public function ownedGroups():MorphMany
    {
        return $this->morphMany(Group::class, 'owner');
    }

    public function memberships():hasMany
    {
        return $this->hasMany(Membership::class);
    }

    public function employed(): HasManyThrough
    {
        return $this->hasManyThrough(
            Organization::class,
            Membership::class,
            'user_id',
            'id',
            'id',
            'membershipable_id'
        )->where('memberships.membershipable_type', Organization::class);
    }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'organization_user', 'member_id', 'organization_id')
            ->using(OrganizationUser::class)
            ->withPivot('role_id')
            ->withTimestamps();
    }

    public function userRoles(): HasManyThrough
    {
        return $this->hasManyThrough(
            Role::class,
            OrganizationUser::class,
            'member_id', // Foreign key on organization_user table
            'id', // Foreign key on roles table
            'id', // Local key on users table
            'role_id' // Local key on organization_user table
        );
    }

    public function members():BelongsToMany
    {
       return $this->belongsToMany(Organization::class, 'organization_users', 'member_id', 'organization_id');
    }
    public function positionAssignments(): HasMany
    {
        return $this->hasMany(PositionAssignment::class);
    }
    public function currentPosition():HasOne
    {
        return $this->hasOne(PositionAssignment::class)
            ->where('is_current', true)
            ->with('position');
    }
    public function scopeInOrganization($query, $organizationId)
    {
        return $query->whereHas('positionAssignments', function($q) use ($organizationId) {
            $q->where('organization_id', $organizationId)
                ->where('is_current', true);
        });
    }

}
