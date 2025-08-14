<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Permissions
        $permissions = [
            // System permissions
            ['name' => 'system.manage', 'display_name' => 'Gerenciar Sistema', 'description' => 'Acesso total ao sistema', 'category' => 'system'],
            ['name' => 'system.backup', 'display_name' => 'Fazer Backup', 'description' => 'Realizar backup do sistema', 'category' => 'system'],
            ['name' => 'system.settings', 'display_name' => 'Configurações', 'description' => 'Alterar configurações do sistema', 'category' => 'system'],
            
            // User management permissions
            ['name' => 'users.view', 'display_name' => 'Ver Usuários', 'description' => 'Visualizar lista de usuários', 'category' => 'user_management'],
            ['name' => 'users.create', 'display_name' => 'Criar Usuários', 'description' => 'Criar novos usuários', 'category' => 'user_management'],
            ['name' => 'users.edit', 'display_name' => 'Editar Usuários', 'description' => 'Editar informações de usuários', 'category' => 'user_management'],
            ['name' => 'users.delete', 'display_name' => 'Excluir Usuários', 'description' => 'Excluir usuários do sistema', 'category' => 'user_management'],
            ['name' => 'roles.manage', 'display_name' => 'Gerenciar Perfis', 'description' => 'Gerenciar perfis e permissões', 'category' => 'user_management'],
            
            // Patient management permissions
            ['name' => 'patients.view', 'display_name' => 'Ver Pacientes', 'description' => 'Visualizar informações de pacientes', 'category' => 'patient_management'],
            ['name' => 'patients.create', 'display_name' => 'Criar Pacientes', 'description' => 'Cadastrar novos pacientes', 'category' => 'patient_management'],
            ['name' => 'patients.edit', 'display_name' => 'Editar Pacientes', 'description' => 'Editar informações de pacientes', 'category' => 'patient_management'],
            ['name' => 'patients.delete', 'display_name' => 'Excluir Pacientes', 'description' => 'Excluir pacientes do sistema', 'category' => 'patient_management'],
            ['name' => 'patients.admit', 'display_name' => 'Internar Pacientes', 'description' => 'Realizar internação de pacientes', 'category' => 'patient_management'],
            ['name' => 'patients.discharge', 'display_name' => 'Dar Alta', 'description' => 'Dar alta a pacientes', 'category' => 'patient_management'],
            ['name' => 'patients.transfer', 'display_name' => 'Transferir Pacientes', 'description' => 'Transferir pacientes entre leitos', 'category' => 'patient_management'],
            
            // Bed management permissions
            ['name' => 'beds.view', 'display_name' => 'Ver Leitos', 'description' => 'Visualizar informações dos leitos', 'category' => 'bed_management'],
            ['name' => 'beds.manage', 'display_name' => 'Gerenciar Leitos', 'description' => 'Gerenciar status e configurações dos leitos', 'category' => 'bed_management'],
            ['name' => 'beds.assign', 'display_name' => 'Atribuir Leitos', 'description' => 'Atribuir pacientes aos leitos', 'category' => 'bed_management'],
            ['name' => 'beds.maintenance', 'display_name' => 'Manutenção Leitos', 'description' => 'Colocar leitos em manutenção', 'category' => 'bed_management'],
            
            // Reports permissions
            ['name' => 'reports.view', 'display_name' => 'Ver Relatórios', 'description' => 'Visualizar relatórios do sistema', 'category' => 'reports'],
            ['name' => 'reports.export', 'display_name' => 'Exportar Relatórios', 'description' => 'Exportar relatórios em PDF/Excel', 'category' => 'reports'],
            ['name' => 'reports.executive', 'display_name' => 'Relatórios Executivos', 'description' => 'Acessar relatórios executivos', 'category' => 'reports'],
            
            // Alerts permissions
            ['name' => 'alerts.view', 'display_name' => 'Ver Alertas', 'description' => 'Visualizar alertas do sistema', 'category' => 'alerts'],
            ['name' => 'alerts.manage', 'display_name' => 'Gerenciar Alertas', 'description' => 'Gerenciar e resolver alertas', 'category' => 'alerts'],
            ['name' => 'alerts.create', 'display_name' => 'Criar Alertas', 'description' => 'Criar alertas personalizados', 'category' => 'alerts'],
            
            // Network management permissions
            ['name' => 'networks.view', 'display_name' => 'Ver Redes', 'description' => 'Visualizar redes de saúde', 'category' => 'network_management'],
            ['name' => 'networks.create', 'display_name' => 'Criar Redes', 'description' => 'Criar novas redes de saúde', 'category' => 'network_management'],
            ['name' => 'networks.edit', 'display_name' => 'Editar Redes', 'description' => 'Editar informações das redes', 'category' => 'network_management'],
            ['name' => 'networks.delete', 'display_name' => 'Excluir Redes', 'description' => 'Excluir redes do sistema', 'category' => 'network_management'],
            
            // Unit management permissions
            ['name' => 'units.view', 'display_name' => 'Ver Unidades', 'description' => 'Visualizar unidades de saúde', 'category' => 'unit_management'],
            ['name' => 'units.create', 'display_name' => 'Criar Unidades', 'description' => 'Criar novas unidades de saúde', 'category' => 'unit_management'],
            ['name' => 'units.edit', 'display_name' => 'Editar Unidades', 'description' => 'Editar informações das unidades', 'category' => 'unit_management'],
            ['name' => 'units.delete', 'display_name' => 'Excluir Unidades', 'description' => 'Excluir unidades do sistema', 'category' => 'unit_management'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission['name']],
                $permission
            );
        }

        // Create Roles
        $roles = [
            [
                'name' => 'super_admin',
                'display_name' => 'Super Administrador',
                'description' => 'Acesso total ao sistema',
                'permissions' => Permission::all()->pluck('name')->toArray()
            ],
            [
                'name' => 'admin',
                'display_name' => 'Administrador',
                'description' => 'Administrador do hospital',
                'permissions' => [
                    'users.view', 'users.create', 'users.edit', 'users.delete',
                    'patients.view', 'patients.create', 'patients.edit', 'patients.admit', 'patients.discharge', 'patients.transfer',
                    'beds.view', 'beds.manage', 'beds.assign', 'beds.maintenance',
                    'reports.view', 'reports.export', 'reports.executive',
                    'alerts.view', 'alerts.manage', 'alerts.create',
                    'networks.view', 'networks.create', 'networks.edit',
                    'units.view', 'units.create', 'units.edit'
                ]
            ],
            [
                'name' => 'doctor',
                'display_name' => 'Médico',
                'description' => 'Médico do hospital',
                'permissions' => [
                    'users.view', 'users.delete',
                    'patients.view', 'patients.create', 'patients.edit', 'patients.admit', 'patients.discharge', 'patients.transfer',
                    'beds.view', 'beds.assign',
                    'reports.view',
                    'alerts.view', 'alerts.manage'
                ]
            ],
            [
                'name' => 'nurse',
                'display_name' => 'Enfermeiro(a)',
                'description' => 'Enfermeiro(a) do hospital',
                'permissions' => [
                    'patients.view', 'patients.edit', 'patients.transfer',
                    'beds.view', 'beds.assign', 'beds.maintenance',
                    'alerts.view', 'alerts.manage'
                ]
            ],
            [
                'name' => 'receptionist',
                'display_name' => 'Recepcionista',
                'description' => 'Recepcionista do hospital',
                'permissions' => [
                    'patients.view', 'patients.create', 'patients.edit',
                    'beds.view',
                    'alerts.view'
                ]
            ],
            [
                'name' => 'viewer',
                'display_name' => 'Visualizador',
                'description' => 'Acesso apenas para visualização',
                'permissions' => [
                    'patients.view',
                    'beds.view',
                    'reports.view',
                    'alerts.view'
                ]
            ]
        ];

        foreach ($roles as $roleData) {
            $permissions = $roleData['permissions'];
            unset($roleData['permissions']);
            
            $role = Role::firstOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
            
            // Assign permissions to role
            $permissionModels = Permission::whereIn('name', $permissions)->get();
            $role->permissions()->sync($permissionModels->pluck('id'));
        }

        // Create default super admin user
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@hospital.com'],
            [
                'name' => 'Super Administrador',
                'email' => 'admin@hospital.com',
                'password' => Hash::make('admin123'),
                'cpf' => '00000000000',
                'department' => 'Administração',
                'active' => true,
                'email_verified_at' => now()
            ]
        );

        $superAdminRole = Role::where('name', 'super_admin')->first();
        $superAdmin->roles()->sync([$superAdminRole->id]);

        // Create sample users for each role
        $sampleUsers = [
            [
                'name' => 'Dr. João Silva',
                'email' => 'joao.silva@hospital.com',
                'password' => Hash::make('doctor123'),
                'cpf' => '11111111111',
                'crm' => '12345-SP',
                'department' => 'Cardiologia',
                'role' => 'doctor'
            ],
            [
                'name' => 'Enfª Maria Santos',
                'email' => 'maria.santos@hospital.com',
                'password' => Hash::make('nurse123'),
                'cpf' => '22222222222',
                'coren' => '123456-SP',
                'department' => 'UTI',
                'role' => 'nurse'
            ],
            [
                'name' => 'Ana Costa',
                'email' => 'ana.costa@hospital.com',
                'password' => Hash::make('receptionist123'),
                'cpf' => '33333333333',
                'department' => 'Recepção',
                'role' => 'receptionist'
            ]
        ];

        foreach ($sampleUsers as $userData) {
            $roleName = $userData['role'];
            unset($userData['role']);
            
            $userData['active'] = true;
            $userData['email_verified_at'] = now();
            
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );
            
            $role = Role::where('name', $roleName)->first();
            $user->roles()->sync([$role->id]);
        }
    }
}