<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settlements', function (Blueprint $table) {
            $table->id();
            $table->string('period', 7)->index();
            $table->foreignId('prosumer_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('total_kwh', 14, 4)->default(0);
            $table->bigInteger('gross_amount')->default(0);
            $table->bigInteger('platform_fee')->default(0);
            $table->bigInteger('toll_fee')->default(0);
            $table->bigInteger('net_payout')->default(0);
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['period', 'prosumer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settlements');
    }
};
