<?php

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

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-road mr-2"></i>Dados da Saída
                        </h6>
                    </div>
                    <div class="card-body">
                        <form action="efetuar_saida.php" method="get">

                            <!-- Dados do Veículo (readonly) -->
                            <p class="text-xs font-weight-bold text-muted text-uppercase mb-3">
                                <i class="fas fa-car mr-1"></i>Dados do Veículo
                            </p>
                            <div class="row mb-2">
                                <div class="col-md-2 mb-3">
                                    <label for="id" class="form-label font-weight-bold">ID</label>
                                    <input type="text" class="form-control bg-light" value="" name="id" id="id" readonly>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="placa" class="form-label font-weight-bold">Placa</label>
                                    <input type="text" class="form-control bg-light" value="" name="placa" id="placa" readonly>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="cor" class="form-label font-weight-bold">Cor</label>
                                    <input type="text" class="form-control bg-light" value="" name="cor" id="cor" readonly>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="dt_entrada" class="form-label font-weight-bold">Data/Hora Entrada</label>
                                    <input type="datetime-local" class="form-control bg-light" name="dt_entrada"
                                        id="dt_entrada" value="" readonly>
                                </div>
                            </div>

                            <hr>

                            <!-- Dados do Pagamento -->
                            <p class="text-xs font-weight-bold text-muted text-uppercase mb-3">
                                <i class="fas fa-dollar-sign mr-1"></i>Dados do Pagamento
                            </p>
                            <div class="row mb-2">
                                <div class="col-md-4 mb-3">
                                    <label for="dt_saida" class="form-label font-weight-bold">
                                        Data/Hora Saída <span class="text-danger">*</span>
                                    </label>
                                    <input type="datetime-local" class="form-control" name="dt_saida"
                                        id="dt_saida" value="">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="valor" class="form-label font-weight-bold">
                                        Valor a Pagar <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">R$</span>
                                        <input type="number" step="0.01" min="0" class="form-control"
                                            value="" name="valor" id="valor" placeholder="0,00">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="tipo_pgto" class="form-label font-weight-bold">
                                        Tipo de Pagamento <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" name="tipo_pgto" id="tipo_pgto">
                                        <option value="pix">PIX</option>
                                        <option value="dinheiro">Dinheiro</option>
                                        <option value="cartao_credito">Cartão de Crédito</option>
                                        <option value="cartao_debito">Cartão de Débito</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="observacoes" class="form-label font-weight-bold">Observações</label>
                                <textarea name="observacoes" id="observacoes" rows="3"
                                    class="form-control"
                                    placeholder="Informações adicionais..."></textarea>
                            </div>

                            <hr>

                            <div class="d-flex gap-2 justify-content-end">
                                <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-warning font-weight-bold">
                                    <i class="fas fa-road mr-2"></i>Efetuar Saída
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
</body>

</html>
