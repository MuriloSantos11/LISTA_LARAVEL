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

---------------------------------------------------------------

## 1. Por que não devemos utilizar o método GET para excluir registros?

Porque o GET serve apenas para consultar informações. Se fosse usado para excluir, um acesso acidental ou robô de busca poderia apagar dados.

## 2. Qual é a diferença entre PUT e POST em relação à idempotência?

O PUT é idempotente, ou seja, repetir a mesma requisição produz o mesmo resultado. Já o POST pode criar novos registros a cada envio.

## 3. Quais são os sete métodos de um Resource Controller no Laravel?
- index: listar registros.
- create: mostrar formulário de cadastro.
- store: salvar novo registro.
- show: mostrar detalhes.
- edit: mostrar formulário de edição.
- update: atualizar registro.
- destroy: excluir registro.
## 4. O que é injeção de dependência (Dependency Injection) no Laravel?

É quando o Laravel fornece automaticamente os objetos necessários para um método, como o Request, facilitando o acesso aos dados enviados pelo usuário.

## 5. O que é Method Spoofing no Laravel?

É uma técnica que permite enviar métodos como PUT, PATCH e DELETE por meio de formulários HTML que utilizam POST, usando a diretiva @method().

## 6. Para que serve a diretiva @csrf?

Serve para proteger os formulários contra ataques CSRF, verificando se a requisição foi realmente enviada pela aplicação.

## 7. Qual é a função dos métodos whereNumber() e whereAlphaNumeric() nas rotas?

Eles definem regras para os parâmetros das rotas. O whereNumber() aceita apenas números, enquanto o whereAlphaNumeric() aceita letras e números. Se o valor não seguir a regra, a rota retorna erro 404.

## 8. Quais são as vantagens de utilizar rotas nomeadas?

Facilitam a manutenção do sistema, pois permitem gerar URLs usando o nome da rota com route(), sem precisar escrever o endereço manualmente.

## 9. O que significa o princípio da Responsabilidade Única (SRP) em um Controller?

Significa que cada classe ou método deve ter uma responsabilidade bem definida, evitando códigos muito grandes e difíceis de manter. A validação também pode ser separada usando Form Requests.

## 10. Para que serve o comando php artisan route:list?

Serve para visualizar todas as rotas cadastradas no Laravel, mostrando seus métodos HTTP, endereços, nomes e Controllers responsáveis.