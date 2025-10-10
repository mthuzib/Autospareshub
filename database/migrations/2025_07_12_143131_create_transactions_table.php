<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('transaction_id')->unique(); // e.g. UUID or reference code
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('business_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['order_payment', 'top_up', 'withdrawal', 'refund'])->index();
            $table->decimal('amount', 15, 2);
            $table->enum('status', ['pending', 'success', 'failed'])->default('pending')->index();
            $table->string('payment_method')->nullable(); // e.g. 'mtn', 'airtel', 'wallet', etc.
            $table->text('notes')->nullable(); // optional message or failure reason
            $table->timestamp('confirmed_at')->nullable(); // if marked as completed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
