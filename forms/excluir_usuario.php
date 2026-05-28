<?php
require_once __DIR__ . '/../conn.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header('Location: ../cadastro_usuarios.php?status=excsuccess');
}

//header('Location: ../cadastro_usuarios.php');
exit;
