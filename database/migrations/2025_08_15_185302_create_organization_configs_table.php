<?php

use App\Models\Department;
use App\Models\Directorate;
use App\Models\Executive;
use App\Models\Organization;
use App\Models\Team;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('organization_config', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Organization::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Executive::class, 'ceo_id')->nullable ();
            $table->foreignIdFor(Department::class)->nullable ();
            $table->foreignIdFor(Directorate::class)->nullable ();
            $table->foreignIdFor(Team::class, 'teams_id')->nullable ();
            $table->json ('structure')->nullable();
            $table->boolean('is_complete')->default(false);
            $table->timestamps();
            $table->unique('organization_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_configs');
    }
};
