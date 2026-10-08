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
    <title>Login - Estacionamento Senac</title>
    <?php include("components/import_css.php") ?>
    <link rel="stylesheet" href="./css/login.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>

    <div class="login-wrapper">

        <!-- Painel de Marca -->
        <div class="login-brand-panel">
            <div class="brand-content">
                <div class="brand-icon">
                    <i class="fas fa-car fa-3x"></i>
                </div>
                <h1 class="brand-title">Senac Park</h1>
                <p class="brand-subtitle">Sistema de Gestão de Estacionamento</p>
                <div class="brand-features">
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Controle de entradas e saídas</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Gestão de pagamentos</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Relatórios em tempo real</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Painel do Formulário -->
        <div class="login-form-panel">
            <div class="login-form-container">
                <div class="login-header">
                    <h2>Bem-vindo de volta</h2>
                    <p>Faça login para acessar o sistema</p>
                </div>

                <form method="post" action="forms/login.php">
                    <div class="form-group mb-4">
                        <label for="usuario" class="form-label fw-semibold">Usuário</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user input-prefix-icon"></i>
                            <input type="text" class="form-control input-with-icon" id="usuario" name="usuario"
                                placeholder="Digite seu usuário" required>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label for="senha" class="form-label fw-semibold">Senha</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-prefix-icon"></i>
                            <input type="password" class="form-control input-with-icon" id="senha" name="senha"
                                placeholder="Digite sua senha" required>
                            <button type="button" class="password-toggle" onclick="togglePassword()">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="lembrar">
                            <label class="form-check-label text-muted" for="lembrar">Lembrar de mim</label>
                        </div>
                        <a href="#" class="forgot-link">Esqueceu a senha?</a>
                    </div>

                    <button type="submit" class="btn btn-login w-100">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Entrar
                    </button>
                </form>

                <div class="login-footer">
                    <span class="text-muted">&copy; 2026 Senac Park. Todos os direitos reservados.</span>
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
    <script>
        function togglePassword() {
            const field = document.getElementById('senha');
            const icon = document.getElementById('toggleIcon');
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>

</body>

</html>
