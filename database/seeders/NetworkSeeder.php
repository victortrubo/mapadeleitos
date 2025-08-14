<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Network;
use App\Models\Unit;

class NetworkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create main network
        $network = Network::firstOrCreate(
            ['code' => 'REDE-001'],
            [
                'name' => 'Rede Municipal de Saúde de São Paulo',
                'description' => 'Rede municipal que administra todas as UPAs da cidade de São Paulo',
                'organization_type' => 'public',
                'cnpj' => '11.222.333/0001-44',
                'phone' => '(11) 3000-0000',
                'email' => 'contato@redeupa.sp.gov.br',
                'website' => 'https://www.prefeitura.sp.gov.br/saude',
                'address' => 'Rua da Consolação, 100',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '01000-000',
                'configuration' => [
                    'ui' => ['primary_color' => '#1F2937'],
                    'max_units' => 50,
                    'operating_hours' => '24/7',
                    'emergency_contact' => '(11) 3000-0001'
                ],
                'active' => true,
            ]
        );

        // Update existing units to belong to the network
        Unit::whereNull('network_id')->update(['network_id' => $network->id]);

        // Create additional network for demonstration
        Network::firstOrCreate(
            ['code' => 'REDE-002'],
            [
                'name' => 'Rede Privada Saúde+',
                'description' => 'Rede privada de unidades de pronto atendimento',
                'organization_type' => 'private',
                'cnpj' => '22.333.444/0001-55',
                'phone' => '(11) 4000-0000',
                'email' => 'contato@saudemais.com.br',
                'website' => 'https://www.saudemais.com.br',
                'address' => 'Av. Paulista, 1000',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '01310-000',
                'configuration' => [
                    'ui' => ['primary_color' => '#059669'],
                    'max_units' => 20,
                    'operating_hours' => '24/7',
                    'emergency_contact' => '(11) 4000-0001'
                ],
                'active' => true,
            ]
        );

        $this->command->info('Networks created and units updated with network associations.');
    }
}