<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('renters', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('phone', 25);
            $table->string('email', 120)->nullable();
            $table->text('address');
            $table->enum('identity_type', ['KTP', 'SIM', 'KTM', 'PASPOR'])->default('KTP');
            $table->string('identity_number', 50);
            $table->enum('status', ['aktif', 'diblokir'])->default('aktif');
            $table->timestamps();

            $table->index(['name', 'phone', 'identity_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('renters');
    }
};