<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no')->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('complain_type_id')->nullable()->constrained('ticket_complain_types')->nullOnDelete();
            $table->foreignId('pop_id')->nullable()->constrained('pop_branches')->nullOnDelete();
            $table->foreignId('area_id')->nullable()->constrained('pop_areas')->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('priority')->default('medium');
            $table->string('status')->default('pending');
            $table->text('issues');
            $table->text('actual_work')->nullable();
            $table->integer('percentage')->default(0);
            $table->text('note')->nullable();
            $table->string('ticket_for')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
