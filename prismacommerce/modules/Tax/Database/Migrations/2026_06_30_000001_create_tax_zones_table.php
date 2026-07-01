<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tax_zones', function (Blueprint $table): void {
            $table->id();
            $table->publicId();
            $table->string('name');
            $table->char('country_code', 2);
            $table->string('region')->nullable();
            $table->integer('priority')->default(0);
            $table->timestamps();

            $table->index(['country_code', 'region']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tax_zones');
    }
};
