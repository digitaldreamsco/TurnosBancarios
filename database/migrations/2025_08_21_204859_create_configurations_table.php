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
        Schema::create('configurations', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // smtp_host, smtp_port, firebase_config, etc.
            $table->text('value'); // Valor de la configuración
            $table->string('type')->default('string'); // string, json, boolean, integer
            $table->boolean('is_encrypted')->default(false); // Para datos sensibles
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configurations');
    }
};
