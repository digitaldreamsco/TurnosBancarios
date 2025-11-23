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
        Schema::create('surveys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->onDelete('cascade');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->constrained()->onDelete('cascade');
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            
            // Pregunta 1: Calificación general del servicio (1-5)
            $table->integer('service_rating')->comment('1=Muy Malo, 2=Malo, 3=Regular, 4=Bueno, 5=Excelente');
            
            // Pregunta 2: Tiempo de espera (1-5)
            $table->integer('wait_time_rating')->comment('1=Muy Largo, 2=Largo, 3=Aceptable, 4=Corto, 5=Muy Corto');
            
            // Pregunta 3: Atención del funcionario (1-5)
            $table->integer('staff_rating')->comment('1=Muy Mala, 2=Mala, 3=Regular, 4=Buena, 5=Excelente');
            
            // Pregunta 4: ¿Eligió correctamente el servicio?
            $table->boolean('correct_service')->comment('true=Sí, false=No');
            
            // Campos adicionales
            $table->text('comments')->nullable()->comment('Comentarios adicionales del cliente');
            $table->boolean('would_recommend')->default(true)->comment('¿Recomendaría el banco?');
            $table->integer('overall_experience')->comment('Experiencia general (1-10)');
            
            // Metadata
            $table->string('survey_channel')->default('web')->comment('web, email, sms, phone');
            $table->string('ip_address')->nullable()->comment('Dirección IP del usuario');
            $table->text('user_agent')->nullable()->comment('User agent del navegador');
            $table->timestamp('completed_at')->useCurrent();
            $table->timestamps();
            
            // Índices
            $table->index(['branch_id', 'created_at']);
            $table->index(['service_id', 'created_at']);
            $table->index(['service_rating', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surveys');
    }
};
