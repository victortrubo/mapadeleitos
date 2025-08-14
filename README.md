# Sistema de Gestão de Leitos Hospitalares

Sistema completo para gestão de leitos hospitalares, pacientes, transferências e relatórios desenvolvido em Laravel.

## 🏥 Sobre o Sistema

Sistema desenvolvido para UPAs e hospitais que precisam de controle eficiente de leitos, pacientes e movimentações hospitalares. Oferece dashboard em tempo real, controle de ocupação, gestão de pendências e alertas automáticos.

### 🔧 Tecnologias Utilizadas

- **Backend**: Laravel 11
- **Frontend**: Blade Templates + Tailwind CSS + JavaScript
- **Database**: MySQL / SQLite
- **Authentication**: Laravel Auth + Spatie Permissions
- **Hospedagem**: Hostinger (produção)

### 🏗️ Arquitetura do Sistema

**Hierarquia**: Rede → Unidades → Setores → Leitos → Pacientes → Pendências/Alertas

- **Network**: Agrupa unidades de saúde (Rede Geral)
- **Units**: Hospitais, UPAs, Policlínicas
- **Sectors**: UTI, Emergência, Observação
- **Beds**: Leitos com status (disponível, ocupado, limpeza, manutenção)
- **Patients**: Cadastro único por CPF com vínculos a múltiplas unidades
- **Pendencies**: Sistema de pendências por paciente
- **Alerts**: Sistema inteligente de alertas automáticos

## 🚀 Instalação Local

### Pré-requisitos
- PHP 8.2+
- Composer
- MySQL ou SQLite
- Node.js (opcional)

### Passos

1. **Clone o repositório**
```bash
git clone [URL_DO_REPOSITORIO]
cd hospital-bed-system
```

2. **Instale as dependências**
```bash
composer install
```

3. **Configure o ambiente**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure o banco no .env**
```env
DB_CONNECTION=sqlite
DB_DATABASE=/caminho/para/database.sqlite
```

5. **Execute as migrações**
```bash
php artisan migrate --seed
```

6. **Inicie o servidor**
```bash
php artisan serve
```

Acesse: http://localhost:8000

## 📊 Funcionalidades

### Dashboard
- **Dashboard de Rede**: Visão geral de todas as unidades
- **Dashboard da Unidade**: Estatísticas específicas por unidade
- **Atualização em tempo real**: Dados atualizados automaticamente

### Gestão de Pacientes
- **Cadastro único**: Um CPF por paciente no sistema
- **Vínculos múltiplos**: Paciente pode estar vinculado a várias unidades
- **Sistema de internação**: Processo completo de admissão
- **Movimentações**: Transferências internas/externas, altas, óbitos
- **Histórico completo**: Todas as movimentações do paciente

### Gestão de Leitos
- **Mapa visual**: Interface intuitiva com status dos leitos
- **Status automático**: Controle de disponibilidade em tempo real
- **Setorização**: Organização por setores (UTI, Emergência, etc.)

### Sistema de Pendências
- **Prioridades**: Baixa, média, alta, urgente
- **Estados**: Pendente → Em andamento → Concluída
- **Auto-completar**: Pendências resolvidas automaticamente na alta
- **Integração com alertas**: Pendências urgentes geram alertas

### Sistema de Alertas
- **8 tipos automáticos**: Internação prolongada, estado crítico, alta ocupação, etc.
- **Filtros inteligentes**: Por unidade e contexto
- **Notificações**: Sistema de notificações em tempo real

### Relatórios
- **Executivo**: Métricas gerais da rede
- **Por unidade**: Relatórios específicos
- **Exportação**: PDF e outros formatos

### Controle de Acesso
- **Roles**: Super Admin, Admin, Manager, Staff
- **Permissões granulares**: Controle fino de acesso
- **Contextos**: Administradores podem alternar entre unidades

## 🔧 Comandos Úteis

```bash
# Desenvolvimento completo
composer dev

# Apenas servidor
php artisan serve

# Limpar cache
php artisan config:clear && php artisan route:clear && php artisan view:clear

# Atualizar banco
php artisan migrate:fresh --seed

# Executar testes
php artisan test
```

## 📁 Estrutura do Projeto

```
├── app/
│   ├── Http/Controllers/    # Controladores
│   ├── Models/             # Modelos Eloquent
│   └── Providers/          # Service Providers
├── database/
│   ├── migrations/         # Migrações
│   └── seeders/           # Seeders
├── resources/
│   └── views/             # Templates Blade
├── routes/                # Rotas da aplicação
└── public/               # Assets públicos
```

## 🌍 Deploy na Hostinger

### Acesso SSH
```bash
ssh -p 65002 u313569922@185.245.180.254
cd public_html/mapadeleitos/
```

### Configuração de Produção
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://mapadeleitos.direcaoclinica.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=u313569922_leitos
DB_USERNAME=u313569922_root17
DB_PASSWORD=Vhsl124578*
```

### Comandos de Deploy
```bash
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 🔒 Segurança

- **Validações de óbito**: Pacientes falecidos não podem ser alterados ou internados
- **Contexto de unidade**: Usuários veem apenas dados de sua unidade
- **Autenticação robusta**: Laravel Auth + middleware personalizado
- **Headers CSRF**: Proteção contra ataques CSRF

## 📝 Regras de Negócio

### Pacientes
- CPF único no sistema
- Múltiplos vínculos por unidade via `patient_unit_assignments`
- Status: `cadastrado`, `internado`, `alta`, `óbito`, `transferido`, `evadido`
- Pacientes com óbito não podem ser alterados

### Leitos
- Status: `disponivel`, `ocupado`, `limpeza`, `manutencao`, `bloqueado`
- Transições automáticas de status nas movimentações

### Pendências
- Auto-completadas em altas e transferências externas
- Integração com sistema de alertas

## 🚨 Logs e Monitoramento

- Logs em `storage/logs/laravel.log`
- Monitoramento em tempo real via API
- Sistema de alertas automáticos

## 📞 Suporte

Sistema em produção em: https://mapadeleitos.direcaoclinica.com/

---

**Status**: ✅ Em produção  
**Última atualização**: Agosto 2025  
**Desenvolvido com**: ❤️ Laravel