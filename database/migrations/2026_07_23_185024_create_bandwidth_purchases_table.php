<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bandwidth_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('upstream_id')->nullable()->constrained('bandwidth_upstreams')->nullOnDelete();
            $table->foreignId('item_id')->nullable()->constrained('bandwidth_items')->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('bandwidth_categories')->nullOnDelete();
            $table->string('invoice_no')->unique();
            $table->decimal('amount', 12, 2);
            $table->string('bandwidth_amount')->nullable();
            $table->date('purchase_date');
            $table->date('expiry_date')->nullable();
            $table->text('remarks')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bandwidth_purchases');
    }
};
