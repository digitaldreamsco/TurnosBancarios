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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('subdomain')->unique();
            $table->string('name');
            $table->string('logo')->nullable();
            $table->string('database_name')->unique();
            $table->string('database_host')->default('127.0.0.1');
            $table->string('database_port')->default('3306');
            $table->string('database_username');
            $table->string('database_password')->nullable();
            $table->string('plan')->default('basic'); // basic, premium, enterprise
            $table->enum('status', ['active', 'suspended', 'trial', 'cancelled'])->default('trial');
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->json('settings')->nullable(); // JSON para configuraciones personalizadas
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
