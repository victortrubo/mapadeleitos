<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PendencyType;

class PendencyTypesSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $pendencyTypes = [
            // Exames
            ['name' => 'Aguardando exame de sangue', 'category' => 'exame', 'priority_default' => 'media'],
            ['name' => 'Aguardando raio-X', 'category' => 'exame', 'priority_default' => 'media'],
            ['name' => 'Aguardando tomografia', 'category' => 'exame', 'priority_default' => 'alta'],
            ['name' => 'Aguardando ressonância magnética', 'category' => 'exame', 'priority_default' => 'alta'],
            ['name' => 'Aguardando ultrassom', 'category' => 'exame', 'priority_default' => 'media'],
            ['name' => 'Aguardando eletrocardiograma', 'category' => 'exame', 'priority_default' => 'media'],
            ['name' => 'Aguardando ecocardiograma', 'category' => 'exame', 'priority_default' => 'alta'],
            
            // Liberações Médicas
            ['name' => 'Liberação do cardiologista', 'category' => 'liberacao', 'priority_default' => 'alta'],
            ['name' => 'Liberação do neurologista', 'category' => 'liberacao', 'priority_default' => 'alta'],
            ['name' => 'Liberação do cirurgião', 'category' => 'liberacao', 'priority_default' => 'urgente'],
            ['name' => 'Liberação do anestesista', 'category' => 'liberacao', 'priority_default' => 'urgente'],
            ['name' => 'Liberação do ortopedista', 'category' => 'liberacao', 'priority_default' => 'alta'],
            ['name' => 'Liberação do infectologista', 'category' => 'liberacao', 'priority_default' => 'alta'],
            
            // Procedimentos
            ['name' => 'Aguardando cirurgia', 'category' => 'procedimento', 'priority_default' => 'urgente'],
            ['name' => 'Aguardando cateterismo', 'category' => 'procedimento', 'priority_default' => 'urgente'],
            ['name' => 'Aguardando endoscopia', 'category' => 'procedimento', 'priority_default' => 'alta'],
            ['name' => 'Aguardando colonoscopia', 'category' => 'procedimento', 'priority_default' => 'alta'],
            ['name' => 'Aguardando biopsia', 'category' => 'procedimento', 'priority_default' => 'alta'],
            
            // Documentação
            ['name' => 'Documentação de alta', 'category' => 'documentacao', 'priority_default' => 'media'],
            ['name' => 'Laudo médico', 'category' => 'documentacao', 'priority_default' => 'media'],
            ['name' => 'Receituário', 'category' => 'documentacao', 'priority_default' => 'media'],
            ['name' => 'Atestado médico', 'category' => 'documentacao', 'priority_default' => 'baixa'],
            
            // Outros
            ['name' => 'Aguardando vaga em UTI', 'category' => 'outros', 'priority_default' => 'urgente'],
            ['name' => 'Aguardando leito', 'category' => 'outros', 'priority_default' => 'alta'],
            ['name' => 'Aguardando medicação', 'category' => 'outros', 'priority_default' => 'alta'],
            ['name' => 'Aguardando equipamento', 'category' => 'outros', 'priority_default' => 'media'],
            ['name' => 'Aguardando transporte', 'category' => 'outros', 'priority_default' => 'media'],
        ];

        foreach ($pendencyTypes as $type) {
            PendencyType::create($type);
        }
    }
}