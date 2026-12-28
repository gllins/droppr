<?php
session_start();
include("conexao.php");

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.html");
    exit;
}

$stmt = $conn->prepare("SELECT id, nome, senha, tentativas, bloqueado FROM usuario WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

$bloqueado = $usuario && $usuario['bloqueado'];
$mensagem = "Email ou senha incorretos.";

if ($usuario && !$bloqueado) {
    if (password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario['nome'];
        $_SESSION['usuario_id'] = $usuario['id'];
        $conn->query("UPDATE usuario SET tentativas = 0 WHERE id = {$usuario['id']}");
        header("Location: boas_vindas.php");
        exit;
    }

    $tentativas = $usuario['tentativas'] + 1;
    $bloqueado = $tentativas >= 3;
    $valor = $bloqueado ? 1 : 0;

    $stmt = $conn->prepare("UPDATE usuario SET tentativas = ?, bloqueado = ? WHERE id = ?");
    $stmt->bind_param("iii", $tentativas, $valor, $usuario['id']);
    $stmt->execute();

    $mensagem = "Senha incorreta. Tentativa $tentativas de 3.";
}

if ($bloqueado) {
    $mensagem = "Conta bloqueada após 3 tentativas. Redefina sua senha.";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="logo">
            <img src="icon.png" alt="logo">
        </div>

        <form method="post" action="login_processa.php">
            <h2>Entrar na conta</h2>
            <p class="mensagem erro"><?= $mensagem ?></p>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>

            <input type="submit" value="Entrar">
        </form>

        <div class="extra-links">
            <a href="esqueci.php">Esqueci minha senha</a>
            <a href="cadastro.php">Ir para o cadastro</a>
        </div>
    </div>
</body>

</html>