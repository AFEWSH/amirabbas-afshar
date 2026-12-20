<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table): void {
            $table->string('slug')->nullable()->unique();
            $table->unsignedBigInteger('base_amount')->nullable();
            $table->string('currency', 8)->nullable();
            $table->boolean('online_pricing')->default(false);
            $table->string('image_path')->nullable();
            $table->string('icon')->nullable();
            foreach (['subtitle', 'value_proposition', 'image_alt', 'seo_title', 'seo_description'] as $field) {
                $table->string($field)->nullable();
                $table->string($field.'_fa')->nullable();
            }
            $table->text('overview')->nullable();
            $table->text('overview_fa')->nullable();
            $table->json('detail_sections')->nullable();
        });

        Schema::create('service_module_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->string('name_fa')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('service_modules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('service_module_category_id')->nullable()->index()->constrained()->nullOnDelete();
            $table->string('slug')->unique();
            foreach (['name', 'summary', 'unit', 'duration'] as $field) {
                $table->string($field);
                $table->string($field.'_fa')->nullable();
            }
            $table->text('description')->nullable();
            $table->text('description_fa')->nullable();
            $table->string('icon')->nullable();
            $table->string('pricing_type', 20);
            $table->unsignedBigInteger('amount')->nullable();
            $table->string('currency', 8)->nullable();
            $table->unsignedSmallInteger('min_quantity')->default(1);
            $table->unsignedSmallInteger('max_quantity')->default(1);
            $table->unsignedSmallInteger('default_quantity')->default(1);
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        foreach (['dependencies', 'conflicts'] as $relation) {
            Schema::create('service_module_'.$relation, function (Blueprint $table): void {
                $table->foreignId('module_id')->constrained('service_modules')->cascadeOnDelete();
                $table->foreignId('related_module_id')->index()->constrained('service_modules')->restrictOnDelete();
                $table->primary(['module_id', 'related_module_id']);
            });
        }

        Schema::create('service_module_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_module_id')->index()->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('amount_override')->nullable();
            $table->unsignedSmallInteger('included_quantity')->default(0);
            $table->boolean('is_required')->default(false);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_recommended')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['service_id', 'service_module_id'], 'service_module_assignment_unique');
            $table->index(['service_id', 'is_active', 'sort_order', 'id'], 'service_module_assignments_public_order');
        });

        Schema::create('service_packages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('name_fa')->nullable();
            foreach (['summary', 'audience', 'duration'] as $field) {
                $table->string($field)->nullable();
                $table->string($field.'_fa')->nullable();
            }
            $table->unsignedBigInteger('base_amount')->nullable();
            $table->boolean('is_recommended')->default(false);
            $table->boolean('is_active')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['service_id', 'is_active', 'sort_order', 'id'], 'service_packages_public_order');
        });

        Schema::create('service_package_modules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('service_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_module_assignment_id')->index('package_modules_assignment_index')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->unsignedSmallInteger('included_quantity')->default(0);
            $table->boolean('is_required')->default(false);
            $table->timestamps();
            $table->unique(['service_package_id', 'service_module_assignment_id'], 'service_package_module_unique');
        });

        foreach (['faq' => 'faqs', 'project' => 'projects', 'technology' => 'technologies', 'related_service' => 'services'] as $related => $target) {
            Schema::create('service_'.$related, function (Blueprint $table) use ($related, $target): void {
                $table->foreignId('service_id')->constrained()->cascadeOnDelete();
                $table->foreignId($related.'_id')->index()->constrained($target)->cascadeOnDelete();
                $table->primary(['service_id', $related.'_id']);
            });
        }

        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->foreignId('service_id')->nullable()->index()->constrained()->nullOnDelete();
            $table->string('inquiry_status', 20)->nullable();
            $table->index(['inquiry_status', 'created_at'], 'contact_messages_inquiry_inbox_index');
            $table->string('phone', 40)->nullable();
            $table->string('business', 160)->nullable();
            $table->string('locale', 2)->nullable();
            $table->string('currency', 8)->nullable();
            $table->unsignedBigInteger('estimated_amount')->nullable();
            $table->unsignedBigInteger('monthly_amount')->nullable();
            $table->json('configuration')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->dropForeign(['service_id']);
            $table->dropIndex(['service_id']);
            $table->dropIndex('contact_messages_inquiry_inbox_index');
            $table->dropColumn(['service_id', 'inquiry_status', 'phone', 'business', 'locale', 'currency', 'estimated_amount', 'monthly_amount', 'configuration']);
        });

        foreach (['service_related_service', 'service_technology', 'service_project', 'service_faq', 'service_package_modules', 'service_packages', 'service_module_assignments', 'service_module_conflicts', 'service_module_dependencies', 'service_modules', 'service_module_categories'] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::table('services', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $columns = ['slug', 'base_amount', 'currency', 'online_pricing', 'image_path', 'icon', 'detail_sections'];
            foreach (['subtitle', 'value_proposition', 'image_alt', 'seo_title', 'seo_description', 'overview'] as $field) {
                $columns[] = $field;
                $columns[] = $field.'_fa';
            }
            $table->dropColumn($columns);
        });
    }
};
