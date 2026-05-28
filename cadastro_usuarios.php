<?php
require_once('forms/cadastro_usuario_form.php'); // processa POST e define $conn + $errorMsg

// Substituir por: SELECT * FROM usuarios
$stmt    = $conn->query("SELECT * FROM usuarios");
$usuarios = $stmt ? $stmt->fetch_all(MYSQLI_ASSOC) : [];

$perfilBadge = [
    'admin'        => '<span class="badge bg-danger">Administrador</span>',
    'operador'     => '<span class="badge bg-primary">Operador</span>',
    'visualizador' => '<span class="badge bg-secondary">Visualizador</span>',
];
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Cadastro de Usuários - Estacionamento Senac</title>
    <?php include("components/import_css.php") ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body id="page-top">

    <?php include_once("./components/menu.php"); ?>

    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Cadastro de Usuários</h1>
                <p class="mb-0 text-muted small">Gerencie os usuários do sistema</p>
            </div>
            <a href="index.php" class="btn btn-sm btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm mr-1"></i> Voltar ao Dashboard
            </a>
        </div>


        <div class="row">

            <!-- Formulário de Cadastro -->
            <div class="col-lg-5 mb-4">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-user-plus mr-2"></i>Novo Usuário
                        </h6>
                    </div>
                    <div class="card-body">
                        <form method="post" action="cadastro_usuarios.php">
                            <input type="hidden" name="action" value="cadastrar">

                            <div class="mb-3">
                                <label for="nome" class="form-label font-weight-bold">
                                    Nome Completo <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="nome" name="nome"
                                    placeholder="Digite o nome completo" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label font-weight-bold">
                                    E-mail <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="usuario@email.com" required>
                            </div>

                            <div class="mb-3">
                                <label for="usuario" class="form-label font-weight-bold">
                                    Nome de Usuário <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-at"></i>
                                    </span>
                                    <input type="text" class="form-control" id="usuario" name="usuario"
                                        placeholder="nome.sobrenome" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="perfil" class="form-label font-weight-bold">
                                    Perfil de Acesso <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="perfil" name="perfil" required>
                                    <option value="" disabled selected>Selecione o perfil</option>
                                    <option value="admin">Administrador</option>
                                    <option value="operador">Operador</option>
                                    <option value="visualizador">Visualizador</option>
                                </select>
                                <div class="form-text text-muted">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    <strong>Admin</strong>: acesso total &bull;
                                    <strong>Operador</strong>: registra entradas/saídas &bull;
                                    <strong>Visualizador</strong>: somente consulta
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="senha" class="form-label font-weight-bold">
                                    Senha <span class="text-danger">*</span>
                                </label>
                                <input type="password" class="form-control" id="senha" name="senha"
                                    placeholder="Mínimo 8 caracteres" required minlength="8">
                                <div class="form-text text-muted">Use letras, números e caracteres especiais.</div>
                            </div>

                            <div class="mb-4">
                                <label for="confirmar_senha" class="form-label font-weight-bold">
                                    Confirmar Senha <span class="text-danger">*</span>
                                </label>
                                <input type="password" class="form-control" id="confirmar_senha"
                                    name="confirmar_senha" placeholder="Repita a senha" required>
                            </div>

                            <div class="mb-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="ativo" name="ativo" checked>
                                    <label class="form-check-label" for="ativo">Usuário ativo</label>
                                </div>
                            </div>

                            <hr>

                            <div class="d-flex gap-2 justify-content-end">
                                <a href="cadastro_usuarios.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-eraser mr-1"></i>Limpar
                                </a>
                                <button type="submit" class="btn btn-dark">
                                    <i class="fas fa-user-plus mr-2"></i>Cadastrar Usuário
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabela de Usuários -->
            <div class="col-lg-7 mb-4">
                <div class="card shadow">
                    <div class="card-header py-3 d-flex align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-users mr-2"></i>Usuários Cadastrados
                        </h6>
                        <span class="badge bg-secondary">
                            <?= count($usuarios) ?> <?= count($usuarios) === 1 ? 'usuário' : 'usuários' ?>
                        </span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-3 py-3">#</th>
                                        <th class="py-3">Nome</th>
                                        <th class="py-3">Usuário</th>
                                        <th class="py-3">Perfil</th>
                                        <th class="py-3">Status</th>
                                        <th class="py-3 text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php if (empty($usuarios)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="fas fa-users fa-3x mb-3 d-block text-gray-300"></i>
                                                <p class="mb-0 font-weight-bold">Nenhum usuário cadastrado.</p>
                                                <p class="small">Preencha o formulário ao lado para adicionar o primeiro usuário.</p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($usuarios as $i => $u): ?>
                                        <tr>
                                            <td class="px-3 align-middle"><?= $i + 1 ?></td>
                                            <td class="align-middle">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div style="width:34px;height:34px;border-radius:50%;background:#1a1a2e;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                                        <i class="fas fa-user text-white" style="font-size:0.75rem;"></i>
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold" style="font-size:0.875rem;">
                                                            <?= htmlspecialchars($u['nome']) ?>
                                                        </div>
                                                        <div class="text-muted" style="font-size:0.78rem;">
                                                            <?= htmlspecialchars($u['email']) ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle text-muted" style="font-size:0.875rem;">
                                                @<?= htmlspecialchars($u['usuario']) ?>
                                            </td>
                                            <td class="align-middle">
                                                <?= $perfilBadge[$u['perfil']] ?? htmlspecialchars($u['perfil']) ?>
                                            </td>
                                            <td class="align-middle">
                                                <?php if ($u['ativo']): ?>
                                                    <span class="badge bg-success">Ativo</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Inativo</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="align-middle text-center">
                                                <a href="forms/excluir_usuario.php?id=<?= (int) $u['id'] ?>"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Excluir"
                                                    onclick="return confirm('Excluir o usuário <?= htmlspecialchars(addslashes($u['nome']), ENT_QUOTES) ?>?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>

                                </tbody>
                            </table>
                        </div>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        <?php if (!empty($errorMsg)): ?>
        Swal.fire({
            icon: 'error',
            title: 'Ops!',
            text: '<?= addslashes(htmlspecialchars($errorMsg)) ?>',
            confirmButtonColor: '#1a1a2e',
            confirmButtonText: 'Fechar'
        });
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Cadastrado!',
            text: 'Usuário adicionado com sucesso.',
            confirmButtonColor: '#1a1a2e',
            confirmButtonText: 'OK',
            timer: 2500,
            timerProgressBar: true
        });
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'excsuccess'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Excluído!',
            text: 'Usuário excluído com sucesso.',
            confirmButtonColor: '#1a1a2e',
            confirmButtonText: 'OK',
            timer: 2500,
            timerProgressBar: true
        });
        <?php endif; ?>
    </script>

</body>

</html>
