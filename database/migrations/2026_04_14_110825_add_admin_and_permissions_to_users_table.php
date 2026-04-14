<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false); // False by default for new signups
            $table->boolean('can_use_device1')->default(true); 
            $table->boolean('can_use_device2')->default(false); // Let's default Fan to OFF for new users
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_admin', 'can_use_device1', 'can_use_device2']);
        });
    }
};
