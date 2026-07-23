<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pop_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pop_id')->constrained('pop_branches')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('type');
            $table->text('description')->nullable();
            $table->date('transaction_date');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pop_transactions');
    }
};
