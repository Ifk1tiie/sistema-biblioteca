<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interlibrary_loans', function (Blueprint $table) {
            $table->id();
            $table->string('book_title', 191);
            $table->string('book_author', 191)->nullable();
            $table->string('institution', 191);
            $table->string('requester_name', 191);
            $table->string('requester_email', 191)->nullable();
            $table->enum('direction', ['incoming', 'outgoing']);
            $table->date('requested_on');
            $table->date('due_on');
            $table->enum('status', ['pending', 'loaned', 'returned', 'cancelled'])->default('pending');
            $table->date('loaned_on')->nullable();
            $table->date('returned_on')->nullable();
            $table->date('cancelled_on')->nullable();
            $table->index(['status', 'requested_on']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interlibrary_loans');
    }
};
