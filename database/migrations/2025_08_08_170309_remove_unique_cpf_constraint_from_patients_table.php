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
        Schema::table('patients', function (Blueprint $table) {
            // Remover a constraint unique do CPF
            $table->dropUnique(['cpf']);
            
            // Adicionar constraint composta para CPF + unit_id
            // Isso permite o mesmo CPF em unidades diferentes, mas não na mesma unidade
            $table->unique(['cpf', 'unit_id'], 'unique_cpf_per_unit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            // Remover a constraint composta
            $table->dropUnique('unique_cpf_per_unit');
            
            // Restaurar a constraint unique original no CPF
            $table->unique('cpf');
        });
    }
};
