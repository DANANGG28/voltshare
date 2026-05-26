<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('phone', 20)->nullable();
            $table->string('address')->nullable();
            $table->string('district', 100)->nullable()->index();
            $table->string('pln_meter_no', 50)->nullable()->unique();
            $table->string('bank_name', 50)->nullable();
            $table->string('bank_account_no', 50)->nullable();
            $table->string('bank_account_name', 100)->nullable();
            $table->string('ktp_path')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
