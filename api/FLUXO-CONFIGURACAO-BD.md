# 🔍 FLUXO DE CONFIGURAÇÃO DO BANCO DE DADOS

## 📋 **DE ONDE VÊM OS DADOS DO BANCO?**

### **1. Ponto de Entrada: `api/routes/api.php`**
```php
require_once __DIR__ . '/../config/env.php';  // ← AQUI começa tudo
```

### **2. Carregamento do Ambiente: `api/config/env.php`**

**Linha 45:** Define qual arquivo `.env` usar baseado na variável `ENVIRONMENT`:
```php
$environment = $_SERVER['ENVIRONMENT'] ?? $_ENV['ENVIRONMENT'] ?? 'development';
$envFile = __DIR__ . "/{$environment}.env";  // ← AQUI define o arquivo
```

**Onde a variável ENVIRONMENT pode estar:**
- `$_SERVER['ENVIRONMENT']` - Definida no servidor web (Apache/Nginx)
- `$_ENV['ENVIRONMENT']` - Variável de ambiente do sistema
- **Padrão:** `'development'` se não estiver definida

**Linha 48:** Carrega o arquivo `.env`:
```php
loadEnv($envFile);  // ← AQUI carrega as variáveis
```

**Arquivos possíveis:**
- `api/config/development.env` - Se `ENVIRONMENT=development`
- `api/config/production.env` - Se `ENVIRONMENT=production`

### **3. Leitura das Variáveis: `api/config/database.php`**

**Linhas 12-16:** Lê as variáveis de `$_ENV` (carregadas pelo `env.php`):
```php
$this->host = $_ENV['DB_HOST'] ?? 'localhost';
$this->port = $_ENV['DB_PORT'] ?? '3306';
$this->db_name = $_ENV['DB_NAME'] ?? 'lulibros';
$this->username = $_ENV['DB_USER'] ?? 'root';
$this->password = $_ENV['DB_PASS'] ?? '';
```

**Linha 23:** Monta a string de conexão:
```php
$dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name . ";charset=utf8mb4";
```

---

## 🎯 **RESUMO DO FLUXO:**

```
1. api/routes/api.php
   └─> require env.php
   
2. api/config/env.php
   └─> Lê ENVIRONMENT (padrão: 'development')
   └─> Carrega api/config/{ENVIRONMENT}.env
   └─> Popula $_ENV com DB_HOST, DB_NAME, etc.
   
3. api/config/database.php
   └─> Lê $_ENV['DB_HOST'], $_ENV['DB_NAME'], etc.
   └─> Cria conexão PDO
```

---

## ⚠️ **PROBLEMA EM PRODUÇÃO:**

Se `ENVIRONMENT` não estiver definida como `'production'`, o sistema vai:
1. Usar `'development'` como padrão
2. Carregar `api/config/development.env`
3. Conectar no banco local (localhost/lulibros)

---

## ✅ **SOLUÇÃO:**

### **Opção 1: Definir no .htaccess (Apache)**
```apache
SetEnv ENVIRONMENT production
```

### **Opção 2: Definir no servidor (Nginx)**
```nginx
fastcgi_param ENVIRONMENT production;
```

### **Opção 3: Definir no PHP (temporário)**
```php
$_SERVER['ENVIRONMENT'] = 'production';
```

---

## 🧪 **TESTAR:**

Execute o script de debug:
```bash
php api/debug-db-config.php
```

Ele mostra:
- Qual variável ENVIRONMENT está definida
- Qual arquivo .env está sendo carregado
- Quais valores estão sendo usados
- Se a conexão funciona

