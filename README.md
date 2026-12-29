# Droppr: mini rede social em PHP

Rede social inspirada no Twitter. Começou como trabalho da disciplina Web II, no curso de Análise e Desenvolvimento de Sistemas, e depois foi ampliada para o meu portfólio.

## Funcionalidades
- Cadastro com confirmação por e-mail, login e redefinição de senha
- Bloqueio temporário após 3 senhas erradas
- Perfil com foto, bio e nome de usuário
- Drops de até 140 caracteres, com imagem, edição, exclusão e drop fixado
- Curtidas, comentários, respostas e redrops
- Menções com @ e notificações
- Seguir usuários, feed de amigos e busca com paginação
- Exclusão de conta
- Proteção CSRF e senhas armazenadas com hash

## Tecnologias
PHP, MySQL, HTML, CSS, JavaScript e PHPMailer.

## Como executar
1. Instale o WAMP, XAMPP ou Laragon (PHP 8 ou superior).
2. Copie a pasta `droppr` para o diretório do servidor (`www` ou `htdocs`).
3. No phpMyAdmin, crie o banco `droppr` e importe `database/droppr.sql`.
4. Ajuste as credenciais do banco em `conexao.php`, se necessário.
5. Preencha `config_email.exemplo.php` com um Gmail e uma [senha de app](https://support.google.com/accounts/answer/185833).
6. Acesse `http://localhost/droppr`.

Os links enviados por e-mail apontam para `localhost`. Para outro endereço, altere `email.php` e `enviar_link.php`.

## Autoria
Desenvolvido por **Maria Giulia Lins de Lucena**.

## Licenças
O Droppr está sob a [licença MIT](LICENSE). A biblioteca [PHPMailer](https://github.com/PHPMailer/PHPMailer), incluída na pasta `PHPMailer/`, é distribuída sob a [LGPL 2.1](PHPMailer/LICENSE).
