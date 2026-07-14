<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('search_documents', function (Blueprint $table): void {
            $table->id();
            $table->string('index')->index();
            $table->string('doc_id');
            $table->string('title');
            $table->text('body');
            $table->json('filters');
            $table->json('payload');
            $table->timestamps();

            $table->unique(['index', 'doc_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('search_documents');
    }
};
