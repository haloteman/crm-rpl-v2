<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects');
            $table->unsignedTinyInteger('sort_order');
            $table->string('name', 100);
            $table->unsignedTinyInteger('weight');
            $table->unsignedTinyInteger('percentage')->default(0);
            $table->timestamps();
        });

        // poin = tambahan progres proyek dari satu pembaruan, dasar saran kontribusi
        Schema::table('project_progress_updates', function (Blueprint $table) {
            $table->decimal('points', 5, 2)->default(0);
        });

        Schema::table('project_settlement_shares', function (Blueprint $table) {
            $table->decimal('contribution_percent', 5, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('project_settlement_shares', fn (Blueprint $table) => $table->dropColumn('contribution_percent'));
        Schema::table('project_progress_updates', fn (Blueprint $table) => $table->dropColumn('points'));
        Schema::dropIfExists('project_stages');
    }
};
