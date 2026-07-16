<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Role: admin, pimpinan, user. Default: user
            $table->enum('role', ['admin', 'pimpinan', 'user'])->default('user')->after('email');
        });

        Schema::table('archives', function (Blueprint $table) {
            // Visibility: public, private. Default: private
            $table->enum('visibility', ['public', 'private'])->default('private')->after('file_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        Schema::table('archives', function (Blueprint $table) {
            $table->dropColumn('visibility');
        });
    }
};
