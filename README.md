# Droppr: mini rede social em PHP

Rede social inspirada no Twitter. Começou como trabalho da disciplina Web II, no curso de Análise e Desenvolvimento de Sistemas, e depois foi ampliada para o meu portfólio.

## Telas

### Acesso

<table>
  <tr>
    <td align="center" width="50%"><img src="screenshots/login.png" alt="Tela de boas-vindas"><br><sub>Tela de boas-vindas</sub></td>
    <td align="center" width="50%"><img src="screenshots/cadastro.png" alt="Cadastro"><br><sub>Cadastro</sub></td>
  </tr>
</table>

### Drops

<table>
  <tr>
    <td align="center" width="50%"><img src="screenshots/telainicial.png" alt="Página inicial"><br><sub>Página inicial</sub></td>
    <td align="center" width="50%"><img src="screenshots/previewdrop.png" alt="Prévia da imagem"><br><sub>Prévia da imagem</sub></td>
  </tr>
  <tr>
    <td align="center" width="50%"><img src="screenshots/meusdrops.png" alt="Meus drops"><br><sub>Meus drops</sub></td>
    <td align="center" width="50%"><img src="screenshots/feed.png" alt="Feed e redrops"><br><sub>Feed e redrops</sub></td>
  </tr>
</table>

### Interações

<table>
  <tr>
    <td align="center" width="50%"><img src="screenshots/coments.png" alt="Comentários e respostas"><br><sub>Comentários e respostas</sub></td>
    <td align="center" width="50%"><img src="screenshots/notificacoes.png" alt="Notificações"><br><sub>Notificações</sub></td>
  </tr>
</table>

### Perfil e pessoas

<table>
  <tr>
    <td align="center" width="50%"><img src="screenshots/perfiluser.png" alt="Perfil de usuário"><br><sub>Perfil de usuário</sub></td>
    <td align="center" width="50%"><img src="screenshots/editar.png" alt="Editar perfil"><br><sub>Editar perfil</sub></td>
  </tr>
  <tr>
    <td align="center" width="50%"><img src="screenshots/previa.png" alt="Prévia da foto de perfil"><br><sub>Prévia da foto de perfil</sub></td>
    <td align="center" width="50%"><img src="screenshots/encontrar.png" alt="Encontrar usuários"><br><sub>Encontrar usuários</sub></td>
  </tr>
  <tr>
    <td align="center" width="50%"><img src="screenshots/busca.png" alt="Busca"><br><sub>Busca</sub></td>
  </tr>
</table>

## Funcionalidades
- Cadastro com confirmação por e-mail, login e redefinição de senha
- Bloqueio temporário após 3 senhas erradas
- Perfil com foto, bio e nome de usuário
- Drops de até 140 caracteres, com imagem, edição, exclusão e drop fixado
- Curtidas, comentários, respostas e redrops
- Menções com @ e notificações
- Prévia da imagem antes de enviar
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
5. Copie `config_email.exemplo.php` para `config_email.php` e preencha com um Gmail e uma [senha de app](https://support.google.com/accounts/answer/185833).
6. Acesse `http://localhost/droppr`.

Os links enviados por e-mail apontam para `localhost`. Para outro endereço, altere `email.php` e `enviar_link.php`.

## Autoria
Desenvolvido por **Giulia Lins**.

## Licenças
O Droppr está sob a [licença MIT](LICENSE). A biblioteca [PHPMailer](https://github.com/PHPMailer/PHPMailer), incluída na pasta `PHPMailer/`, é distribuída sob a [LGPL 2.1](PHPMailer/LICENSE).
