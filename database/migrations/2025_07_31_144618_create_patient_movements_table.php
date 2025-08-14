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
        Schema::create('patient_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->enum('movement_type', ['admissao', 'transferencia_interna', 'transferencia_externa', 'alta', 'obito', 'evasao']);
            $table->foreignId('from_bed_id')->nullable()->constrained('beds')->onDelete('set null'); // Leito de origem (para transferências)
            $table->foreignId('to_bed_id')->nullable()->constrained('beds')->onDelete('set null'); // Leito de destino
            $table->datetime('movement_date'); // Data e hora da movimentação
            $table->text('reason')->nullable(); // Motivo da movimentação
            $table->string('responsible_user')->nullable(); // Usuário responsável pela movimentação
            $table->text('observations')->nullable(); // Observações da movimentação
            $table->json('additional_data')->nullable(); // Dados adicionais em JSON
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_movements');
    }
};
