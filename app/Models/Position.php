<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Position extends Model
{
    /** @use HasFactory<\Database\Factories\PositionFactory> */
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_enabled' => 'boolean',
        'custom_attributes' => 'array'
    ];

    public function organization():BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
    public function positionable(): MorphTo
    {
        return $this->morphTo();
    }

    public function department():BelongsTo | null
    {
        return $this->positionable_type === Department::class ? $this->positionable  : null;
    }
    public function directorate ():BelongsTo | null
    {
        return $this->positionable_type === Directorate::class ? $this->positionable : null;
    }

    public function executive ():BelongsTo | null
    {
        return $this->positionable_type === Executive::class ? $this->positionable : null;
    }

    public function team ():BelongsTo | null
    {
        return $this->positionable_type === Team::class ? $this->positionable : null;
    }

    public function assignUser(User $user, bool $endPreviousAssignments = true): PositionAssignment
    {
        if ($endPreviousAssignments) {
            $pd = $user->positionAssignments()
                ->where('is_current', true)->get ();
            \Log::error('postion assignments ended'. $pd);

            $pos = $user->positionAssignments()
                ->where('is_current', true)
                ->update([
                    'is_current' => false,
                    'end_date' => now()
                ]);

        }
        return PositionAssignment::updateOrCreate(
            [
                'position_id' => $this->id,
                'user_id' => $user->id,
                'is_current' => true
            ],
            [
                'start_date' => now(),
                'end_date' => null
            ]
        );
    }
    public function assignments (): HasMany
    {
        return $this->hasMany(PositionAssignment::class);
    }

}
