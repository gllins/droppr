<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redefinir Senha</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="logo">
            <img src="icon.png" alt="logo">
        </div>

        <form method="post" action="enviar_link.php">
            <h2>Redefinir Senha</h2>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Digite seu email" required>

            <input type="submit" value="Enviar link">
        </form>

        <div class="extra-links">
            <a href="login.html">Voltar ao login</a>
            <a href="cadastro.php">Criar conta</a>
        </div>
    </div>
</body>

</html>