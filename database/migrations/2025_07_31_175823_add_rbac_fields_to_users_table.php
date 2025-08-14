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
        Schema::table('users', function (Blueprint $table) {
            $table->string('cpf')->unique()->nullable()->after('email');
            $table->string('coren')->nullable()->after('cpf'); // Professional registration for nurses
            $table->string('crm')->nullable()->after('coren'); // Professional registration for doctors
            $table->string('phone')->nullable()->after('crm');
            $table->string('department')->nullable()->after('phone');
            $table->boolean('active')->default(true)->after('department');
            $table->timestamp('last_login')->nullable()->after('active');
            $table->json('preferences')->nullable()->after('last_login'); // User preferences like theme, notifications, etc.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'cpf', 'coren', 'crm', 'phone', 'department', 
                'active', 'last_login', 'preferences'
            ]);
        });
    }
};