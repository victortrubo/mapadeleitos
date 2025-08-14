<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sector;
use App\Models\Bed;
use App\Models\Patient;
use App\Models\PatientMovement;
use Carbon\Carbon;

class HospitalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Sectors
        $sectors = [
            [
                'name' => 'Ala Vermelha',
                'code' => 'AV',
                'description' => 'Setor de emergência e casos críticos',
                'color' => '#dc3545',
                'active' => true
            ],
            [
                'name' => 'Ala Amarela',
                'code' => 'AM',
                'description' => 'Setor de observação e casos moderados',
                'color' => '#ffc107',
                'active' => true
            ],
            [
                'name' => 'UTI Adulto',
                'code' => 'UTI-A',
                'description' => 'Unidade de Terapia Intensiva para adultos',
                'color' => '#6f42c1',
                'active' => true
            ],
            [
                'name' => 'UTI Pediátrica',
                'code' => 'UTI-P',
                'description' => 'Unidade de Terapia Intensiva pediátrica',
                'color' => '#20c997',
                'active' => true
            ],
            [
                'name' => 'Clínica Médica',
                'code' => 'CM',
                'description' => 'Internação para tratamento clínico',
                'color' => '#007bff',
                'active' => true
            ]
        ];

        foreach ($sectors as $sectorData) {
            $sector = Sector::create($sectorData);
            
            // Create beds for each sector
            $bedCount = match($sector->code) {
                'AV' => 15,
                'AM' => 20,
                'UTI-A' => 10,
                'UTI-P' => 6,
                'CM' => 25,
                default => 10
            };
            
            for ($i = 1; $i <= $bedCount; $i++) {
                $bedType = match($sector->code) {
                    'UTI-A', 'UTI-P' => str_contains($sector->code, 'A') ? 'uti_adulto' : 'uti_pediatrico',
                    'AV' => 'clinico',
                    'AM' => 'clinico',
                    'CM' => rand(0, 1) ? 'clinico' : 'cirurgico',
                    default => 'clinico'
                };
                
                $status = ['disponivel', 'ocupado', 'limpeza', 'manutencao'][array_rand(['disponivel', 'ocupado', 'limpeza', 'manutencao'], 1)];
                // More beds available than occupied
                $status = rand(1, 10) <= 6 ? 'disponivel' : $status;
                
                Bed::create([
                    'sector_id' => $sector->id,
                    'number' => str_pad($i, 2, '0', STR_PAD_LEFT),
                    'type' => $bedType,
                    'status' => $status,
                    'observations' => null,
                    'equipment' => [
                        'monitor_cardiaco' => true,
                        'oximetro' => true,
                        'ventilador' => $bedType === 'uti_adulto' || $bedType === 'uti_pediatrico'
                    ],
                    'active' => true
                ]);
            }
        }
        
        // Create some sample patients
        $patients = [
            [
                'name' => 'João da Silva Santos',
                'cpf' => '12345678901',
                'cil' => 'CIL001',
                'gender' => 'masculino',
                'birth_date' => '1975-03-15',
                'phone' => '(11) 99999-1234',
                'address' => 'Rua das Flores, 123 - São Paulo, SP',
                'emergency_contact' => 'Maria Silva Santos',
                'emergency_phone' => '(11) 88888-5678',
                'admission_date' => now()->subDays(3),
                'main_diagnosis_cid10' => 'J44.1',
                'comorbidities' => 'Hipertensão, Diabetes',
                'responsible_doctor' => 'Dr. Carlos Medeiros',
                'observations' => 'Paciente estável, aguardando exames',
                'status' => 'internado'
            ],
            [
                'name' => 'Ana Paula Oliveira',
                'cpf' => '98765432100',
                'cil' => 'CIL002',
                'gender' => 'feminino',
                'birth_date' => '1989-07-22',
                'phone' => '(11) 77777-9999',
                'address' => 'Av. Paulista, 456 - São Paulo, SP',
                'emergency_contact' => 'Paulo Oliveira',
                'emergency_phone' => '(11) 66666-1111',
                'admission_date' => now()->subDays(1),
                'main_diagnosis_cid10' => 'O80.9',
                'comorbidities' => null,
                'responsible_doctor' => 'Dra. Fernanda Lima',
                'observations' => 'Pós-parto normal, evoluindo bem',
                'status' => 'internado'
            ],
            [
                'name' => 'Pedro Henrique Costa',
                'cpf' => '11122233344',
                'cil' => 'CIL003',
                'gender' => 'masculino',
                'birth_date' => '2018-12-10',
                'phone' => null,
                'address' => 'Rua dos Pinheiros, 789 - São Paulo, SP',
                'emergency_contact' => 'Lucia Costa',
                'emergency_phone' => '(11) 55555-2222',
                'admission_date' => now()->subHours(6),
                'main_diagnosis_cid10' => 'J20.9',
                'comorbidities' => null,
                'responsible_doctor' => 'Dr. Roberto Pinto',
                'observations' => 'Bronquiolite, necessita acompanhamento',
                'status' => 'internado'
            ]
        ];
        
        foreach ($patients as $patientData) {
            // Find an occupied bed to assign the patient
            $occupiedBed = Bed::where('status', 'ocupado')->inRandomOrder()->first();
            if ($occupiedBed) {
                $patientData['current_bed_id'] = $occupiedBed->id;
            }
            
            $patient = Patient::create($patientData);
            
            // Create admission movement
            if (isset($patientData['current_bed_id'])) {
                PatientMovement::create([
                    'patient_id' => $patient->id,
                    'movement_type' => 'admissao',
                    'from_bed_id' => null,
                    'to_bed_id' => $patientData['current_bed_id'],
                    'movement_date' => $patientData['admission_date'],
                    'reason' => 'Admissão hospitalar',
                    'responsible_user' => 'Sistema',
                    'observations' => 'Admissão inicial do paciente'
                ]);
            }
        }
    }
}
