<?php

use App\Models\Title;
use App\Models\User;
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
        Schema::create('titles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('level'); // e.g., 'executive', 'department', 'directorate', 'team'
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('title_user', function (Blueprint $table) {
            $table->foreignIdFor (User::class)->constrained()->cascadeOnDelete();;
            $table->foreignIdFor (Title::class)->constrained()->cascadeOnDelete();;
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(true);
            $table->timestamps();
            $table->primary(['title_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('titles');
    }
};
