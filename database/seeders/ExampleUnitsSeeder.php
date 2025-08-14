<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Network;
use App\Models\Unit;
use App\Models\Sector;
use App\Models\Bed;

class ExampleUnitsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create the main network
        $network = Network::firstOrCreate(
            ['code' => 'REDE-GERAL'],
            [
                'name' => 'Rede Geral de Saúde',
                'description' => 'Rede principal que agrupa todas as unidades de saúde',
                'organization_type' => 'public',
                'active' => true,
                'configuration' => [
                    'ui' => ['primary_color' => '#1F2937'],
                    'max_units' => 100,
                    'operating_hours' => '24/7'
                ]
            ]
        );

        // Create 3 example units
        $units = [
            [
                'network_id' => $network->id,
                'name' => 'UPA Central',
                'unit_type' => 'upa',
                'code' => 'UPA-CENTRAL',
                'description' => 'Unidade de Pronto Atendimento do centro da cidade',
                'address' => 'Rua Principal, 100 - Centro',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '01000-000',
                'phone' => '(11) 3000-1000',
                'email' => 'central@upa.sp.gov.br',
                'cnes' => '2000001',
                'active' => true,
                'configuration' => [
                    'max_beds' => 25,
                    'ui' => ['primary_color' => '#DC2626'],
                    'specialties' => ['urgencia', 'emergencia', 'trauma']
                ]
            ],
            [
                'network_id' => $network->id,
                'name' => 'Hospital Municipal São José',
                'unit_type' => 'hospital',
                'code' => 'HMS-SAO-JOSE',
                'description' => 'Hospital municipal de média e alta complexidade',
                'address' => 'Av. São José, 500 - Vila São José',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '02000-000',
                'phone' => '(11) 3000-2000',
                'email' => 'saojose@hospital.sp.gov.br',
                'cnes' => '2000002',
                'active' => true,
                'configuration' => [
                    'max_beds' => 150,
                    'ui' => ['primary_color' => '#2563EB'],
                    'specialties' => ['clinica_medica', 'cirurgia', 'pediatria', 'ginecologia']
                ]
            ],
            [
                'network_id' => $network->id,
                'name' => 'Policlínica da Vila',
                'unit_type' => 'policlinica',
                'code' => 'POL-VILA',
                'description' => 'Policlínica de especialidades ambulatoriais',
                'address' => 'Rua das Flores, 200 - Vila Nova',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '03000-000',
                'phone' => '(11) 3000-3000',
                'email' => 'vila@policlinica.sp.gov.br',
                'cnes' => '2000003',
                'active' => true,
                'configuration' => [
                    'max_beds' => 10,
                    'ui' => ['primary_color' => '#059669'],
                    'specialties' => ['cardiologia', 'dermatologia', 'neurologia', 'endocrinologia']
                ]
            ]
        ];

        foreach ($units as $unitData) {
            $unit = Unit::firstOrCreate(
                ['code' => $unitData['code']],
                $unitData
            );

            // Create sectors and beds for each unit
            $this->createSectorsAndBeds($unit);
        }

        $this->command->info('Example units created successfully with sectors and beds.');
    }

    private function createSectorsAndBeds(Unit $unit)
    {
        $maxBeds = $unit->getConfig('max_beds', 20);
        
        switch ($unit->unit_type) {
            case 'upa':
                // UPA sectors
                $sectors = [
                    ['name' => 'Emergência', 'color' => '#DC2626', 'beds' => 8],
                    ['name' => 'Observação', 'color' => '#F59E0B', 'beds' => 12],
                    ['name' => 'Isolamento', 'color' => '#7C3AED', 'beds' => 5]
                ];
                break;
                
            case 'hospital':
                // Hospital sectors
                $sectors = [
                    ['name' => 'Clínica Médica', 'color' => '#2563EB', 'beds' => 40],
                    ['name' => 'Cirurgia', 'color' => '#059669', 'beds' => 30],
                    ['name' => 'Pediatria', 'color' => '#EC4899', 'beds' => 25],
                    ['name' => 'UTI', 'color' => '#DC2626', 'beds' => 15],
                    ['name' => 'Pronto Socorro', 'color' => '#F59E0B', 'beds' => 40]
                ];
                break;
                
            case 'policlinica':
                // Policlinica sectors
                $sectors = [
                    ['name' => 'Cardiologia', 'color' => '#DC2626', 'beds' => 3],
                    ['name' => 'Dermatologia', 'color' => '#F59E0B', 'beds' => 2],
                    ['name' => 'Neurologia', 'color' => '#7C3AED', 'beds' => 3],
                    ['name' => 'Endocrinologia', 'color' => '#059669', 'beds' => 2]
                ];
                break;
                
            default:
                $sectors = [
                    ['name' => 'Geral', 'color' => '#6B7280', 'beds' => $maxBeds]
                ];
        }

        foreach ($sectors as $sectorData) {
            $sectorCode = strtoupper(str_replace(' ', '_', $sectorData['name']));
            $sector = Sector::firstOrCreate(
                [
                    'unit_id' => $unit->id,
                    'code' => $sectorCode
                ],
                [
                    'name' => $sectorData['name'],
                    'description' => "Setor de {$sectorData['name']} da {$unit->name}",
                    'color' => $sectorData['color'],
                    'active' => true
                ]
            );

            // Create beds for the sector
            for ($i = 1; $i <= $sectorData['beds']; $i++) {
                $bedNumber = str_pad($i, 2, '0', STR_PAD_LEFT);
                
                Bed::firstOrCreate(
                    [
                        'unit_id' => $unit->id,
                        'sector_id' => $sector->id,
                        'number' => $bedNumber
                    ],
                    [
                        'status' => 'available',
                        'type' => 'standard',
                        'active' => true
                    ]
                );
            }
        }
    }
}
