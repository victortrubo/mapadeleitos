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
        // Add unit_id to users table if it doesn't exist
        if (!Schema::hasColumn('users', 'unit_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('unit_id')->nullable()->after('id')->constrained('units')->onDelete('set null');
                $table->index('unit_id');
            });
        }

        // Add unit_id to sectors table
        if (!Schema::hasColumn('sectors', 'unit_id')) {
            Schema::table('sectors', function (Blueprint $table) {
                $table->foreignId('unit_id')->nullable()->after('id')->constrained('units')->onDelete('cascade');
                $table->index(['unit_id', 'active']);
            });
        }

        // Add unit_id to beds table (through sector relationship, but direct for performance)
        if (!Schema::hasColumn('beds', 'unit_id')) {
            Schema::table('beds', function (Blueprint $table) {
                $table->foreignId('unit_id')->nullable()->after('id')->constrained('units')->onDelete('cascade');
                $table->index(['unit_id', 'status']);
            });
        }

        // Add unit_id to patients table
        if (!Schema::hasColumn('patients', 'unit_id')) {
            Schema::table('patients', function (Blueprint $table) {
                $table->foreignId('unit_id')->nullable()->after('id')->constrained('units')->onDelete('cascade');
                $table->index(['unit_id', 'status']);
            });
        }

        // Add unit_id to patient_movements table
        if (!Schema::hasColumn('patient_movements', 'unit_id')) {
            Schema::table('patient_movements', function (Blueprint $table) {
                $table->foreignId('unit_id')->nullable()->after('id')->constrained('units')->onDelete('cascade');
                $table->index(['unit_id', 'movement_date']);
            });
        }

        // Add unit_id to alerts table
        if (!Schema::hasColumn('alerts', 'unit_id')) {
            Schema::table('alerts', function (Blueprint $table) {
                $table->foreignId('unit_id')->nullable()->after('id')->constrained('units')->onDelete('cascade');
                $table->index(['unit_id', 'status', 'priority']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alerts', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropIndex(['unit_id', 'status', 'priority']);
            $table->dropColumn('unit_id');
        });

        Schema::table('patient_movements', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropIndex(['unit_id', 'movement_date']);
            $table->dropColumn('unit_id');
        });

        Schema::table('patients', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropIndex(['unit_id', 'status']);
            $table->dropColumn('unit_id');
        });

        Schema::table('beds', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropIndex(['unit_id', 'status']);
            $table->dropColumn('unit_id');
        });

        Schema::table('sectors', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropIndex(['unit_id', 'active']);
            $table->dropColumn('unit_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropIndex(['unit_id']);
            $table->dropColumn('unit_id');
        });
    }
};