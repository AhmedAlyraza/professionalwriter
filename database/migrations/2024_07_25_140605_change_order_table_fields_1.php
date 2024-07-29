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
        Schema::create('order_infos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('type_of_paper')->nullable();
            $table->string('type_of_service')->nullable();
            $table->string('urgency')->nullable();
            $table->string('quality_level')->nullable();
            $table->string('no_of_pages')->nullable();
            $table->string('software_service')->nullable();
            $table->string('plagiarism_report')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};