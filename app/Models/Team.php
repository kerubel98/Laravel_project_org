<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Team extends Model
{
    /** @use HasFactory<\Database\Factories\TeamFactory> */
    use HasFactory;

    protected $guarded = [];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
    public function directorate (): BelongsTo
    {
        return $this->belongsTo(Directorate::class);
    }
    public function positions (): MorphMany
    {
        return $this->morphMany(Position::class, 'positionable');
    }

    public function members()
    {
        return User::whereHas('positionAssignments', function($query) {
            $query->where('is_current', true)
                ->whereHas('position', function($q) {
                    $q->where('positionable_type', static::class)
                        ->where('positionable_id', $this->id);
                });
        })->with(['positionAssignments' => function($query) {
            $query->where('is_current', true)
                ->whereHas('position', function($q) {
                    $q->where('positionable_type', static::class)
                        ->where('positionable_id', $this->id);
                })
                ->with(['position' => function($q) {
                    $q->select('id', 'title', 'type', 'positionable_type', 'positionable_id');
                }]);
        }])->get();
    }


    public function memberAssignments()
    {
        return PositionAssignment::where('is_current', true)
            ->whereHas('position', function($query) {
                $query->where('positionable_type', static::class)
                    ->where('positionable_id', $this->id);
            })
            ->with([
                'user:id,name,email',
                'position:id,title,type'
            ])
            ->get();
    }

    public function memberCount(): int
    {
        return PositionAssignment::where('is_current', true)
            ->whereHas('position', function($query) {
                $query->where('positionable_type', static::class)
                    ->where('positionable_id', $this->id);
            })
            ->count();
    }
}
