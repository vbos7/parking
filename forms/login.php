<?php
session_start();

require_once __DIR__ . '/../conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

$usuario = trim($_POST['usuario'] ?? '');
$senha   = $_POST['senha']        ?? '';

if (empty($usuario) || empty($senha)) {
    header('Location: ../login.php?erro=campos');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ? AND ativo = 1 LIMIT 1");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$user      = $resultado->fetch_assoc();

if (!$user || !password_verify($senha, $user['senha'])) {
    header('Location: ../login.php?erro=invalido');
    exit;
}

$_SESSION['usuario_id']   = $user['id'];
$_SESSION['usuario_nome'] = $user['nome'];
$_SESSION['usuario_perfil'] = $user['perfil'];

header('Location: ../index.php');
exit;
