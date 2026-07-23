<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotspot_voucher_batches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('profile_id')->nullable()->constrained('hotspot_profiles')->nullOnDelete();
            $table->integer('total_vouchers');
            $table->integer('voucher_length')->default(6);
            $table->string('prefix')->nullable();
            $table->integer('duration_value');
            $table->string('duration_unit');
            $table->decimal('price', 10, 2)->default(0);
            $table->string('status')->default('active');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotspot_voucher_batches');
    }
};
