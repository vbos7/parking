<?php
$erros = [
    'campos'   => 'Preencha o usuário e a senha.',
    'invalido' => 'Usuário ou senha incorretos.',
];
$erro = isset($_GET['erro'], $erros[$_GET['erro']]) ? $erros[$_GET['erro']] : '';
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tela de Login - Estacionamento Senac</title>
    <?php include("components/import_css.php") ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>

    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center"
        style="background:#f8f9fc;">

        <div class="col-xl-4 col-lg-5 col-md-7 col-sm-10">

            <!-- Card de Login -->
            <div class="card shadow-lg border-0">

                <!-- Cabeçalho com branding -->
                <div class="card-header text-center py-4 border-0"
                    style="background:linear-gradient(135deg,#1a1a2e 0%,#0f3460 100%);border-radius:0.35rem 0.35rem 0 0;">
                    <div style="width:64px;height:64px;background:rgba(255,255,255,0.1);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;margin-bottom:0.75rem;">
                        <i class="fas fa-car fa-2x" style="color:#f8c52f;"></i>
                    </div>
                    <h4 class="text-white font-weight-bold mb-1">Senac Park</h4>
                    <p class="mb-0" style="color:rgba(255,255,255,0.6);font-size:0.85rem;">
                        Sistema de Gestão de Estacionamento
                    </p>
                </div>

                <!-- Corpo do formulário -->
                <div class="card-body px-5 py-4">

                    <h5 class="font-weight-bold text-gray-800 mb-1">Bem-vindo de volta</h5>
                    <p class="text-muted small mb-4">Faça login para acessar o sistema</p>

                    <form method="post" action="forms/login.php">

                        <div class="mb-3">
                            <label for="usuario" class="form-label font-weight-bold">Usuário</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-user text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-start-0 bg-light"
                                    id="usuario" name="usuario"
                                    placeholder="Digite seu usuário" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="senha" class="form-label font-weight-bold">Senha</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" class="form-control border-start-0 bg-light"
                                    id="senha" name="senha"
                                    placeholder="Digite sua senha" required>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="lembrar" name="lembrar">
                                <label class="form-check-label text-muted small" for="lembrar">
                                    Lembrar de mim
                                </label>
                            </div>
                            <a href="#" class="text-muted small text-decoration-none"
                                style="font-size:0.82rem;">Esqueceu a senha?</a>
                        </div>

                        <button type="submit" class="btn w-100 font-weight-bold py-2"
                            style="background:linear-gradient(135deg,#1a1a2e 0%,#0f3460 100%);color:#fff;border:none;border-radius:8px;letter-spacing:0.5px;">
                            <i class="fas fa-sign-in-alt mr-2"></i>Entrar
                        </button>

                    </form>

                </div>

                <!-- Rodapé do card -->
                <div class="card-footer text-center bg-white border-0 pb-4">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Acesso restrito a usuários autorizados
                    </small>
                </div>

            </div>

        </div>

    </div>

    <?php include("components/import_js.php") ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if ($erro): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Acesso negado',
            text: '<?= addslashes($erro) ?>',
            confirmButtonColor: '#1a1a2e',
            confirmButtonText: 'Fechar'
        });
    </script>
    <?php endif; ?>

</body>

</html>
