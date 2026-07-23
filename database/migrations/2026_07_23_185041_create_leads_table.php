<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email')->nullable();
            $table->string('phone');
            $table->text('address')->nullable();
            $table->string('service_interest')->nullable();
            $table->string('source')->nullable();
            $table->string('campaign_source')->nullable();
            $table->string('status')->default('new');
            $table->string('priority')->default('medium');
            $table->string('interest_level')->nullable();
            $table->integer('lead_score')->default(0);
            $table->timestamp('first_contacted_at')->nullable();
            $table->timestamp('last_contacted_at')->nullable();
            $table->boolean('follow_up_required')->default(false);
            $table->integer('follow_up_count')->default(0);
            $table->date('estimated_close_date')->nullable();
            $table->text('feedback')->nullable();
            $table->text('internal_notes')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
