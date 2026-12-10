<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('social_links', function (Blueprint $table): void {
            $table->boolean('show_above_footer')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('social_links', function (Blueprint $table): void {
            $table->dropColumn('show_above_footer');
        });
    }
};
