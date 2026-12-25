<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_pages', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('path');
            $table->string('locale', 2);
            $table->longText('content');
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->unique(['locale', 'path']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_pages');
    }
};
