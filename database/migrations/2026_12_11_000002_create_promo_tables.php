<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promo_templates', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->text('body');
            $table->string('poster_path');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('promo_sends', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users');
            $table->foreignId('template_id')->constrained('promo_templates');
            $table->string('segment', 30);
            $table->foreignId('sent_by')->constrained('users');
            $table->timestamp('sent_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_sends');
        Schema::dropIfExists('promo_templates');
    }
};
