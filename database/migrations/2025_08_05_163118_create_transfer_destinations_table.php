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
        Schema::create('transfer_destinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('network_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->enum('type', ['hospital', 'upa', 'clinica', 'posto_saude', 'centro_especializado', 'home_care', 'outro']);
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('email')->nullable();
            $table->json('specialities')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            
            $table->index(['network_id', 'active']);
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfer_destinations');
    }
};
