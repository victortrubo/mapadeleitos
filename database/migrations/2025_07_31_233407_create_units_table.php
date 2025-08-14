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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique(); // UPA-01, UPA-02, etc.
            $table->text('description')->nullable();
            $table->string('address');
            $table->string('city');
            $table->string('state', 2);
            $table->string('zip_code', 10);
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('cnes')->nullable(); // Cadastro Nacional de Estabelecimentos de Saúde
            $table->json('configuration')->nullable(); // JSON para configurações específicas da unidade
            $table->boolean('active')->default(true);
            $table->timestamps();
            
            $table->index(['active', 'city']);
            $table->index('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};