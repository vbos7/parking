<?php

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Estacionamento Senac</title>
    <?php include("estrutura/import_css.php") ?>

</head>

<body id="page-top">
    <?php include_once("./estrutura/menu.php"); ?>

    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Estacionamento Senac - Saída de veiculos</h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-dark shadow-sm"><i
                    class="fas fa-download fa-sm text-white-50"></i> Gerar Relatório</a>
        </div>


        <form action="efetuar_saida.php" class="p-5" method="get">
            <div class="d-flex flex-column flex-lg-row gap-4 ">
                <div class="mb-3 flex-grow-1">
                    <label for="" class="form-label">ID</label>
                    <input type="text" class="form-control"
                        value="" name="id" readonly>
                </div>
                <div class="mb-3 flex-grow-1">
                    <label for="" class="form-label">Placa</label>
                    <input type="text" class="form-control" value="" name="placa" readonly>
                </div>
                <div class="mb-3 flex-grow-1">
                    <label for="" class="form-label">Cor</label>
                    <input type="text" class="form-control"
                        value="" name="cor" readonly>
                </div>
                <div class="mb-3 flex-grow-1">
                    <label for="" class="form-label">Data_Hora Entrada</label>
                    <input type="datetime-local" class="form-control" name="dt_entrada"
                        value="" readonly>
                </div>
            </div>

            <div class="d-flex flex-column flex-lg-row gap-4 ">
                <div class="mb-3 flex-grow-1">
                    <label for="" class="form-label">Data_Hora Saída</label>
                    <input type="datetime-local" class="form-control" name="dt_saida"
                        value="">
                </div>
                <div class="mb-3 flex-grow-1">
                    <label for="" class="form-label">Valor a pagar</label>
                    <input type="number" step="0.00" class="form-control"
                        value="" name="valor">
                </div>
                <div class="mb-3 flex-grow-1">
                    <label class="form-label">Tipo de pagamento</label>
                    <Select class="form-select" name="tipo_pgto">
                        <option value="">PIX</option>
                        <option value="">DINHEIRO</option>
                        <option value="">CARTÃO</option>
                    </Select>
                </div>
                <div class="mb-3 flex-grow-1">
                    <label for="" class="form-label">Observações</label>
                    <textarea name="observacoes" id="" cols="30" rows="5"
                        class="form-control"></textarea>
                </div>
            </div>

            <div class="d-flex gap-4 flex-row-reverse mt-3 ">
                <button type="submit" class="btn btn-warning">Efetuar Saída</button>
            </div>
        </form>



    </div>
    <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <?php include_once("./estrutura/footer.php"); ?>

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
                    <h5 class="modal-title" id="exampleModalLabel">Sair</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Sair do sistema?</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Não</button>
                    <a class="btn btn-dark" href="login.html">Sim</a>
                </div>
            </div>
        </div>
    </div>


    <?php include("estrutura/import_js.php") ?>
</body>

</html>