<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_images', function (Blueprint $table): void {
            $table->boolean('show_in_home_gallery')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('project_images', function (Blueprint $table): void {
            $table->dropColumn('show_in_home_gallery');
        });
    }
};
