<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_pages', function (Blueprint $table): void {
            $table->longText('html_content')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('custom_pages', function (Blueprint $table): void {
            $table->dropColumn('html_content');
        });
    }
};
