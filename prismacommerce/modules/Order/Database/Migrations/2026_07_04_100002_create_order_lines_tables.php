<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table): void {
            $table->id();
            $table->publicId();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('variant_id')->index();
            $table->string('sku')->nullable();
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('unit_price_minor');
            $table->unsignedBigInteger('line_subtotal_minor');
            $table->char('currency', 3);
            $table->json('snapshot');
            $table->timestamps();
        });

        Schema::create('order_status_history', function (Blueprint $table): void {
            $table->id();
            $table->publicId();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->string('actor')->nullable();
            $table->string('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('order_refunds', function (Blueprint $table): void {
            $table->id();
            $table->publicId();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->unsignedBigInteger('amount_minor');
            $table->char('currency', 3);
            $table->string('reason')->nullable();
            $table->string('status')->default('requested')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_refunds');
        Schema::dropIfExists('order_status_history');
        Schema::dropIfExists('order_items');
    }
};
