<?php
require_once('conn.php');
require_once('tarifa.php');

$hoje  = date('Y-m-d');
$agora = date('Y-m-d H:i:s');

// ---------------------------------------------------------------------------
// ESTATÍSTICAS DO DASHBOARD
// ---------------------------------------------------------------------------
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM estacionamento WHERE DATE(dt_entrada) = ?");
$stmt->bind_param('s', $hoje);
$stmt->execute();
$total_hoje = (int) $stmt->get_result()->fetch_assoc()['total'];

$no_estacionamento = (int) $conn->query(
    "SELECT COUNT(*) AS total FROM estacionamento WHERE dt_saida IS NULL"
)->fetch_assoc()['total'];

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total, COALESCE(SUM(valor), 0) AS faturamento
       FROM estacionamento
      WHERE DATE(dt_saida) = ?"
);
$stmt->bind_param('s', $hoje);
$stmt->execute();
$saidas = $stmt->get_result()->fetch_assoc();

$stats_dashboard = [
    'total_hoje'        => $total_hoje,
    'no_estacionamento' => $no_estacionamento,
    'saidas_hoje'       => (int) $saidas['total'],
    'faturamento_hoje'  => 'R$ ' . number_format((float) $saidas['faturamento'], 2, ',', '.'),
];

// ---------------------------------------------------------------------------
// VEÍCULOS ATUALMENTE NO ESTACIONAMENTO
// ---------------------------------------------------------------------------
$cores_hex = [
    'Branco'   => '#dee2e6',
    'Preto'    => '#343a40',
    'Prata'    => '#adb5bd',
    'Cinza'    => '#6c757d',
    'Vermelho' => '#dc3545',
    'Azul'     => '#0d6efd',
    'Verde'    => '#198754',
    'Amarelo'  => '#ffc107',
    'Marrom'   => '#795548',
    'Bege'     => '#e8dcc8',
    'Dourado'  => '#d4af37',
    'Laranja'  => '#fd7e14',
    'Vinho'    => '#6f1d2f',
    'Roxo'     => '#6f42c1',
    'Rosa'     => '#e83e8c',
];

$result = $conn->query(
    "SELECT e.id, e.placa, e.modelo, e.dt_entrada, c.cor AS cor_nome
       FROM estacionamento e
       JOIN cores c ON c.id = e.cor
      WHERE e.dt_saida IS NULL
   ORDER BY e.dt_entrada DESC"
);

$veiculos_estacionados = [];
while ($v = $result->fetch_assoc()) {
    $hex = $cores_hex[$v['cor_nome']] ?? '#6c757d';

    $veiculos_estacionados[] = [
        'id'       => $v['id'],
        'placa'    => $v['placa'],
        'modelo'   => $v['modelo'] ?? '—',
        'cor'      => $v['cor_nome'],
        'cor_hex'  => $hex,
        'icon_hex' => $hex,
        'tempo'    => formatar_permanencia(calcular_permanencia_minutos($v['dt_entrada'], $agora)),
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dashboard - Estacionamento Senac</title>
    <?php include("components/import_css.php") ?>
</head>

<body id="page-top">

    <?php include_once("./components/menu.php"); ?>

    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-dark shadow-sm">
                <i class="fas fa-download fa-sm text-white-50 mr-1"></i> Gerar Relatório
            </a>
        </div>

        <!-- Cards de Estatísticas -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-dark shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">Total Hoje</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats_dashboard['total_hoje'] ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">No Estacionamento</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats_dashboard['no_estacionamento'] ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-car fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Saídas Hoje</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats_dashboard['saidas_hoje'] ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-road fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Faturamento Hoje</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats_dashboard['faturamento_hoje'] ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ações Rápidas -->
        <!-- <div class="row mb-4">
            <div class="col-md-6 mb-4">
                <div class="card shadow border-0 h-100">
                    <div class="card-body text-center py-4">
                        <div class="mb-3">
                            <span style="width:64px;height:64px;background:#1a1a2e;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;">
                                <i class="fas fa-car fa-2x text-white"></i>
                            </span>
                        </div>
                        <h5 class="font-weight-bold text-gray-800 mb-1">Registrar Entrada</h5>
                        <p class="text-muted small mb-3">Registre a chegada de um novo veículo no estacionamento.</p>
                        <a href="entrada_veiculos.php" class="btn btn-dark btn-sm px-4">
                            <i class="fas fa-plus mr-1"></i> Nova Entrada
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card shadow border-0 h-100">
                    <div class="card-body text-center py-4">
                        <div class="mb-3">
                            <span style="width:64px;height:64px;background:#856404;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;">
                                <i class="fas fa-road fa-2x text-white"></i>
                            </span>
                        </div>
                        <h5 class="font-weight-bold text-gray-800 mb-1">Registrar Saída</h5>
                        <p class="text-muted small mb-3">Efetue a saída e cobrança de um veículo estacionado.</p>
                        <a href="saida_veiculo.php" class="btn btn-warning btn-sm px-4">
                            <i class="fas fa-road mr-1"></i> Nova Saída
                        </a>
                    </div>
                </div>
            </div>
        </div> -->

        <!-- Veículos no Estacionamento -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-dark">
                    <i class="fas fa-car mr-2"></i>Veículos no Estacionamento
                </h6>
                <a href="entrada_veiculos.php" class="btn btn-sm btn-dark">
                    <i class="fas fa-plus mr-1"></i> Registrar Entrada
                </a>
            </div>
            <div class="card-body">
                <div class="row" id="vehicles-grid">

                    <?php if (empty($veiculos_estacionados)): ?>

                        <div class="col-12 text-center py-5 text-muted">
                            <i class="fas fa-parking fa-4x mb-3 d-block text-gray-300"></i>
                            <p class="mb-1 font-weight-bold">Nenhum veículo no estacionamento.</p>
                            <p class="small mb-3">Registre a entrada de um veículo para começar.</p>
                            <a href="entrada_veiculos.php" class="btn btn-outline-dark btn-sm">
                                <i class="fas fa-plus mr-1"></i> Registrar entrada
                            </a>
                        </div>

                    <?php else: ?>

                        <?php foreach ($veiculos_estacionados as $v): ?>
                        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
                            <div class="card border-0 shadow-sm h-100"
                                style="border-top: 4px solid <?= htmlspecialchars($v['cor_hex']) ?> !important;">
                                <div class="card-body p-3 text-center">
                                    <i class="fas fa-car fa-2x mb-2"
                                        style="color: <?= htmlspecialchars($v['icon_hex']) ?>;"></i>
                                    <h5 class="font-weight-bold mb-1"
                                        style="font-size:1rem; letter-spacing:1px;">
                                        <?= htmlspecialchars($v['placa']) ?>
                                    </h5>
                                    <p class="text-muted mb-2" style="font-size:0.78rem;">
                                        <?= htmlspecialchars($v['modelo']) ?> · <?= htmlspecialchars($v['cor']) ?>
                                    </p>
                                    <span class="badge bg-light text-dark d-block mb-3" style="font-size:0.73rem;">
                                        <i class="fas fa-clock mr-1"></i>há <?= htmlspecialchars($v['tempo']) ?>
                                    </span>
                                    <a href="saida_veiculo.php?id=<?= $v['id'] ?>"
                                        class="btn btn-sm btn-warning w-100 font-weight-bold">Saída</a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>
    <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <?php include_once("./components/footer.php"); ?>

    </div>
    <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Sair do Sistema</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Fechar">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Tem certeza que deseja sair do sistema?</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                    <a class="btn btn-dark" href="./sair.php">Sim, sair</a>
                </div>
            </div>
        </div>
    </div>

    <?php include("components/import_js.php") ?>

</body>

</html>
