<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('cip', 30)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->date('birth_date')->nullable();
            $table->string('career', 150);
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code', 30)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('specialty', 150)->nullable();
            $table->string('email')->nullable()->unique();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->foreignId('book_id')->constrained()->restrictOnDelete();
            $table->date('reservation_date');
            $table->unsignedSmallInteger('days_reserved')->default(7);
            $table->date('return_date');
            $table->string('status', 20)->default('solicitada');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['status', 'reservation_date']);
        });

        Schema::create('book_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 200);
            $table->string('author', 150)->nullable();
            $table->string('subject', 150)->nullable();
            $table->text('reason')->nullable();
            $table->string('status', 20)->default('pendiente');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_requests');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('students');
    }
};
