<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iphone_models', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100); // Contoh: iPhone 14 Pro
            $table->string('storage', 30); // Contoh: 128GB, 256GB, 512GB
            $table->unsignedInteger('daily_price'); // Tarif sewa per hari (Rp)
            $table->unsignedInteger('weekly_price')->nullable(); // Tarif paket mingguan (opsional)
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['name', 'storage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iphone_models');
    }
};