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
            $table->string('subject_area')->nullable();
            $table->string('your_topic')->nullable();
            $table->json('attach_files')->nullable();
            $table->string('academic_level')->nullable();
            $table->string('writing_style')->nullable();
            $table->string('preferred_language')->nullable();
            $table->string('required_references')->nullable();
            $table->longText('detailed_instructions')->nullable();
            $table->string('find_us')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_infos');
    }
};