<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // rincian per tahap dari satu pembaruan: [{stage, from, to}]
        Schema::table('project_progress_updates', function (Blueprint $table) {
            $table->json('changes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('project_progress_updates', fn (Blueprint $table) => $table->dropColumn('changes'));
    }
};
