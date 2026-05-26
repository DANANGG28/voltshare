<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 32)->unique();
            $table->foreignId('listing_id')->constrained('energy_listings')->cascadeOnDelete();
            $table->foreignId('consumer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('prosumer_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('kwh_amount', 12, 4);
            $table->bigInteger('price_per_kwh');
            $table->bigInteger('subtotal');
            $table->bigInteger('platform_fee');
            $table->bigInteger('toll_fee');
            $table->bigInteger('total');
            $table->string('status', 30)->default('pending_payment')->index();
            $table->string('xendit_invoice_id')->nullable()->index();
            $table->string('xendit_invoice_url')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('settled_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['consumer_id', 'status']);
            $table->index(['prosumer_id', 'status']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
