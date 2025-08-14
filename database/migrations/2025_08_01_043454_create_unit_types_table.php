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
        Schema::create('unit_types', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('display_name');
            $table->text('description')->nullable();
            $table->string('icon')->default('fas fa-hospital');
            $table->string('color')->default('#3B82F6');
            $table->json('configuration')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            
            $table->index(['active', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unit_types');
    }
};
