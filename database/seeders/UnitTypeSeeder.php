<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UnitType;

class UnitTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $unitTypes = [
            [
                'code' => 'hospital',
                'name' => 'Hospital',
                'display_name' => 'Hospital Geral',
                'description' => 'Hospital de média e alta complexidade com internação e cirurgias',
                'icon' => 'fas fa-hospital',
                'color' => '#2563EB',
                'configuration' => [
                    'has_emergency' => true,
                    'has_surgery' => true,
                    'has_icu' => true,
                    'max_capacity' => 500,
                    'specialties' => ['clinica_medica', 'cirurgia', 'pediatria', 'ginecologia', 'ortopedia']
                ]
            ],
            [
                'code' => 'upa',
                'name' => 'UPA',
                'display_name' => 'Unidade de Pronto Atendimento',
                'description' => 'Unidade de urgência e emergência 24h',
                'icon' => 'fas fa-ambulance',
                'color' => '#DC2626',
                'configuration' => [
                    'has_emergency' => true,
                    'has_surgery' => false,
                    'has_icu' => false,
                    'max_capacity' => 50,
                    'operating_hours' => '24/7',
                    'specialties' => ['urgencia', 'emergencia', 'trauma']
                ]
            ],
            [
                'code' => 'policlinica',
                'name' => 'Policlínica',
                'display_name' => 'Policlínica',
                'description' => 'Unidade de especialidades médicas ambulatoriais',
                'icon' => 'fas fa-user-md',
                'color' => '#059669',
                'configuration' => [
                    'has_emergency' => false,
                    'has_surgery' => false,
                    'has_icu' => false,
                    'max_capacity' => 30,
                    'operating_hours' => 'business',
                    'specialties' => ['cardiologia', 'dermatologia', 'neurologia', 'endocrinologia']
                ]
            ],
            [
                'code' => 'clinica',
                'name' => 'Clínica',
                'display_name' => 'Clínica Especializada',
                'description' => 'Clínica médica especializada em uma ou poucas áreas',
                'icon' => 'fas fa-stethoscope',
                'color' => '#D97706',
                'configuration' => [
                    'has_emergency' => false,
                    'has_surgery' => true,
                    'has_icu' => false,
                    'max_capacity' => 20,
                    'operating_hours' => 'business'
                ]
            ],
            [
                'code' => 'posto_saude',
                'name' => 'Posto de Saúde',
                'display_name' => 'Unidade Básica de Saúde',
                'description' => 'Atenção primária à saúde e prevenção',
                'icon' => 'fas fa-clinic-medical',
                'color' => '#7C3AED',
                'configuration' => [
                    'has_emergency' => false,
                    'has_surgery' => false,
                    'has_icu' => false,
                    'max_capacity' => 10,
                    'operating_hours' => 'business',
                    'specialties' => ['clinica_geral', 'pediatria', 'ginecologia', 'enfermagem']
                ]
            ],
            [
                'code' => 'pronto_socorro',
                'name' => 'Pronto Socorro',
                'display_name' => 'Pronto Socorro',
                'description' => 'Unidade de emergência hospitalar',
                'icon' => 'fas fa-procedures',
                'color' => '#EA580C',
                'configuration' => [
                    'has_emergency' => true,
                    'has_surgery' => true,
                    'has_icu' => true,
                    'max_capacity' => 100,
                    'operating_hours' => '24/7',
                    'specialties' => ['emergencia', 'trauma', 'cirurgia_emergencia']
                ]
            ],
            [
                'code' => 'maternidade',
                'name' => 'Maternidade',
                'display_name' => 'Maternidade',
                'description' => 'Unidade especializada em parto e cuidados obstétricos',
                'icon' => 'fas fa-baby',
                'color' => '#EC4899',
                'configuration' => [
                    'has_emergency' => true,
                    'has_surgery' => true,
                    'has_icu' => false,
                    'max_capacity' => 50,
                    'operating_hours' => '24/7',
                    'specialties' => ['obstetricia', 'neonatologia', 'ginecologia']
                ]
            ],
            [
                'code' => 'caps',
                'name' => 'CAPS',
                'display_name' => 'Centro de Atenção Psicossocial',
                'description' => 'Unidade de saúde mental e reabilitação psicossocial',
                'icon' => 'fas fa-brain',
                'color' => '#6366F1',
                'configuration' => [
                    'has_emergency' => false,
                    'has_surgery' => false,
                    'has_icu' => false,
                    'max_capacity' => 25,
                    'operating_hours' => 'business',
                    'specialties' => ['psiquiatria', 'psicologia', 'terapia_ocupacional']
                ]
            ]
        ];

        foreach ($unitTypes as $unitType) {
            UnitType::firstOrCreate(
                ['code' => $unitType['code']],
                $unitType
            );
        }

        $this->command->info('Unit types created successfully.');
    }
}
