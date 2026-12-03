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
    Schema::create('teacher_ai_work', function (Blueprint $table) {
    $table->id();

    $table->foreignId('teacher_id')
        ->constrained('teachers')
        ->cascadeOnDelete();

    $table->foreignId('test_template_id')
        ->nullable()
        ->constrained('test_templates')
        ->cascadeOnDelete();


    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_ai_work');
    }
};
