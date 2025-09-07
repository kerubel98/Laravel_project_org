<?php

namespace App\Models;

use App\View\Components\admin\organization\setting\organization\Directorate;
use App\View\Components\admin\organization\setting\organization\Teams;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Department extends Model
{
    /** @use HasFactory<\Database\Factories\DepartmentsFactory> */
    use HasFactory;
    protected $guarded = [];
    protected $casts = [
        'is_enabled' => 'boolean',
    ];

    public function organizations ():BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
    public function directorates ():HasMany
    {
        return $this->hasMany(Directorate::class);
    }
    public function position(): MorphMany
    {
        return $this->morphMany(Position::class, 'positionable');
    }
    public function teams ():HasMany
    {
        return $this->hasMany(Team::class);
    }

    public function managers ():HasOne
    {
        return $this->hasOne (User::class, 'manager_id');
    }
}
