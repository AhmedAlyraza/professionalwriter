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
        Schema::table('order_infos', function (Blueprint $table) {
            $table->string('subject_area')->nullable();
            $table->string('your_topic')->nullable();
            $table->json('attach_files')->nullable();
            $table->string('academic_level')->nullable();
            $table->string('writing_style')->nullable();
            $table->string('preferred_language')->nullable();
            $table->string('required_references')->nullable();
            $table->longText('detailed_instructions')->nullable();
            $table->string('find_us')->nullable();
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