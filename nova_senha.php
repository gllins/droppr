<?php
include("conexao.php");

$token = $_POST['token'] ?? $_GET['token'] ?? '';
$hash = hash('sha256', $token);
$mensagem = "";
$classe = "erro";

// confere se o link existe e não venceu
$stmt = $conn->prepare("SELECT id FROM usuario WHERE token_hash = ? AND token_expira > NOW()");
$stmt->bind_param("s", $hash);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
$mostrar_form = (bool) $usuario;

if (!$usuario) {
    $mensagem = "Link inválido ou vencido.";
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senha = $_POST['nova_senha'] ?? '';

    if ($senha === '') {
        $mensagem = "Digite uma senha.";
    } else {
        $nova = password_hash($senha, PASSWORD_DEFAULT);
        // salva a senha, desbloqueia a conta e apaga o token
        $stmt = $conn->prepare("UPDATE usuario SET senha = ?, tentativas = 0, bloqueado = 0, token_hash = NULL, token_expira = NULL WHERE id = ?");
        $stmt->bind_param("si", $nova, $usuario['id']);
        $stmt->execute();

        $mensagem = "Senha redefinida com sucesso!";
        $classe = "sucesso";
        $mostrar_form = false;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova senha</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="logo">
            <img src="icon.png" alt="logo">
        </div>

        <?php if ($mensagem): ?>
            <p class="mensagem <?= $classe ?>"><?= $mensagem ?></p>
        <?php endif; ?>

        <?php if ($mostrar_form): ?>
            <form method="post">
                <h2>Criar nova senha</h2>
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <label for="nova_senha">Nova senha</label>
                <input type="password" id="nova_senha" name="nova_senha" required>
                <input type="submit" value="Salvar senha">
            </form>
        <?php endif; ?>

        <div class="extra-links">
            <a href="login.html">Ir para o login</a>
        </div>
    </div>
</body>

</html>