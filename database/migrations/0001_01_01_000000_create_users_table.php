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
        // Tabla de roles
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // super_administrador, administrador, usuario
            $table->string('description')->nullable();
            $table->timestamps();
            $table->softDeletes(); // Habilita soft deletes
        });

        // Tabla de permisos
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // ver_suscripciones, gestionar_usuarios, etc.
            $table->string('description')->nullable();
            $table->timestamps();
            $table->softDeletes(); // Habilita soft deletes
        });

        // Tabla pivot de roles y permisos
        Schema::create('role_permission', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            $table->foreignId('permission_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('uuid',191)->unique();
            $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
            $table->string('firstname');
            $table->string('lastname');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('phone')->nullable();
            $table->string('password');
            $table->string('picture')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        // Tabla de suscripciones
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('plan')->default('basic'); // básico, avanzado, premium
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['active', 'inactive', 'expired'])->default('active');
            $table->timestamps();
            $table->softDeletes(); // Habilita soft deletes
        });

        // Tabla de servicios de internet
        Schema::create('internet_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('service_name');
            $table->int('speed', 5, 2); // Velocidad en Mbps
            $table->int('price', 8, 2);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes(); // Habilita soft deletes
        });

        // Tabla pivot de suscripciones y servicios de internet
        Schema::create('subscription_internet_service', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id')->constrained()->onDelete('cascade');
            $table->foreignId('internet_service_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        // Tabla de tokens de reseteo de contraseña
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary(); // El correo electrónico como clave primaria
            $table->string('token'); // El token de reseteo de contraseña
            $table->timestamp('created_at')->nullable(); // Fecha de creación del token
        });

        // Tabla de sesiones
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary(); // ID de la sesión
            $table->foreignId('user_id')->nullable()->index(); // ID del usuario (opcional)
            $table->string('ip_address', 45)->nullable(); // Dirección IP
            $table->text('user_agent')->nullable(); // Agente de usuario
            $table->longText('payload'); // Información de la sesión
            $table->integer('last_activity')->index(); // Última actividad de la sesión
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('subscription_internet_service');
        Schema::dropIfExists('internet_services');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('users');
        Schema::dropIfExists('role_permission');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
