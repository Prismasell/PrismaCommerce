<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tax_rates', function (Blueprint $table): void {
            $table->id();
            $table->publicId();
            $table->foreignId('tax_zone_id')->constrained('tax_zones')->cascadeOnDelete();
            $table->string('tax_class')->default('standard');
            $table->string('name');
            $table->decimal('rate', 8, 5)->default(0);
            $table->boolean('inclusive')->default(false);
            $table->integer('priority')->default(0);
            $table->timestamps();

            $table->index(['tax_zone_id', 'tax_class']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tax_rates');
    }
};
