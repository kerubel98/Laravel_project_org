<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PositionAssignment extends Model
{
    /** @use HasFactory<\Database\Factories\PositionAssignmentFactory> */
    use HasFactory;
    protected $guarded = [];

    protected $casts = [
        'is_current' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date'
    ];

    public function position (): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }
    public function user (): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function organization ()
    {
       return $this->position->organization();
    }
    public static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if ($model->is_current) {
                $existing = PositionAssignment::where('user_id', $model->user_id)
                    ->where('is_current', true)
                    ->exists();
                if ($existing) {
                    throw new \Exception('User already has an active position in this organization');
                }
            }
        });
    }
}
