<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PendencyType;

class PendencyTypeSeeder extends Seeder
{
    public function run()
    {
        $pendencyTypes = [
            // Exames
            [
                'name' => 'Resultado de Hemograma',
                'description' => 'Aguardando resultado do exame de hemograma completo',
                'category' => 'exame',
                'priority_default' => 'media',
                'active' => true
            ],
            [
                'name' => 'Raio-X de Tórax',
                'description' => 'Aguardando realização de raio-x do tórax',
                'category' => 'exame',
                'priority_default' => 'alta',
                'active' => true
            ],
            [
                'name' => 'Tomografia Computadorizada',
                'description' => 'Aguardando realização de tomografia computadorizada',
                'category' => 'exame',
                'priority_default' => 'alta',
                'active' => true
            ],
            [
                'name' => 'Eletrocardiograma (ECG)',
                'description' => 'Aguardando realização de eletrocardiograma',
                'category' => 'exame',
                'priority_default' => 'urgente',
                'active' => true
            ],

            // Liberações
            [
                'name' => 'Liberação do Cardiologista',
                'description' => 'Aguardando avaliação e liberação do médico cardiologista',
                'category' => 'liberacao',
                'priority_default' => 'alta',
                'active' => true
            ],
            [
                'name' => 'Liberação do Ortopedista',
                'description' => 'Aguardando avaliação e liberação do médico ortopedista',
                'category' => 'liberacao',
                'priority_default' => 'media',
                'active' => true
            ],
            [
                'name' => 'Alta do Psiquiatra',
                'description' => 'Aguardando liberação do médico psiquiatra para alta',
                'category' => 'liberacao',
                'priority_default' => 'media',
                'active' => true
            ],
            [
                'name' => 'Liberação da UTI',
                'description' => 'Aguardando liberação médica da Unidade de Terapia Intensiva',
                'category' => 'liberacao',
                'priority_default' => 'urgente',
                'active' => true
            ],

            // Procedimentos
            [
                'name' => 'Curativo Especializado',
                'description' => 'Aguardando realização de curativo especializado',
                'category' => 'procedimento',
                'priority_default' => 'media',
                'active' => true
            ],
            [
                'name' => 'Retirada de Pontos',
                'description' => 'Aguardando procedimento para retirada de pontos cirúrgicos',
                'category' => 'procedimento',
                'priority_default' => 'baixa',
                'active' => true
            ],
            [
                'name' => 'Drenagem Torácica',
                'description' => 'Aguardando procedimento de drenagem torácica',
                'category' => 'procedimento',
                'priority_default' => 'urgente',
                'active' => true
            ],
            [
                'name' => 'Sondagem Vesical',
                'description' => 'Aguardando procedimento de sondagem vesical',
                'category' => 'procedimento',
                'priority_default' => 'alta',
                'active' => true
            ],

            // Documentação
            [
                'name' => 'Documento de Identidade',
                'description' => 'Aguardando apresentação de documento de identidade',
                'category' => 'documentacao',
                'priority_default' => 'baixa',
                'active' => true
            ],
            [
                'name' => 'Cartão do SUS',
                'description' => 'Aguardando apresentação do cartão do SUS',
                'category' => 'documentacao',
                'priority_default' => 'baixa',
                'active' => true
            ],
            [
                'name' => 'Autorização do Plano de Saúde',
                'description' => 'Aguardando autorização do plano de saúde para procedimento',
                'category' => 'documentacao',
                'priority_default' => 'alta',
                'active' => true
            ],
            [
                'name' => 'Relatório Médico',
                'description' => 'Aguardando elaboração de relatório médico',
                'category' => 'documentacao',
                'priority_default' => 'media',
                'active' => true
            ],

            // Outros
            [
                'name' => 'Contato com Familiar',
                'description' => 'Aguardando contato com familiar responsável',
                'category' => 'outros',
                'priority_default' => 'media',
                'active' => true
            ],
            [
                'name' => 'Vaga em Hospital de Referência',
                'description' => 'Aguardando vaga em hospital de referência para transferência',
                'category' => 'outros',
                'priority_default' => 'urgente',
                'active' => true
            ],
            [
                'name' => 'Medicamento Especial',
                'description' => 'Aguardando disponibilização de medicamento especial',
                'category' => 'outros',
                'priority_default' => 'alta',
                'active' => true
            ],
            [
                'name' => 'Transporte para Alta',
                'description' => 'Aguardando organização de transporte para alta hospitalar',
                'category' => 'outros',
                'priority_default' => 'media',
                'active' => true
            ]
        ];

        foreach ($pendencyTypes as $pendencyType) {
            PendencyType::create($pendencyType);
        }
    }
}