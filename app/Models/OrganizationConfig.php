<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationConfig extends Model
{
    /** @use HasFactory<\Database\Factories\OrganizationConfigFactory> */
    use HasFactory;
    protected $guarded = [];
    protected $table = 'organization_config';

    protected $casts = [
        'structure' => 'array',
        'is_complete' => 'boolean'
    ];

    public function organization():BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
    public function ceo(): BelongsTo
    {
        return $this->belongsTo(Executive::class, );
    }

    public function directorate(): BelongsTo
    {
        return $this->belongsTo(Directorate::class );
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'teams_id');
    }

    public function getHierarchyChainAttribute()
    {
        // Start with extensive logging
        \Log::debug('=== getHierarchyChainAttribute START ===');
        \Log::debug('Raw structure value:', ['value' => $this->structure, 'type' => gettype($this->structure)]);

        $structure = $this->structure;

        // Handle string conversion
        if (is_string($structure)) {
            \Log::debug('Structure is string, attempting JSON decode');

            // First try json_decode
            $decoded = json_decode($structure, true);
            \Log::debug('JSON decode result:', [
                'decoded' => $decoded,
                'json_last_error' => json_last_error(),
                'json_last_error_msg' => json_last_error_msg()
            ]);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $structure = $decoded;
                \Log::debug('Using JSON decoded structure');
            } else {
                // If JSON decoding fails, try alternative parsing
                \Log::debug('JSON decode failed, trying alternative parsing');
                $structure = $this->parseStructureString($structure);
                \Log::debug('Alternative parse result:', ['structure' => $structure]);
            }
        }

        \Log::debug('Final structure to process:', ['structure' => $structure, 'is_array' => is_array($structure)]);

        if (!$structure || !is_array($structure)) {
            \Log::debug('Structure is empty or not array, returning empty collection');
            return collect();
        }

        $chain = collect();
        \Log::debug('Structure array count: ' . count($structure));

        foreach ($structure as $index => $level) {
            \Log::debug("Processing item $index:", ['raw_level' => $level, 'type' => gettype($level)]);

            // Clean up the level value
            $cleanLevel = is_string($level) ? trim($level, ' "[]\'') : $level;
            \Log::debug("Cleaned level: '$cleanLevel'");

            switch ($cleanLevel) {
                case 'ceo':
                    \Log::debug('CEO case', [
                        'ceo_id' => $this->ceo_id,
                        'ceo_exists' => !is_null($this->ceo),
                        'ceo_loaded' => $this->relationLoaded('ceo')
                    ]);
                    if ($this->ceo) {
                        $chain->push([
                            'type' => 'ceo',
                            'model' => $this->ceo,
                            'id' => $this->ceo_id
                        ]);
                        \Log::debug('CEO added to chain');
                    }
                    break;

                case 'dir':
                    \Log::debug('Directorate case', [
                        'directorate_id' => $this->directorate_id,
                        'directorate_exists' => !is_null($this->directorate),
                        'directorate_loaded' => $this->relationLoaded('directorate')
                    ]);
                    if ($this->directorate) {
                        $chain->push([
                            'type' => 'directorate',
                            'model' => $this->directorate,
                            'id' => $this->directorate_id
                        ]);
                        \Log::debug('Directorate added to chain');
                    }
                    break;

                case 'dept':
                    \Log::debug('Department case', [
                        'department_id' => $this->department_id,
                        'department_exists' => !is_null($this->department),
                        'department_loaded' => $this->relationLoaded('department')
                    ]);
                    if ($this->department) {
                        $chain->push([
                            'type' => 'department',
                            'model' => $this->department,
                            'id' => $this->department_id
                        ]);
                        \Log::debug('Department added to chain');
                    }
                    break;

                case 'team':
                    \Log::debug('Team case', [
                        'team_id' => $this->team_id,
                        'team_exists' => !is_null($this->team),
                        'team_loaded' => $this->relationLoaded('team'),
                        'team_model' => $this->team
                    ]);
                    if ($this->team) {
                        $chain->push([
                            'type' => 'team',
                            'model' => $this->team,
                            'id' => $this->teams_id
                        ]);
                        \Log::debug('Team added to chain');
                    } else {
                        \Log::debug('Team exists but is null or not loaded');
                    }
                    break;

                default:
                    \Log::debug("Unknown level type: '$cleanLevel'");
                    break;
            }
        }

        \Log::debug('Final chain result:', ['chain_count' => $chain->count(), 'chain_items' => $chain->toArray()]);
        \Log::debug('=== getHierarchyChainAttribute END ===');

        return $chain;
    }

    protected function parseStructureString($structureString)
    {
        \Log::debug('parseStructureString called with:', ['input' => $structureString]);

        if (empty($structureString)) {
            return [];
        }

        // Handle different string formats
        if (strpos($structureString, '["') === 0 || strpos($structureString, "['") === 0) {
            // It's a JSON-like string but might have formatting issues
            $cleaned = trim($structureString, '[]"\' ');
            $items = preg_split('/\s*,\s*/', $cleaned);
        } else {
            // Try to split by commas
            $items = explode(',', $structureString);
        }

        // Clean each item
        $items = array_map(function($item) {
            return trim($item, ' "\'');
        }, $items);

        // Filter out empty values
        $result = array_filter($items);

        \Log::debug('parseStructureString result:', ['result' => $result]);
        return $result;
    }
}
