<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Executive extends Model
{
    /** @use HasFactory<\Database\Factories\ExecutiveFactory> */
    use HasFactory;

    protected $guarded = [];
    protected $casts = [
        'is_enabled' => 'boolean',
    ];

    public function organization():BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
    public function position(): MorphOne
    {
        return $this->MorphOne(Position::class, 'positionable');
    }

    public function department (): HasMany
    {
        return $this->hasMany (Department::class);
    }
    public function currentExecutive(): HasOne
    {
        return $this->position?->currentUsers()->first();
    }
    public function holders()
    {
        return $this->position?->users()->orderByPivot('start_date', 'desc')->get() ?? collect();
    }
    public function assignExecutiveUser(User $user): PositionAssignment
    {
        if (!$this->position) {
            $this->position = Position::create([
                'title' => $this->title ?? 'Executive',
                'type' => 'executive',
                'positionable_type' => static::class,
                'positionable_id' => $this->id,
                'organization_id' => $this->organization_id
            ]);
        }
        // End any current assignment
        PositionAssignment::where('position_id', $this->position->id)
            ->where('is_current', true)
            ->update([
                'is_current' => false,
                'end_date' => now()
            ]);
        return $this->position->assignUser($user);
    }
}
