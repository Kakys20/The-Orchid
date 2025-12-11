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
    Schema::create('rooms', function (Blueprint $table) {
        $table->id();
        $table->string('number');
        $table->string('floor')->nullable();
        $table->enum('status', ['available', 'occupied', 'maintenance'])
            ->default('available');
        $table->foreignId('room_type_id')
            ->nullable()
            ->constrained('room_types')
            ->nullOnDelete();

        $table->text('notes')->nullable();
        $table->timestamps();
});

}



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
