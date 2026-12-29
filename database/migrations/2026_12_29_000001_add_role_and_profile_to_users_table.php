<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 24)->default('customer')->after('email');
            $table->string('phone', 32)->nullable()->after('role');
            $table->string('vehicle_model', 100)->nullable()->after('phone');
            $table->string('vehicle_plate', 24)->nullable()->after('vehicle_model');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['role', 'phone', 'vehicle_model', 'vehicle_plate']);
        });
    }
};
