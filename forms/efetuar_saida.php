<?php
/**
 * Processamento da saída de veículos.
 * Recebe o POST de saida_veiculo.php.
 */

session_start();

require_once __DIR__ . '/../conn.php';
require_once __DIR__ . '/../tarifa.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../saida_veiculo.php');
    exit;
}

if (empty($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

$id          = (int) ($_POST['id'] ?? 0);
$dt_saida    = trim($_POST['dt_saida']    ?? '');
$tipo_pgto   = (int) ($_POST['tipo_pgto'] ?? 0);
$observacoes = trim($_POST['observacoes'] ?? '');

if ($id <= 0 || empty($dt_saida) || $tipo_pgto <= 0) {
    header('Location: ../saida_veiculo.php?id=' . $id . '&status=campos');
    exit;
}

// Só é possível dar saída em veículo que ainda está no estacionamento.
$stmt = $conn->prepare("SELECT dt_entrada FROM estacionamento WHERE id = ? AND dt_saida IS NULL");
$stmt->bind_param('i', $id);
$stmt->execute();
$veiculo = $stmt->get_result()->fetch_assoc();

if (!$veiculo) {
    header('Location: ../saida_veiculo.php?status=indisponivel');
    exit;
}

// A forma de pagamento precisa existir na tabela de referência.
$stmt = $conn->prepare("SELECT id FROM tipos_pg WHERE id = ?");
$stmt->bind_param('i', $tipo_pgto);
$stmt->execute();

if (!$stmt->get_result()->fetch_assoc()) {
    header('Location: ../saida_veiculo.php?id=' . $id . '&status=pgto');
    exit;
}

$dt_saida = str_replace('T', ' ', $dt_saida);

if (strtotime($dt_saida) === false) {
    header('Location: ../saida_veiculo.php?id=' . $id . '&status=data');
    exit;
}

$dt_saida = date('Y-m-d H:i:s', strtotime($dt_saida));

if ($dt_saida < $veiculo['dt_entrada']) {
    header('Location: ../saida_veiculo.php?id=' . $id . '&status=data');
    exit;
}

// O valor é sempre recalculado no servidor, nunca vem do formulário.
$minutos = calcular_permanencia_minutos($veiculo['dt_entrada'], $dt_saida);
$valor   = calcular_valor_estacionamento($minutos);

$observacoes = $observacoes !== '' ? $observacoes : null;

$sql = "UPDATE estacionamento
           SET dt_saida = ?, valor = ?, tipo_pgto = ?, observacoes = ?
         WHERE id = ? AND dt_saida IS NULL";
$stmt = $conn->prepare($sql);
$stmt->bind_param('sdisi', $dt_saida, $valor, $tipo_pgto, $observacoes, $id);

if (!$stmt->execute() || $stmt->affected_rows === 0) {
    header('Location: ../saida_veiculo.php?id=' . $id . '&status=erro');
    exit;
}

header('Location: ../saida_veiculo.php?status=success&valor=' . number_format($valor, 2, '.', ''));
exit;
