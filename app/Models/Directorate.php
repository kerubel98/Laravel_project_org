<?php

namespace App\Models;

use App\View\Components\admin\organization\setting\organization\Department;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Directorate extends Model
{
    /** @use HasFactory<\Database\Factories\DirectoratesFactory> */
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_enabled' => 'boolean',
    ];

    public function organization():BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
    public function department():BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
    public function manager ():HasOne
    {
        return $this->hasOne(User::class, 'manager_id');
    }
    public function position(): MorphMany
    {
        return $this->morphMany(Position::class, 'positionable');
    }
}
