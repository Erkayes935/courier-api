<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Contoh: KUR-001
            $table->string('name')->index();
            $table->string('email')->unique();
            $table->string('phone', 20)->unique();
            $table->enum('vehicle_type', ['motorcycle', 'car', 'van', 'truck'])->default('motorcycle');
            $table->string('license_plate', 15)->nullable();
            $table->unsignedTinyInteger('level')->default(1)->index(); // Level 1 - 5
            $table->boolean('is_active')->default(true);
            $table->timestamp('registered_at')->useCurrent()->index(); // Tanggal didaftarkan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('couriers');
    }
};
