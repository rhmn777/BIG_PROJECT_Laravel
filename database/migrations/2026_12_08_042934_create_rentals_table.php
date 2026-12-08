<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('rental_code', 40)->unique(); // Contoh: RNT-20261208-001
            $table->foreignId('renter_id')
                  ->constrained('renters')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->foreignId('iphone_unit_id')
                  ->constrained('iphone_units')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->date('start_date');
            $table->date('due_date');
            $table->date('returned_date')->nullable();
            $table->unsignedInteger('rental_days')->default(1);
            $table->unsignedInteger('daily_rate_snapshot'); // Mengunci tarif saat transaksi dibuat
            $table->unsignedInteger('late_fee')->default(0);
            $table->unsignedInteger('total_amount')->default(0);
            $table->enum('status', ['sedang_disewa', 'selesai', 'terlambat'])->default('sedang_disewa');
            $table->text('return_notes')->nullable();
            $table->timestamps();

            $table->index(['rental_code', 'status', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};