<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prices', function (Blueprint $table): void {
            $table->id();
            $table->publicId();
            $table->foreignId('price_list_id')->constrained('price_lists')->cascadeOnDelete();

            // Polymorphic priceable reference (e.g. a product variant public id).
            // Products attach later without a schema change.
            $table->string('priceable_type');
            $table->string('priceable_id');

            $table->char('currency', 3)->default('USD');
            $table->bigInteger('amount_minor')->default(0);
            $table->bigInteger('compare_at_minor')->nullable();
            $table->bigInteger('sale_minor')->nullable();
            $table->timestamp('sale_starts_at')->nullable();
            $table->timestamp('sale_ends_at')->nullable();
            $table->timestamps();

            $table->index(['priceable_type', 'priceable_id']);
            $table->unique(['price_list_id', 'priceable_type', 'priceable_id', 'currency'], 'prices_list_priceable_currency_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prices');
    }
};
