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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nome completo
            $table->string('cpf', 11)->unique(); // CPF (apenas números)
            $table->string('cil')->nullable(); // CIL - Cartão de Identificação Local
            $table->enum('gender', ['masculino', 'feminino', 'outro']); // Sexo
            $table->date('birth_date'); // Data de nascimento
            $table->string('phone')->nullable(); // Telefone
            $table->text('address')->nullable(); // Endereço completo
            $table->string('emergency_contact')->nullable(); // Contato de emergência
            $table->string('emergency_phone')->nullable(); // Telefone do contato de emergência
            $table->foreignId('current_bed_id')->nullable()->constrained('beds')->onDelete('set null'); // Leito atual
            $table->datetime('admission_date')->nullable(); // Data de admissão
            $table->string('main_diagnosis_cid10')->nullable(); // Diagnóstico principal (CID-10)
            $table->text('comorbidities')->nullable(); // Comorbidades
            $table->string('responsible_doctor')->nullable(); // Médico responsável
            $table->text('observations')->nullable(); // Observações e pendências
            $table->enum('status', ['internado', 'alta', 'obito', 'transferido', 'evadido'])->default('internado');
            $table->datetime('discharge_date')->nullable(); // Data de alta/óbito/evasão
            $table->text('discharge_reason')->nullable(); // Motivo da alta/óbito
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
