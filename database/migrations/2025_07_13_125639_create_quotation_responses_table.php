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
        Schema::create('quotation_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quotation_id')->constrained()->onDelete('cascade');
            $table->foreignId('business_id')->constrained()->onDelete('cascade'); // the vendor replying
            $table->text('response')->nullable(); // e.g., message or part description
            $table->decimal('price_offer', 15, 2);
            $table->enum('status', ['pending', 'accepted', 'declined'])->default('pending');
            $table->json('attachments')->nullable(); // images, PDFs, etc.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotation_responses');
    }
};
