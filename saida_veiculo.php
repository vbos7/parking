<?php
session_start();

require_once __DIR__ . '/conn.php';
require_once __DIR__ . '/tarifa.php';

$id      = (int) ($_GET['id'] ?? 0);
$veiculo = null;

if ($id > 0) {
    $stmt = $conn->prepare(
        "SELECT e.*, c.cor AS cor_nome, t.tipo AS tipo_nome
           FROM estacionamento e
           JOIN cores c          ON c.id = e.cor
           JOIN tipos_veiculo t  ON t.id = e.tipo
          WHERE e.id = ? AND e.dt_saida IS NULL"
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $veiculo = $stmt->get_result()->fetch_assoc();

    // ID inválido ou veículo que já saiu: volta para a lista com o aviso.
    if (!$veiculo) {
        header('Location: saida_veiculo.php?status=indisponivel');
        exit;
    }
}

// Prévia da cobrança considerando a saída neste momento.
$agora    = date('Y-m-d H:i:s');
$minutos  = $veiculo ? calcular_permanencia_minutos($veiculo['dt_entrada'], $agora) : 0;
$valor    = $veiculo ? calcular_valor_estacionamento($minutos) : 0.00;

// Sem veículo selecionado, a página lista quem ainda está no estacionamento.
$estacionados = [];
if (!$veiculo) {
    $result = $conn->query(
        "SELECT e.id, e.placa, e.modelo, e.dt_entrada, c.cor AS cor_nome, t.tipo AS tipo_nome
           FROM estacionamento e
           JOIN cores c          ON c.id = e.cor
           JOIN tipos_veiculo t  ON t.id = e.tipo
          WHERE e.dt_saida IS NULL
       ORDER BY e.dt_entrada"
    );
    $estacionados = $result->fetch_all(MYSQLI_ASSOC);
}

$formas_pgto = $conn->query("SELECT id, tipo FROM tipos_pg ORDER BY id")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Saída de Veículos - Estacionamento Senac</title>
    <?php include("components/import_css.php") ?>
</head>

<body id="page-top">
    <?php include_once("./components/menu.php"); ?>

    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Saída de Veículos</h1>
                <p class="mb-0 text-muted small">Registre a saída e efetue o pagamento</p>
            </div>
            <a href="index.php" class="btn btn-sm btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm mr-1"></i> Voltar ao Dashboard
            </a>
        </div>

        <?php if (!$veiculo): ?>

        <!-- Seleção do veículo -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-dark">
                    <i class="fas fa-car mr-2"></i>Selecione o veículo
                </h6>
            </div>
            <div class="card-body">
                <?php if (empty($estacionados)): ?>

                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-parking fa-4x mb-3 d-block text-gray-300"></i>
                        <p class="mb-1 font-weight-bold">Nenhum veículo no estacionamento.</p>
                        <p class="small mb-3">Registre a entrada de um veículo para começar.</p>
                        <a href="entrada_veiculos.php" class="btn btn-outline-dark btn-sm">
                            <i class="fas fa-plus mr-1"></i> Registrar entrada
                        </a>
                    </div>

                <?php else: ?>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-xs text-uppercase text-muted">
                                    <th>Placa</th>
                                    <th>Modelo</th>
                                    <th>Cor</th>
                                    <th>Tipo</th>
                                    <th>Entrada</th>
                                    <th>Permanência</th>
                                    <th class="text-right">Valor atual</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($estacionados as $e): ?>
                                <?php
                                    $min_e   = calcular_permanencia_minutos($e['dt_entrada'], $agora);
                                    $valor_e = calcular_valor_estacionamento($min_e);
                                ?>
                                <tr>
                                    <td class="font-weight-bold" style="letter-spacing:1px;">
                                        <?= htmlspecialchars($e['placa']) ?>
                                    </td>
                                    <td><?= htmlspecialchars($e['modelo'] ?? '—') ?></td>
                                    <td><?= htmlspecialchars($e['cor_nome']) ?></td>
                                    <td><?= htmlspecialchars($e['tipo_nome']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($e['dt_entrada'])) ?></td>
                                    <td><?= htmlspecialchars(formatar_permanencia($min_e)) ?></td>
                                    <td class="text-right font-weight-bold">
                                        R$ <?= number_format($valor_e, 2, ',', '.') ?>
                                    </td>
                                    <td class="text-right">
                                        <a href="saida_veiculo.php?id=<?= $e['id'] ?>"
                                            class="btn btn-sm btn-warning font-weight-bold">
                                            <i class="fas fa-road mr-1"></i> Saída
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                <?php endif; ?>
            </div>
        </div>

        <?php else: ?>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-road mr-2"></i>Dados da Saída
                        </h6>
                    </div>
                    <div class="card-body">
                        <form action="forms/efetuar_saida.php" method="post">
                            <input type="hidden" name="id" value="<?= (int) $veiculo['id'] ?>">

                            <!-- Dados do Veículo (readonly) -->
                            <p class="text-xs font-weight-bold text-muted text-uppercase mb-3">
                                <i class="fas fa-car mr-1"></i>Dados do Veículo
                            </p>
                            <div class="row mb-2">
                                <div class="col-md-2 mb-3">
                                    <label for="id_exibicao" class="form-label font-weight-bold">ID</label>
                                    <input type="text" class="form-control bg-light" id="id_exibicao"
                                        value="<?= (int) $veiculo['id'] ?>" readonly>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="placa" class="form-label font-weight-bold">Placa</label>
                                    <input type="text" class="form-control bg-light" id="placa"
                                        value="<?= htmlspecialchars($veiculo['placa']) ?>" readonly>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="cor" class="form-label font-weight-bold">Cor</label>
                                    <input type="text" class="form-control bg-light" id="cor"
                                        value="<?= htmlspecialchars($veiculo['cor_nome']) ?>" readonly>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="tipo" class="form-label font-weight-bold">Tipo</label>
                                    <input type="text" class="form-control bg-light" id="tipo"
                                        value="<?= htmlspecialchars($veiculo['tipo_nome']) ?>" readonly>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="dt_entrada" class="form-label font-weight-bold">Data/Hora Entrada</label>
                                    <input type="datetime-local" class="form-control bg-light" id="dt_entrada"
                                        value="<?= date('Y-m-d\TH:i', strtotime($veiculo['dt_entrada'])) ?>" readonly>
                                </div>
                            </div>

                            <hr>

                            <!-- Dados do Pagamento -->
                            <p class="text-xs font-weight-bold text-muted text-uppercase mb-3">
                                <i class="fas fa-dollar-sign mr-1"></i>Dados do Pagamento
                            </p>
                            <div class="row mb-2">
                                <div class="col-md-3 mb-3">
                                    <label for="dt_saida" class="form-label font-weight-bold">
                                        Data/Hora Saída <span class="text-danger">*</span>
                                    </label>
                                    <input type="datetime-local" class="form-control" name="dt_saida" id="dt_saida"
                                        value="<?= date('Y-m-d\TH:i', strtotime($agora)) ?>"
                                        min="<?= date('Y-m-d\TH:i', strtotime($veiculo['dt_entrada'])) ?>" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="permanencia" class="form-label font-weight-bold">Permanência</label>
                                    <input type="text" class="form-control bg-light" id="permanencia"
                                        value="<?= htmlspecialchars(formatar_permanencia($minutos)) ?>" readonly>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="valor" class="form-label font-weight-bold">Valor a Pagar</label>
                                    <div class="input-group">
                                        <span class="input-group-text">R$</span>
                                        <input type="text" class="form-control bg-light font-weight-bold"
                                            id="valor" value="<?= number_format($valor, 2, ',', '.') ?>" readonly>
                                    </div>
                                    <small class="form-text text-muted">Calculado pela tabela de tarifas.</small>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="tipo_pgto" class="form-label font-weight-bold">
                                        Tipo de Pagamento <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" name="tipo_pgto" id="tipo_pgto" required>
                                        <?php foreach ($formas_pgto as $fp): ?>
                                        <option value="<?= (int) $fp['id'] ?>"><?= htmlspecialchars($fp['tipo']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="observacoes" class="form-label font-weight-bold">Observações</label>
                                <textarea name="observacoes" id="observacoes" rows="3" class="form-control"
                                    placeholder="Informações adicionais..."><?= htmlspecialchars($veiculo['observacoes'] ?? '') ?></textarea>
                            </div>

                            <hr>

                            <div class="d-flex gap-2 justify-content-end">
                                <a href="saida_veiculo.php" class="btn btn-outline-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-warning font-weight-bold">
                                    <i class="fas fa-road mr-2"></i>Efetuar Saída
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                <!-- Tabela de tarifas -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-list mr-2"></i>Tabela de Tarifas
                        </h6>
                    </div>
                    <div class="card-body py-2">
                        <ul class="list-unstyled mb-0 small text-muted">
                            <li class="py-1">Até <?= TARIFA_TOLERANCIA_MIN ?> minutos — <strong>isento</strong></li>
                            <li class="py-1">Até <?= intdiv(TARIFA_PERIODO_BASE_MIN, 60) ?> horas —
                                <strong>R$ <?= number_format(TARIFA_VALOR_BASE, 2, ',', '.') ?></strong></li>
                            <li class="py-1">Acima disso —
                                <strong>+ R$ <?= number_format(TARIFA_HORA_ADICIONAL, 2, ',', '.') ?></strong>
                                por hora adicional iniciada</li>
                            <li class="py-1">A partir de 24 horas —
                                <strong>somente a diária de R$ <?= number_format(TARIFA_DIARIA, 2, ',', '.') ?></strong>
                                por dia iniciado, sem a cobrança por hora</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <?php endif; ?>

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

    <?php if ($veiculo): ?>
    <script>
        // Prévia do valor no navegador. O servidor recalcula tudo ao efetuar a saída.
        (function () {
            var TOLERANCIA = <?= TARIFA_TOLERANCIA_MIN ?>;
            var BASE_MIN   = <?= TARIFA_PERIODO_BASE_MIN ?>;
            var VALOR_BASE = <?= TARIFA_VALOR_BASE ?>;
            var HORA_EXTRA = <?= TARIFA_HORA_ADICIONAL ?>;
            var DIARIA     = <?= TARIFA_DIARIA ?>;
            var DIARIA_MIN = <?= TARIFA_DIARIA_MIN ?>;

            var entrada       = new Date('<?= date('Y-m-d\TH:i:s', strtotime($veiculo['dt_entrada'])) ?>');
            var campoSaida    = document.getElementById('dt_saida');
            var campoValor    = document.getElementById('valor');
            var campoTempo    = document.getElementById('permanencia');

            function calcularValor(minutos) {
                if (minutos <= TOLERANCIA) return 0;

                var diarias  = Math.floor(minutos / DIARIA_MIN);
                var restante = minutos % DIARIA_MIN;

                // Completou 24 horas: cobra só diárias.
                if (diarias > 0) {
                    if (restante > TOLERANCIA) diarias++;
                    return diarias * DIARIA;
                }

                var valor = VALOR_BASE;
                if (restante > BASE_MIN) {
                    valor += Math.ceil((restante - BASE_MIN) / 60) * HORA_EXTRA;
                }

                return Math.min(valor, DIARIA);
            }

            function formatarPermanencia(minutos) {
                var dias  = Math.floor(minutos / DIARIA_MIN);
                var horas = Math.floor((minutos % DIARIA_MIN) / 60);
                var mins  = minutos % 60;
                var partes = [];

                if (dias  > 0) partes.push(dias + (dias === 1 ? ' dia' : ' dias'));
                if (horas > 0) partes.push(horas + 'h');
                if (mins  > 0 || partes.length === 0) partes.push(mins + 'min');

                return partes.join(' ');
            }

            function atualizar() {
                if (!campoSaida.value) return;

                var saida   = new Date(campoSaida.value);
                var minutos = Math.max(Math.floor((saida - entrada) / 60000), 0);

                campoTempo.value = formatarPermanencia(minutos);
                campoValor.value = calcularValor(minutos)
                    .toFixed(2)
                    .replace('.', ',');
            }

            campoSaida.addEventListener('change', atualizar);
            campoSaida.addEventListener('input', atualizar);
        })();
    </script>
    <?php endif; ?>

    <script>
        <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Saída efetuada!',
            text: 'Valor cobrado: R$ <?= number_format((float) ($_GET['valor'] ?? 0), 2, ',', '.') ?>',
            confirmButtonColor: '#1a1a2e',
            confirmButtonText: 'OK'
        });
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'campos'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Ops!',
            text: 'Data/hora de saída e tipo de pagamento são obrigatórios.',
            confirmButtonColor: '#1a1a2e',
            confirmButtonText: 'Fechar'
        });
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'data'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Data inválida',
            text: 'A saída não pode ser anterior à entrada do veículo.',
            confirmButtonColor: '#1a1a2e',
            confirmButtonText: 'Fechar'
        });
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'pgto'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Ops!',
            text: 'Forma de pagamento inválida.',
            confirmButtonColor: '#1a1a2e',
            confirmButtonText: 'Fechar'
        });
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'indisponivel'): ?>
        Swal.fire({
            icon: 'warning',
            title: 'Veículo indisponível',
            text: 'Esse veículo não está no estacionamento ou já teve a saída registrada.',
            confirmButtonColor: '#1a1a2e',
            confirmButtonText: 'Fechar'
        });
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'erro'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Ops!',
            text: 'Não foi possível registrar a saída do veículo.',
            confirmButtonColor: '#1a1a2e',
            confirmButtonText: 'Fechar'
        });
        <?php endif; ?>
    </script>
</body>

</html>
