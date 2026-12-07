<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('borrower_type', 20);
            $table->enum('status', ['active', 'loaned', 'returned', 'cancelled', 'expired']);
            $table->unsignedSmallInteger('duration_days');
            $table->dateTime('reserved_at');
            $table->dateTime('pickup_expires_at');
            $table->dateTime('due_at');
            $table->dateTime('loaned_at')->nullable();
            $table->dateTime('returned_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->dateTime('expired_at')->nullable();
            $table->unsignedTinyInteger('open_slot')->nullable()
                ->storedAs("CASE WHEN status IN ('active', 'loaned') THEN 1 ELSE NULL END");
            $table->unique(['book_id', 'user_id', 'open_slot'], 'reservations_one_open_per_user_book');
            $table->index(['status', 'pickup_expires_at']);
            $table->index(['borrower_type', 'reserved_at']);
            $table->index('loaned_at');
            $table->index('returned_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
