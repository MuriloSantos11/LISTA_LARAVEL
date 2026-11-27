## 1. Evolução Arquitetural

Pergunta: Quais foram os principais aprendizados técnicos obtidos na construção do MVC artesanal da Semana 12 que permitiram que você compreendesse o Laravel 11 com facilidade?

Resposta: Aprendi a separar o código em Model, View e Controller, organizando as responsabilidades de cada parte. Isso facilitou entender a estrutura do Laravel e como ele trabalha com MVC.

## 2. A Nova Arquitetura do Laravel 11

Pergunta: O que mudou na estrutura de inicialização do Laravel 11 em relação às versões anteriores (Laravel 9 e 10)? Onde fica o novo ponto central de configuração?

Resposta: O Laravel 11 simplificou a estrutura do projeto, reduzindo arquivos de configuração. O novo ponto central de inicialização fica no arquivo bootstrap/app.php.

## 3. Padrão 12-Factor App

Pergunta: Por que é uma violação grave de segurança gravar senhas de banco de dados diretamente dentro do arquivo config/database.php em vez de utilizar o arquivo .env?

Resposta: Porque as senhas podem ficar expostas no código-fonte e acabar sendo compartilhadas. O arquivo .env mantém essas informações separadas e protegidas.

## 4. O Papel da APP_KEY

Pergunta: Qual é o risco técnico de alterar a APP_KEY de uma aplicação que já está em produção há meses com usuários reais cadastrados?

Resposta: A alteração pode impedir o acesso a dados que foram criptografados com a chave antiga, além de invalidar sessões e outros dados protegidos.

## 5. Isolamento de Diretórios

Pergunta: Por que um servidor web de produção (Nginx/Apache) deve apontar rigorosamente para a pasta public/ e nunca para a raiz do projeto Laravel?

Resposta: Porque a pasta public/ contém os arquivos que podem ser acessados pelos usuários. Isso evita que arquivos internos, como .env e vendor, fiquem expostos.

## 6. Artisan CLI

Pergunta: Qual é a diferença prática entre executar um script PHP procedural com php arquivo.php e executar comandos através do php artisan?

Resposta: O php arquivo.php executa um arquivo PHP diretamente. Já o php artisan executa comandos do Laravel, utilizando os recursos e a estrutura do framework.

## 7. O Arquivo .env.example

Pergunta: Por que manter o arquivo .env.example sempre atualizado é indispensável para o sucesso de equipes de desenvolvimento que utilizam Git?

Resposta: Porque ele serve como modelo de configuração para os outros desenvolvedores. Assim, todos conseguem configurar o projeto sem precisar compartilhar senhas ou informações privadas.

## 8. Motor de Templates Blade

Pergunta: Qual é a diferença entre a diretiva Blade {{ $variavel }} e a diretiva {!! $variavel !!} em termos de proteção contra ataques Cross-Site Scripting (XSS)?

Resposta: {{ $variavel }} protege o conteúdo, convertendo caracteres HTML especiais. Já {!! $variavel !!} exibe o conteúdo sem essa proteção, podendo permitir ataques XSS.

## 9. Responsabilidade do Controller

Pergunta: Em uma aplicação profissional com Laravel, por que um método de Controller deve ser curto (≤ 20 linhas) e não deve conter consultas SQL cruas ou regras de negócio extensas?

Resposta: Porque métodos curtos facilitam a leitura, os testes e a manutenção. As regras de negócio e consultas devem ficar em locais apropriados, mantendo o Controller organizado.

## 10. A Ferramenta Tinker

Pergunta: Para que serve o comando php artisan tinker e em quais situações ele economiza tempo do desenvolvedor durante testes de laboratório?

Resposta: Serve para testar comandos, configurações, modelos e consultas diretamente no terminal. Ele economiza tempo porque não exige a criação de arquivos temporários para cada teste.