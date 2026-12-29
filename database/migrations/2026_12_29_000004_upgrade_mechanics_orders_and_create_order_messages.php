<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mechanics', function (Blueprint $table): void {
            $table->string('photo_path')->nullable()->after('phone');
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->string('image_path')->nullable()->after('description');
        });

        Schema::table('users', function (Blueprint $table): void {
            if (Schema::hasColumns('users', ['vehicle_model', 'vehicle_plate'])) {
                $table->dropColumn(['vehicle_model', 'vehicle_plate']);
            }
        });

        Schema::table('transactions', function (Blueprint $table): void {
            if (Schema::hasColumns('transactions', ['vehicle_model', 'vehicle_plate'])) {
                $table->dropColumn(['vehicle_model', 'vehicle_plate']);
            }
        });

        Schema::create('order_messages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('sender_role', 24)->default('customer');
            $table->text('message');
            $table->timestamps();

            $table->index(['transaction_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_messages');

        Schema::table('transactions', function (Blueprint $table): void {
            $table->string('vehicle_model', 100)->nullable()->after('customer_phone');
            $table->string('vehicle_plate', 24)->nullable()->after('vehicle_model');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->string('vehicle_model', 100)->nullable()->after('phone');
            $table->string('vehicle_plate', 24)->nullable()->after('vehicle_model');
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->dropColumn('image_path');
        });

        Schema::table('mechanics', function (Blueprint $table): void {
            $table->dropColumn('photo_path');
        });
    }
};
