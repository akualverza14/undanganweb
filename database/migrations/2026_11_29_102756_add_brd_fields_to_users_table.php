<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('no_whatsapp', 25)->unique()->nullable()->after('email');
            $table->enum('role', ['admin', 'customer'])->default('customer')->after('password');
            $table->unsignedInteger('kuota')->default(0)->after('role');
            $table->boolean('status')->default(true)->after('kuota');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['no_whatsapp', 'role', 'kuota', 'status']);
        });
    }
};