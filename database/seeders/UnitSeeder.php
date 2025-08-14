<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Unit;
use App\Models\User;
use App\Models\Sector;
use App\Models\Bed;
use App\Models\Patient;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample units
        $units = [
            [
                'name' => 'UPA Centro',
                'code' => 'UPA-01',
                'description' => 'Unidade de Pronto Atendimento do Centro da cidade',
                'address' => 'Rua Central, 123',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '01000-000',
                'phone' => '(11) 3333-1111',
                'email' => 'upa.centro@saude.sp.gov.br',
                'cnes' => '1234567',
                'configuration' => [
                    'ui' => ['primary_color' => '#3B82F6'],
                    'max_beds' => 50,
                    'specialties' => ['Clínica Médica', 'Pediatria', 'Traumatologia']
                ],
                'active' => true,
            ],
            [
                'name' => 'UPA Norte',
                'code' => 'UPA-02',
                'description' => 'Unidade de Pronto Atendimento da Zona Norte',
                'address' => 'Av. Norte, 456',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '02000-000',
                'phone' => '(11) 3333-2222',
                'email' => 'upa.norte@saude.sp.gov.br',
                'cnes' => '2345678',
                'configuration' => [
                    'ui' => ['primary_color' => '#10B981'],
                    'max_beds' => 60,
                    'specialties' => ['Clínica Médica', 'Cardiologia', 'Ortopedia']
                ],
                'active' => true,
            ],
            [
                'name' => 'UPA Sul',
                'code' => 'UPA-03',
                'description' => 'Unidade de Pronto Atendimento da Zona Sul',
                'address' => 'Rua Sul, 789',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '03000-000',
                'phone' => '(11) 3333-3333',
                'email' => 'upa.sul@saude.sp.gov.br',
                'cnes' => '3456789',
                'configuration' => [
                    'ui' => ['primary_color' => '#F59E0B'],
                    'max_beds' => 40,
                    'specialties' => ['Clínica Médica', 'Ginecologia', 'Neurologia']
                ],
                'active' => true,
            ],
        ];

        foreach ($units as $unitData) {
            $unit = Unit::firstOrCreate(['code' => $unitData['code']], $unitData);

            // Update existing sectors to belong to this unit (first unit gets first sector, etc.)
            $sectorsPerUnit = ceil(Sector::count() / count($units));
            $startIndex = (array_search($unitData, $units)) * $sectorsPerUnit;
            
            Sector::skip($startIndex)->take($sectorsPerUnit)->update(['unit_id' => $unit->id]);

            // Update beds to belong to this unit
            $beds = Bed::whereHas('sector', function($query) use ($unit) {
                $query->where('unit_id', $unit->id);
            })->update(['unit_id' => $unit->id]);

            // Update patients to belong to this unit (simplified approach)
            Patient::where('sector_id', function($query) use ($unit) {
                $query->select('id')->from('sectors')->where('sectors.unit_id', $unit->id);
            })->update(['unit_id' => $unit->id]);
        }

        // Assign the first unit to existing users (for testing)
        $firstUnit = Unit::first();
        if ($firstUnit) {
            // Update admin user to first unit
            User::where('email', 'admin@hospital.com')->update(['unit_id' => $firstUnit->id]);
            
            // Update other users to random units
            User::whereNull('unit_id')->get()->each(function($user) {
                $user->update(['unit_id' => Unit::inRandomOrder()->first()->id]);
            });
        }

        $this->command->info('Units created and existing data updated with unit associations.');
    }
}
