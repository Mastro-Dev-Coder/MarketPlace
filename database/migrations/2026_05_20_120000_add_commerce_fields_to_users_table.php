<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('avatar_path')->nullable()->after('password');
            $table->boolean('is_admin')->default(false)->after('remember_token');
            $table->boolean('is_suspended')->default(false)->after('is_admin');
            $table->timestamp('last_seen_at')->nullable()->after('is_suspended');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone','avatar_path','is_admin','is_suspended','last_seen_at']);
        });
    }
};
