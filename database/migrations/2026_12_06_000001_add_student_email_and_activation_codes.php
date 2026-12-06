<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('email')->nullable()->unique()->after('career');
        });

        Schema::create('account_activation_codes', function (Blueprint $table) {
            $table->id();
            $table->string('person_type', 20);
            $table->unsignedBigInteger('person_id');
            $table->string('code_hash');
            $table->timestamp('expires_at');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
            $table->index(['person_type', 'person_id', 'used_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_activation_codes');
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->dropColumn('email');
        });
    }
};
