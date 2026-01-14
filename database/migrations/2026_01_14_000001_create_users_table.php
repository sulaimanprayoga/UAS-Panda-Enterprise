<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            // Match the document's table structure as close as possible
            $table->increments('id');

            $table->string('email', 255)->nullable()->collation('utf8mb4_general_ci');

            // NOTE: Document column name is "hashed_password".
            // We store an encrypted password string here to allow decrypting on login (per requirement).
            $table->string('hashed_password', 255)->collation('utf8mb4_general_ci');

            $table->timestamp('created_at')->useCurrent();

            $table->string('reset_token', 255)->nullable()->collation('utf8mb4_general_ci');

            $table->unique('email');
            $table->index('email', 'idx_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
