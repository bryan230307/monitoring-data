<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nim')->nullable()->after('email');
            $table->string('program_studi')->nullable()->after('nim');
            $table->string('tempat_lahir')->nullable()->after('program_studi');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('no_telepon', 20)->nullable()->after('tanggal_lahir');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nim', 'program_studi', 'tempat_lahir', 'tanggal_lahir', 'no_telepon']);
        });
    }
};