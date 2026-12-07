<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('duration');
            $table->string('price');
            $table->string('name_fa')->nullable();
            $table->text('description_fa')->nullable();
            $table->string('duration_fa')->nullable();
            $table->string('price_fa')->nullable();
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_published', 'sort_order', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
