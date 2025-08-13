# uberTecnicosWeb

Aplicação web em PHP para intermediação de serviços de técnicos de TI.

## Requisitos
- PHP 8+
- MySQL
- Composer (opcional, não utilizado diretamente)

## Configuração
1. Importe o arquivo `tcc.sql` para criar as tabelas necessárias no MySQL.
2. Atualize as credenciais de acesso ao banco em `mysql_conection.php` se necessário.

## Executando
Você pode utilizar o servidor embutido do PHP:
```bash
php -S localhost:8000
```
Em seguida acesse `http://localhost:8000` no navegador.

Alternativamente, copie o projeto para a pasta `htdocs` do XAMPP ou similar e inicie o servidor Apache.

## Testes
Para garantir que os arquivos PHP estejam sintaticamente corretos:
```bash
php -l ajax/log_user.php
php -l ajax/cad_user.php
php -l mysql_conection.php
```
