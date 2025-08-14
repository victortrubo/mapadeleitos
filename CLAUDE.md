# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

# Sistema de Gestão de Leitos Hospitalares - UPA

## 🏗️ Arquitetura e Estrutura do Sistema

### Framework e Tecnologias
- **Backend**: Laravel 12 (PHP 8.2+)
- **Database**: SQLite (desenvolvimento) / MySQL (produção)  
- **Frontend**: Blade Templates + Tailwind CSS + Vanilla JavaScript
- **Authentication**: Laravel Auth + Spatie Roles & Permissions

### Hierarquia do Sistema
**Rede → Unidades → Setores → Leitos → Pacientes → Pendências/Alertas**

- **Network**: Agrupa todas as unidades de saúde (ex: "Rede Geral de Saúde")
- **Units**: Hospitais, UPAs, Policlínicas, etc.
- **Sectors**: UTI, Emergência, Observação, etc.
- **Beds**: Leitos individuais com status (disponível, ocupado, limpeza, manutenção)
- **Patients**: Cadastro único por CPF com vínculos a múltiplas unidades
- **Patient Unit Assignments**: Vínculos N:N entre pacientes e unidades
- **Pendencies**: Tarefas pendentes para pacientes (alta prioridade, transferências, etc.)
- **Alerts**: Sistema inteligente de alertas automáticos

## 🛠️ Comandos de Desenvolvimento

### Comandos Laravel Essenciais
```bash
# Desenvolvimento completo (servidor + queue + logs + vite)
composer dev

# Servidor apenas  
php artisan serve

# Migração e seed
php artisan migrate:fresh --seed

# Testes
composer test
# ou
php artisan test

# Limpar cache
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Seeders específicos
php artisan db:seed --class=UnitTypeSeeder
php artisan db:seed --class=ExampleUnitsSeeder
php artisan db:seed --class=PendencyTypeSeeder
```

### Comandos Frontend
```bash
# Desenvolvimento
npm run dev

# Build para produção
npm run build
```

## 🏥 Contextos e Permissões

### Sistema de Contextos
O sistema opera com dois contextos principais:
1. **Contexto de Rede** (`/dashboard/network`): Para administradores visualizarem todas as unidades
2. **Contexto de Unidade** (`/dashboard/unit/{id}`): Para gestão operacional de uma unidade específica

### Roles e Permissões
- **Super Admin**: Acesso total, pode trocar contextos
- **Admin**: Gestão de rede e unidades
- **Manager**: Gestão de unidade específica
- **Staff**: Operações básicas (leitos, pacientes)

Para admins, o contexto atual fica em `session('current_unit_context')`.

## 🔄 Fluxos Operacionais Importantes

### Sistema de Pacientes - Cadastro Único com Vínculos
**IMPORTANTE**: O sistema usa cadastro único por CPF com vínculos a múltiplas unidades.

#### Arquitetura de Pacientes
- **Tabela `patients`**: Cadastro único por CPF (constraint única mantida)
- **Tabela `patient_unit_assignments`**: Vínculos N:N entre pacientes e unidades
- **Relacionamentos**:
  - `Patient::assignedUnits()` - Unidades vinculadas ao paciente
  - `Unit::assignedPatients()` - Pacientes vinculados à unidade

#### Fluxo de Cadastro/Vinculação
1. **CPF Novo**: Cadastro normal → Cria paciente + vínculo automático
2. **CPF Existente**: 
   - Verificação em tempo real via `/api/patients/check-cpf`
   - Modal informativo mostra dados do paciente
   - Botão "Vincular a esta unidade" via `/patients/{id}/link-to-unit`
   - Paciente fica disponível na nova unidade

#### Consultas de Pacientes
```php
// Buscar pacientes por vínculos (não por unit_id)
Patient::whereHas('unitAssignments', function($q) use ($unitId) {
    $q->where('unit_id', $unitId);
})
```

### Fluxo de Admissão e Movimentações
1. **Cadastro**: Dados pessoais básicos (`/patients/create`) + vínculo automático
2. **Admissão**: Atribuição de leito + dados médicos (modal em `/beds` ou `/beds/map`)
3. **Movimentações**: Transferência interna, externa, alta, óbito, evasão
4. **Auto-completar Pendências**: Sistema resolve pendências ativas na alta/transferência

### Sistema de Pendências
- **Estados**: `pendente → em_andamento → concluida`
- **Prioridades**: baixa, media, alta, urgente  
- **Paginação**: 30 pendências por página (configurável)
- **Ordenação**: Por prioridade → status → data criação (mais antigas primeiro)
- **Auto-completar**: Pendências são automaticamente concluídas em alta/transferência externa
- **Integração**: Alertas são criados para pendências urgentes/vencidas

### Sistema de Alertas
- **8 tipos automáticos**: internação prolongada, estado crítico, alta ocupação, escassez de leitos, altas pendentes, informações incompletas, pendências urgentes, ventilação mecânica
- **Filtros por Unidade**: Cada contexto vê apenas seus alertas
- **API**: `/api/alerts/dashboard` para notificações em tempo real
- **Estados**: ativo → reconhecido → resolvido/dispensado

## 🎯 Páginas e Funcionalidades Principais

### Dashboards
- `/` ou `/dashboard/network`: Dashboard da rede (layout: `layouts.network`)
- `/dashboard/unit/{id}`: Dashboard da unidade (layout: `layouts.app`)

### Gestão Operacional
- `/beds`: Lista de leitos com funcionalidades de admissão, transferência, alta
- `/beds/map`: Mapa visual interativo dos leitos
- `/patients`: Gestão completa de pacientes
- `/alerts`: Dashboard de alertas com filtros avançados
- `/pendencies`: Sistema de pendências (integrado em `/beds`)

### Administração
- `/units`: CRUD de unidades (admins apenas)
- `/users`: Gestão de usuários e permissões
- `/transfer-destinations`: Destinos para transferências externas

## 🔧 Implementações Técnicas Específicas

### Layouts e Templates
- **Network Layout** (`layouts.network`): Sidebar azul, contexto de rede
- **App Layout** (`layouts.app`): Sidebar verde/específica, contexto de unidade
- **Notificações**: Sistema implementado no layout network com dropdown funcional

### AJAX e APIs
- **Headers obrigatórios**: 
  ```javascript
  {
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
  }
  ```
- **APIs principais**: 
  - `/api/alerts/dashboard`: Notificações em tempo real
  - `/api/realtime-data`: Atualização de dados da unidade
  - `/api/transfer-destinations/search`: Busca de destinos
  - `/api/patients/check-cpf`: Verificação de pacientes existentes
  - `/api/patients/search`: Busca de pacientes

### Modelos Eloquent Importantes
```php
// Relacionamentos principais
Network::hasMany(Unit::class)
Unit::hasMany(Bed::class, Sector::class, Patient::class)  
Patient::hasMany(PatientMovement::class, PatientPendency::class)
Alert::belongsTo(Patient::class)->nullable()

// Scopes úteis
Patient::where('status', 'internado')->whereNull('discharge_date')
Alert::active()
Unit::active()
```

### Validações e Filtros
- **CPF**: Validação e formatação automática
- **Filtros por Unidade**: Todos os controllers filtram dados pelo contexto atual
- **Permissões**: Gates verificam acesso antes de exibir dados

## 🐛 Problemas Comuns e Soluções

### Contexto de Unidade
**Problema**: Usuário sem contexto ou dados vazios
**Solução**: Verificar `session('current_unit_context')` para admins, `$user->unit_id` para usuários normais

### Modais não funcionando
**Problema**: Fetch sem headers adequados
**Solução**: Sempre incluir headers AJAX completos

### Pendências não auto-completando
**Problema**: Lógica em `PatientPendencyController@store`
**Solução**: Verificar conversão `dest_X → X` para transfer_destination_id

### Alertas não filtrando
**Problema**: AlertController@dashboard não filtra por unidade
**Solução**: Já implementado filtro por contexto no método dashboard

## 📊 Base de Dados

### Seeders Essenciais
- `UnitTypeSeeder`: Tipos de unidade com cores e ícones
- `NetworkSeeder`: Rede principal "REDE-GERAL"  
- `ExampleUnitsSeeder`: Dados de exemplo para desenvolvimento
- `PendencyTypeSeeder`: Tipos comuns de pendências

### Migrações Importantes
- Pacientes têm `mechanical_ventilation` boolean
- Transfer_destinations para destinos externos
- Patient_pendencies com transfer_destination_id nullable
- Alerts com priority, status e dados JSON

## 🎨 Padrões de Interface

### Cores por Tipo de Unidade
- UPA: Vermelho (#DC2626)
- Hospital: Azul (#2563EB)  
- Policlínica: Verde (#059669)
- Clínica: Roxo (#7C3AED)

### Componentes Padrão
- **Modais**: Confirmação, sucesso, erro com Tailwind CSS
- **Toast Notifications**: Substituem browser alerts
- **Loading States**: Spinners e skeleton loading
- **Status Colors**: Verde (ok), amarelo (atenção), vermelho (crítico)

---

## ⚠️ Notas Importantes para Claude Code

1. **Sempre filtrar por contexto**: Verificar session de unidade ou user->unit_id
2. **Headers AJAX obrigatórios**: Accept, X-Requested-With, CSRF-TOKEN
3. **Auto-completar pendências**: Lógica implementada no controller
4. **Sistema de alertas**: Filtra automaticamente por unidade no endpoint dashboard
5. **Duas arquiteturas**: Network (multi-unidade) vs Unit (operacional)
6. **Permissões**: Usar gates e middleware para controle de acesso
7. **Notificações**: Sistema implementado no layout network funciona em tempo real
8. **SQLite**: Usado em desenvolvimento, cuidado com compatibilidade de queries

**Status Atual**: Sistema em produção com todas as funcionalidades principais implementadas
**Última atualização**: Agosto 2025 - Sistema de notificações implementado