<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Webmozart\Assert\Tests\StaticAnalysis\string;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');

            $table->string('document_number');
            $table->string('doc_type');
            $table->string('nationality');
            $table->date('birth_date');
            $table->date('issue_date')->nullable();
            $table->date('expiration_date');

            $table->string('address');
            $table->string('city');
            $table->string('postal_code');
            $table->string('residence_country');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};
