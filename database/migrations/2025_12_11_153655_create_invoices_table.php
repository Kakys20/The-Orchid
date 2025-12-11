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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reservation_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('invoice_number')->unique();
            $table->decimal('total_amount', 10, 2);
            $table->timestamp('issued_At')->nullable();

            $table->enum('payment_status', ['pending', 'paid', 'cancelled'])
                ->default('pending');
                
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
