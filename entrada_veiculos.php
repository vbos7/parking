<?php
require_once __DIR__ . '/conn.php';

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Entrada de Veículos - Estacionamento Senac</title>
    <?php include("components/import_css.php") ?>
</head>

<body id="page-top">

    <?php include_once("./components/menu.php"); ?>

    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Entrada de Veículos</h1>
                <p class="mb-0 text-muted small">Registre a chegada de um novo veículo</p>
            </div>
            <a href="index.php" class="btn btn-sm btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm mr-1"></i> Voltar ao Dashboard
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-car mr-2"></i>Dados do Veículo
                        </h6>
                    </div>
                    <div class="card-body">
                        <form action="forms/registro_veiculo.php" method="post">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="placa" class="form-label font-weight-bold">
                                        Placa <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="placa" name="placa"
                                        placeholder="ABC-1234" maxlength="8"
                                        style="text-transform: uppercase;" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cor" class="form-label font-weight-bold">
                                        Cor <span class="text-danger">*</span>
                                    </label>
                                    <?php $result_colours = $conn->query("SELECT * FROM cores"); ?>

                                    <select class="form-select" id="cor" name="cor" required>
                                        <option value="" disabled selected>Selecione a cor</option>
                                    <?php foreach ($result_colours as $rc): ?>
                                        <option value="<?= $rc['id'] ?>"><?= $rc['cor'] ?></option>
                                    <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="modelo" class="form-label font-weight-bold">Modelo</label>
                                    <input type="text" class="form-control" id="modelo" name="modelo"
                                        placeholder="Ex: Honda Civic, VW Gol...">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="tipo" class="form-label font-weight-bold">Tipo de Veículo</label>
                                    <?php $result_type = $conn->query("SELECT * FROM tipos_veiculo"); ?>
                                    <select class="form-select" id="tipo" name="tipo">
                                        <?php foreach ($result_type as $rt): ?>
                                            <option value="<?= $rt['id'] ?>"><?= $rt['tipo'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="obs" class="form-label font-weight-bold">Observações</label>
                                <textarea name="obs" id="obs" rows="3"
                                    class="form-control"
                                    placeholder="Informações adicionais sobre o veículo..."></textarea>
                            </div>

                            <hr>

                            <div class="d-flex gap-2 justify-content-end">
                                <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-dark">
                                    <i class="fas fa-car mr-2"></i>Registrar Entrada
                                </button>
                            </div>

                        </form>
                    </div>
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
    <script>
        <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Registrado!',
            text: 'Entrada do veículo registrada com sucesso.',
            confirmButtonColor: '#1a1a2e',
            confirmButtonText: 'OK',
            timer: 2500,
            timerProgressBar: true
        });
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'campos'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Ops!',
            text: 'Placa, cor e tipo de veículo são obrigatórios.',
            confirmButtonColor: '#1a1a2e',
            confirmButtonText: 'Fechar'
        });
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'erro'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Ops!',
            text: 'Não foi possível registrar a entrada do veículo.',
            confirmButtonColor: '#1a1a2e',
            confirmButtonText: 'Fechar'
        });
        <?php endif; ?>
    </script>
</body>

</html>
