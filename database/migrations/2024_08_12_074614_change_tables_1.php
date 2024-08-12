<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('id')->constrained('service_categories')->cascadeOnDelete();
            $table->string('meta_description')->nullable()->after('is_active');
            $table->string('meta_title')->nullable()->after('is_active');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->string('meta_description')->nullable()->after('is_featured');
            $table->string('meta_title')->nullable()->after('is_featured');
            $table->dropColumn('short_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};