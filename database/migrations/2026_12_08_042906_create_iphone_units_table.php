<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iphone_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('iphone_model_id')
                  ->constrained('iphone_models')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->string('unit_code', 30)->unique(); // Contoh: IP14P-01
            $table->string('imei', 30)->unique();
            $table->string('color', 40); // Contoh: Deep Purple, Midnight
            $table->unsignedTinyInteger('battery_health')->default(100); // 1 - 100%
            $table->enum('physical_condition', ['mulus', 'lecet_wajar', 'perlu_cek'])->default('mulus');
            $table->enum('status', ['tersedia', 'disewa', 'perawatan'])->default('tersedia');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['unit_code', 'imei', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iphone_units');
    }
};