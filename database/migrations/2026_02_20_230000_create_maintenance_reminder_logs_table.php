<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_reminder_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id')->nullable()->constrained('subscriptions')->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('email')->nullable();
            $table->unsignedSmallInteger('days_before')->default(0);
            $table->dateTime('due_at')->nullable();
            $table->dateTime('sent_at')->nullable();
            $table->string('channel')->default('mail');
            $table->string('status')->default('sent');
            $table->text('error')->nullable();
            $table->timestamps();

            $table->index(['status', 'sent_at']);
            $table->index(['subscription_id', 'days_before']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_reminder_logs');
    }
};
