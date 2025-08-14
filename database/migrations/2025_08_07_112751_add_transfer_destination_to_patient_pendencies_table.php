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
        Schema::table('patient_pendencies', function (Blueprint $table) {
            $table->unsignedBigInteger('transfer_destination_id')->nullable()->after('pendency_type_id');
            $table->foreign('transfer_destination_id')->references('id')->on('transfer_destinations')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patient_pendencies', function (Blueprint $table) {
            $table->dropForeign(['transfer_destination_id']);
            $table->dropColumn('transfer_destination_id');
        });
    }
};