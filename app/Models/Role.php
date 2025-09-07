<?php

namespace App\Models;

use Google\Service\Dfareporting\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Role extends Model
{
    /** @use HasFactory<\Database\Factories\RoleFactory> */
    use HasFactory;

    protected $guarded = [];

    public function users():HasManyThrough
    {
        return $this->hasManyThrough(
            User::class,
            OrganizationUser::class,
            'role_id',
            'member_id',
            'id',
            'id'
        );
    }

    public function organizations():HasManyThrough{

        return $this->hasManyThrough(
            Organization::class,
            OrganizationUser::class,
            'role_id',
            'organization_id',
            'id',
            'id'
        );
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }


}
