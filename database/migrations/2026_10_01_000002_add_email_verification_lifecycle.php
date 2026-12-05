<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('verification_due_at')->nullable()->index();
            $table->timestamp('verification_reminded_at')->nullable();
            $table->softDeletes();
        });
        // Existing users receive a full month, regardless of their account age.
        DB::table('users')->whereNull('email_verified_at')->update([
            'verification_due_at' => now()->addMonthNoOverflow(),
        ]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['verification_due_at']);
            $table->dropColumn(['verification_due_at', 'verification_reminded_at', 'deleted_at']);
        });
    }
};
