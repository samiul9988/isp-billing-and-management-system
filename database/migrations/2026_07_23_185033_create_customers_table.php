<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('username')->unique();
            $table->string('fullname');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('nid')->nullable();
            $table->text('address')->nullable();
            $table->decimal('lat', 10, 8)->nullable();
            $table->decimal('lng', 11, 8)->nullable();
            $table->foreignId('pop_id')->nullable()->constrained('pop_branches')->nullOnDelete();
            $table->foreignId('area_id')->nullable()->constrained('pop_areas')->nullOnDelete();
            $table->foreignId('sub_area_id')->nullable()->constrained('pop_sub_areas')->nullOnDelete();
            $table->foreignId('package_id')->nullable()->constrained('packages')->nullOnDelete();
            $table->string('connection_type')->nullable();
            $table->string('billing_type')->nullable();
            $table->string('billing_cycle')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->decimal('con_charge', 12, 2)->default(0);
            $table->decimal('liabilities', 12, 2)->default(0);
            $table->boolean('auto_recharge')->default(false);
            $table->string('status')->default('active');
            $table->date('expires_at')->nullable();
            $table->date('connected_at')->nullable();
            $table->text('remarks')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
