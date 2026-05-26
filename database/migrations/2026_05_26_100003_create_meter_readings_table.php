<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('meter_readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('meter_id', 50)->index();
            $table->decimal('surplus_kwh', 10, 4);
            $table->timestamp('reading_at')->index();
            $table->json('raw_payload')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'reading_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meter_readings');
    }
};
