<?php
session_start();
include("conexao.php");

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$id = $_SESSION['usuario_id'];

// confere a senha antes de apagar
$stmt = $conn->prepare("SELECT senha FROM usuario WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

if (!$usuario || !password_verify($_POST['senha_excluir'] ?? '', $usuario['senha'])) {
    header("Location: editar.php?erro=senha");
    exit;
}

// a ordem importa: as mensagens são apagadas depois do que depende delas
$comandos = [
    "DELETE FROM comentarios WHERE usuario_id = ? OR mensagem_id IN (SELECT id FROM mensagens WHERE usuario_id = ?)",
    "DELETE FROM curtidas WHERE usuario_id = ? OR mensagem_id IN (SELECT id FROM mensagens WHERE usuario_id = ?)",
    "DELETE FROM seguindo WHERE usuario_id = ? OR amigo_id = ?",
    "DELETE FROM mensagens WHERE usuario_id = ? AND usuario_id = ?",
    "DELETE FROM usuario WHERE id = ? AND id = ?"
];

foreach ($comandos as $sql) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id, $id);
    $stmt->execute();
}

session_destroy();
header("Location: index.php?msg=conta_excluida");
exit;
