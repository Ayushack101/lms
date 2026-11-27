<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('pgsql')->create('rag_chunks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rag_document_id')
                ->constrained('rag_documents')
                ->cascadeOnDelete();

            $table->unsignedInteger('chunk_index');
            $table->unsignedInteger('page_number')->nullable();
            $table->text('content');
            $table->vector('embedding', dimensions: 1536);
            $table->unique(['rag_document_id', 'chunk_index']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('pgsql')->dropIfExists('rag_chunks');
    }
};
