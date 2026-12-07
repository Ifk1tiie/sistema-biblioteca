<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_signatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->unique()->constrained()->restrictOnDelete();
            $table->text('signature');
            $table->string('key_fingerprint', 64);
            $table->string('algorithm', 24);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_signatures');
    }
};
