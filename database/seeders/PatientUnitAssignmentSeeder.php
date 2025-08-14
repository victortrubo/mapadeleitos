<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PatientUnitAssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all existing patients
        $patients = \App\Models\Patient::all();
        
        foreach ($patients as $patient) {
            // Create assignment for each patient with their current unit
            if ($patient->unit_id) {
                \App\Models\PatientUnitAssignment::firstOrCreate([
                    'patient_id' => $patient->id,
                    'unit_id' => $patient->unit_id,
                ], [
                    'assigned_at' => $patient->created_at ?? now(),
                ]);
            }
        }
        
        $this->command->info('Created unit assignments for existing patients');
    }
}
