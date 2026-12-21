<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_packages', function (Blueprint $table): void {
            $table->string('catalog_key', 160)->nullable()->unique();
            $table->string('value_proposition')->nullable();
            $table->string('value_proposition_fa')->nullable();
            $table->json('feature_groups')->nullable();
            $table->boolean('inherit_service_price')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('service_packages', function (Blueprint $table): void {
            $table->dropUnique(['catalog_key']);
            $table->dropColumn(['catalog_key', 'value_proposition', 'value_proposition_fa', 'feature_groups', 'inherit_service_price']);
        });
    }
};
