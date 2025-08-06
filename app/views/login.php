<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autenticação | Quelinails</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?=URL_BASE;?>assets/css/styles.css">
    <link rel="stylesheet" href="<?=URL_BASE;?>assets/css/views.css">
</head>
<body>
    <!-- Background Effects -->
    <div class="auth-background">
        <div class="gradient-blob blob-1"></div>
        <div class="gradient-blob blob-2"></div>
    </div>

    <!-- Auth Container -->
    <div class="auth-container">
        <div class="auth-card" data-aos="fade-up">
            <div class="auth-header">
                <div class="auth-logo">
                    <i class="fas fa-spa"></i> Quelinails
                </div>
                <h1 class="auth-title">Bem-vindo de volta!</h1>
                <p class="auth-subtitle">Entre para acessar sua conta</p>
            </div>

            <!-- Alert Messages -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <!-- Auth Tabs -->
            <ul class="nav nav-tabs" id="authTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab">
                        <i class="fas fa-user-plus"></i> Registrar
                    </button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="authTabsContent">
                <!-- Login Form -->
                <div class="tab-pane fade show active" id="login" role="tabpanel">
                    <form action="<?=URL_BASE;?>auth/login" method="POST">
                        <div class="form-floating">
                            <input type="email" class="form-control" id="loginEmail" name="email" placeholder="Email" required>
                            <label for="loginEmail">Email</label>
                        </div>
                        <div class="form-floating">
                            <input type="password" class="form-control" id="loginPassword" name="senha" placeholder="Senha" required>
                            <label for="loginPassword">Senha</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe" name="lembrar">
                            <label class="form-check-label" for="rememberMe">
                                Lembrar-me
                            </label>
                        </div>
                        <button type="submit" class="btn btn-auth btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Entrar
                        </button>
                    </form>
                </div>

                <!-- Register Form -->
                <div class="tab-pane fade" id="register" role="tabpanel">
                    <form action="<?=URL_BASE;?>auth/cadastrar" method="POST">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="registerName" name="nome" placeholder="Nome completo" required>
                            <label for="registerName">Nome completo</label>
                        </div>
                        <div class="form-floating">
                            <input type="email" class="form-control" id="registerEmail" name="email" placeholder="Email" required>
                            <label for="registerEmail">Email</label>
                        </div>
                        <div class="form-floating">
                            <input type="password" class="form-control" id="registerPassword" name="senha" placeholder="Senha" required>
                            <label for="registerPassword">Senha</label>
                        </div>
                        <div class="form-floating">
                            <input type="password" class="form-control" id="confirmPassword" name="confirmar_senha" placeholder="Confirmar senha" required>
                            <label for="confirmPassword">Confirmar senha</label>
                        </div>
                        <div class="form-floating">
                            <input type="tel" class="form-control" id="phoneNumber" name="telefone" placeholder="Número de Telefone" required>
                            <label for="phoneNumber">Número de Telefone</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="terms" name="termos" required>
                            <label class="form-check-label" for="terms">
                                Eu concordo com os <a href="<?=URL_BASE;?>terms" class="text-accent">Termos de Uso</a> e <a href="<?=URL_BASE;?>privacy" class="text-accent">Política de Privacidade</a>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-register btn-primary">
                            <i class="fas fa-user-plus"></i> Criar conta
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true
        });

        // Password validation
        const registerForm = document.querySelector('#register form');
        const password = document.getElementById('registerPassword');
        const confirmPassword = document.getElementById('confirmPassword');

        registerForm.addEventListener('submit', function(e) {
            if (password.value !== confirmPassword.value) {
                e.preventDefault();
                alert('As senhas não coincidem!');
            }
        });

        // Tab switching animation
        const tabLinks = document.querySelectorAll('.nav-link');
        tabLinks.forEach(link => {
            link.addEventListener('click', function() {
                tabLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>