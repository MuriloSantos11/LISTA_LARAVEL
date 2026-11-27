# Parte A: Questões Teóricas de Fixação

## 1. Evolução Arquitetural:

R. A construção do MVC artesanal ensinou a separar Model, View e Controller, trabalhar com rotas, Composer e organização do código, facilitando o entendimento do Laravel 11.

## 2. A Nova Arquitetura do Laravel 11:

R. O Laravel 11 simplificou a estrutura de pastas e centralizou as configurações no arquivo bootstrap/app.php.

## 3. Padrão 12-Factor App:

R. Porque deixar senhas no código pode expor dados importantes. O arquivo .env protege essas informações e facilita a configuração do ambiente.

## 4. O Papel da APP_KEY:

R. Alterar a APP_KEY pode invalidar sessões, cookies e dados criptografados, causando problemas para os usuários.

## 5. Isolamento de Diretórios:

R. Porque a pasta public/ é a única que deve ser acessível pela internet, protegendo arquivos internos e informações importantes do projeto.

## 6. Artisan CLI:

R. O php arquivo.php executa um script PHP diretamente, enquanto o php artisan executa comandos próprios do Laravel para facilitar tarefas de desenvolvimento.

## 7. O Arquivo .env.example:

R. Porque serve como modelo de configuração para outros desenvolvedores, facilitando a instalação e a execução do projeto.

## 8. Motor de Templates Blade:

R. {{ $variavel }} exibe o conteúdo com proteção contra códigos maliciosos. Já {!! $variavel !!} exibe HTML sem proteção automática, podendo causar ataques XSS.

## 9. Responsabilidade do Controller:

R. Porque o Controller deve apenas controlar as requisições e respostas. Isso facilita a organização, manutenção e segurança do sistema.

## 10. A Ferramenta Tinker:

R. Serve para testar comandos e executar códigos PHP diretamente no Laravel, permitindo verificar funções e consultar dados sem criar arquivos de teste.