<?php
/**
 * Processamento do formulário de cadastro de usuários.
 * Incluído por cadastro_usuarios.php antes da renderização da página.
 */

require_once __DIR__ . '/../conn.php';

$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome            = trim($_POST['nome']            ?? '');
    $email           = trim($_POST['email']           ?? '');
    $usuario         = trim($_POST['usuario']         ?? '');
    $perfil          = $_POST['perfil']               ?? '';
    $ativo           = isset($_POST['ativo']) ? 1 : 0;
    $senha           = $_POST['senha']                ?? '';
    $confirmar_senha = $_POST['confirmar_senha']      ?? '';

    if ($senha !== $confirmar_senha) {
        $errorMsg = 'As senhas não coincidem.';
    } elseif (empty($nome) || empty($email) || empty($usuario) || empty($senha) || empty($perfil)) {
        $errorMsg = 'Todos os campos são obrigatórios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = 'E-mail inválido.';
    } else {
        $senha = password_hash($senha, PASSWORD_DEFAULT);
        $stmt  = $conn->prepare("INSERT INTO usuarios (nome, email, senha, usuario, perfil, ativo) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $nome, $email, $senha, $usuario, $perfil, $ativo);
        $stmt->execute();
        echo '<script>alert("Usuário adicionado com sucesso!"); window.location.href = "cadastro_usuarios.php";</script>';
        exit;
    }
}
