<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('energy_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prosumer_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('total_kwh', 12, 4);
            $table->decimal('remaining_kwh', 12, 4);
            $table->bigInteger('price_per_kwh');
            $table->string('status', 30)->default('active')->index();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['prosumer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('energy_listings');
    }
};
