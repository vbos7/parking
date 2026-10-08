<?php
/**
 * Processamento do formulário de entrada de veículos.
 * Recebe o POST de entrada_veiculos.php.
 */

session_start();

require_once __DIR__ . '/../conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../entrada_veiculos.php');
    exit;
}

if (empty($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

$placa  = strtoupper(trim($_POST['placa'] ?? ''));
$cor    = $_POST['cor']    ?? '';
$modelo = trim($_POST['modelo'] ?? '');
$tipo   = $_POST['tipo']   ?? '';
$obs    = trim($_POST['obs'] ?? '');

if (empty($placa) || empty($cor) || empty($tipo)) {
    header('Location: ../entrada_veiculos.php?status=campos');
    exit;
}

$cor        = (int) $cor;
$tipo       = (int) $tipo;
$modelo     = $modelo !== '' ? $modelo : null;
$obs        = $obs    !== '' ? $obs    : null;
$usuario_id = (int) $_SESSION['usuario_id'];

$sql  = "INSERT INTO estacionamento (placa, cor, modelo, tipo, observacoes, usuario_id)
         VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('sisisi', $placa, $cor, $modelo, $tipo, $obs, $usuario_id);

if (!$stmt->execute()) {
    header('Location: ../entrada_veiculos.php?status=erro');
    exit;
}

header('Location: ../entrada_veiculos.php?status=success');
exit;
