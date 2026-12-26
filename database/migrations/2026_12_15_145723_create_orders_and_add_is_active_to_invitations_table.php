<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('invitations') && !Schema::hasColumn('invitations', 'is_active')) {
            Schema::table('invitations', function (Blueprint $table) {
                $table->boolean('is_active')->default(false)->after('slug');
            });
        }

        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->string('invoice_code')->unique();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
                $table->foreignId('template_id')->nullable()->constrained('templates')->nullOnDelete();
                $table->unsignedBigInteger('base_price')->default(0);
                $table->unsignedSmallInteger('unique_code')->default(0);
                $table->unsignedBigInteger('amount');
                $table->string('status')->default('pending'); // pending | active | cancelled
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');

        if (Schema::hasTable('invitations') && Schema::hasColumn('invitations', 'is_active')) {
            Schema::table('invitations', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }
    }
};