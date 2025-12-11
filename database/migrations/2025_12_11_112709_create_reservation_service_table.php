<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservation_service', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('service_id')
                ->constrained()
                ->onDelete('cascade');

            $table->unsignedInteger('quantity')->default(1);

            $table->timestamps();

            $table->unique(['reservation_id', 'service_id']); // 1 fila x serv
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservation_service');
    }
};

