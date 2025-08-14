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
        Schema::create('beds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sector_id')->constrained()->onDelete('cascade');
            $table->string('number'); // Número do leito
            $table->enum('type', ['clinico', 'cirurgico', 'uti_adulto', 'uti_pediatrico', 'isolamento']); // Tipo de leito
            $table->enum('status', ['disponivel', 'ocupado', 'limpeza', 'manutencao', 'bloqueado'])->default('disponivel');
            $table->text('observations')->nullable(); // Observações sobre o leito
            $table->json('equipment')->nullable(); // Equipamentos disponíveis no leito (JSON)
            $table->boolean('active')->default(true);
            $table->timestamps();
            
            $table->unique(['sector_id', 'number']); // Número único por setor
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beds');
    }
};
