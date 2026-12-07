<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('external_libraries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('institution', 150)->nullable();
            $table->string('contact_person', 150)->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('address', 255)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('interlibrary_loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('external_library_id')->constrained('external_libraries')->restrictOnDelete();
            $table->string('book_title', 200);
            $table->string('author', 150)->nullable();
            $table->string('isbn', 30)->nullable();
            $table->text('reason')->nullable();
            $table->date('request_date');
            $table->date('loan_date')->nullable();
            $table->date('return_date')->nullable();
            $table->string('status', 20)->default('pendiente');
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('request_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interlibrary_loans');
        Schema::dropIfExists('external_libraries');
    }
};
