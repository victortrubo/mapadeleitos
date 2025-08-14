# 🚀 DEPLOY SISTEMA LEITOS HOSPITALARES - HOSTINGER

## 📋 Preparação

### 1. **Estrutura no Servidor Hostinger**
```
direcaoclinica.com/public_html/
└── mapadeleitos/
    ├── public/          ← Raiz do subdomínio (DocumentRoot)
    │   ├── index.php
    │   ├── js/
    │   └── ...
    └── app/            ← Código Laravel (fora da pasta pública)
        ├── app/
        ├── config/
        ├── resources/
        └── ...
```

### 2. **Configuração do Subdomínio**
- ✅ Subdomínio: `mapadeleitos.direcaoclinica.com`
- ✅ DocumentRoot: `/public_html/mapadeleitos/public`
- ✅ Banco: `u313569922_leitos`

## 🔧 PASSOS PARA DEPLOY

### **PASSO 1: Preparar Arquivos Localmente**

1. **Copiar .env de produção:**
   ```bash
   cp .env.production .env
   ```

2. **Instalar dependências de produção:**
   ```bash
   composer install --optimize-autoloader --no-dev
   npm ci --production
   npm run build
   ```

3. **Limpar cache:**
   ```bash
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   ```

4. **Otimizar para produção:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

### **PASSO 2: Upload dos Arquivos**

#### **Estrutura de Upload:**

```
📁 /public_html/mapadeleitos/
├── 📁 public/              (conteúdo da pasta public/)
│   ├── index.php
│   ├── js/
│   ├── favicon.ico
│   └── robots.txt
│
└── 📁 app/                 (todo o resto do Laravel)
    ├── app/
    ├── bootstrap/
    ├── config/
    ├── database/
    ├── resources/
    ├── routes/
    ├── storage/
    ├── vendor/
    ├── .env
    ├── artisan
    ├── composer.json
    └── ...
```

#### **Arquivos para Upload via FTP/FileManager:**

**Upload para `/public_html/mapadeleitos/public/`:**
- ✅ Todo conteúdo da pasta `public/`

**Upload para `/public_html/mapadeleitos/app/`:**
- ✅ Todas as pastas: `app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `routes/`, `storage/`, `vendor/`
- ✅ Arquivos: `.env`, `artisan`, `composer.json`, `composer.lock`

### **PASSO 3: Configurar Banco de Dados**

1. **Executar SQL no phpMyAdmin da Hostinger:**
   - Banco: `u313569922_leitos`
   - Arquivo: `hospital-bed-system-mysql-production.sql`

### **PASSO 4: Ajustar Permissões**

Via Terminal SSH ou File Manager:
```bash
chmod -R 755 /public_html/mapadeleitos/app/storage
chmod -R 755 /public_html/mapadeleitos/app/bootstrap/cache
```

### **PASSO 5: Configurar .htaccess**

**Criar `/public_html/mapadeleitos/public/.htaccess`:**
```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

### **PASSO 6: Ajustar index.php**

**Editar `/public_html/mapadeleitos/public/index.php`:**
```php
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Ajustar caminho para fora da pasta pública
if (file_exists($maintenance = __DIR__.'/../app/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../app/vendor/autoload.php';

$app = require_once __DIR__.'/../app/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
```

## 🎯 VERIFICAÇÕES FINAIS

### **1. Criar Usuário Admin**
Via terminal SSH na pasta do projeto:
```bash
php artisan tinker
```
```php
$user = new App\Models\User();
$user->name = 'Administrador';
$user->email = 'admin@mapadeleitos.direcaoclinica.com';
$user->password = bcrypt('senha123');
$user->save();

$role = App\Models\Role::where('name', 'super_admin')->first();
$user->roles()->attach($role);
```

### **2. Testar Sistema**
- ✅ Acesse: `https://mapadeleitos.direcaoclinica.com`
- ✅ Login com credenciais criadas
- ✅ Teste funcionalidades básicas

## ⚠️ IMPORTANTE

**NÃO FAZER:**
- ❌ Copiar apenas os arquivos sem estrutura adequada
- ❌ Deixar pasta `vendor/` na raiz pública
- ❌ Usar SQLite em produção
- ❌ Deixar `APP_DEBUG=true`

**SEMPRE FAZER:**
- ✅ Backup do banco antes de upload
- ✅ Testar em ambiente similar primeiro
- ✅ Verificar permissões das pastas
- ✅ Configurar SSL (HTTPS)

## 📞 SUPORTE

Em caso de problemas:
1. Verificar logs: `/app/storage/logs/laravel.log`
2. Testar conexão com banco
3. Verificar permissões de pastas
4. Contatar suporte Hostinger se necessário