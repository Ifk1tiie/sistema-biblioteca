<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('students', 'document_verified_at')) {
            Schema::table('students', function (Blueprint $table) {
                $table->timestamp('document_verified_at')
                    ->nullable()
                    ->after('document_number');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('students', 'document_verified_at')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropColumn('document_verified_at');
            });
        }
    }
};
