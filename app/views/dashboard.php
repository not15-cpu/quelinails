<?php require_once('templates/toast.php'); ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo; ?></title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?=URL_BASE;?>assets/css/styles.css">
    <link rel="stylesheet" href="<?=URL_BASE;?>assets/css/views.css">
</head>

<body>
    <!-- Hamburger Menu -->
    <button class="hamburger-menu" id="hamburgerMenu">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Dashboard Container -->
    <div class="dashboard-container">
        <!-- Sidebar -->
        <?php require_once('templates/sidebar.php'); ?>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Welcome Section -->
            <div class="welcome-section">
                <h2>Seja bem-vindo(a), <?= $clienteInfo['nome_clientes'] ?? $funcionario['nome_funcionario'];?></h2>
                <p>Confira seus próximos agendamentos e os serviços disponíveis para você.</p>
            </div>

            <!-- Dynamic Content -->
            <?php
            if (isset($conteudo)) {
                $this->carregarViews($conteudo, $dados);
            } else {
                echo '<div class="welcome-section">
                    <h2>Bem-vindo ao Admin Control Panel da Quelinails</h2>
                    <p>Selecione uma opção no menu lateral para começar.</p>
                </div>';
            }
            ?>
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?=URL_BASE;?>assets/js/script.js"></script>
    <script>
        // Hamburger Menu Toggle
        const hamburgerMenu = document.getElementById('hamburgerMenu');
        const sidebar = document.querySelector('.sidebar');
        const closeSidebar = document.querySelector('.close-sidebar');

        hamburgerMenu.addEventListener('click', () => {
            sidebar.classList.add('active');
            hamburgerMenu.style.display = 'none';
        });

        closeSidebar.addEventListener('click', () => {
            sidebar.classList.remove('active');
            hamburgerMenu.style.display = 'flex';
        });

        // Close sidebar when clicking outside
        document.addEventListener('click', (e) => {
            if (!sidebar.contains(e.target) && !hamburgerMenu.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        });
    </script>
</body>

</html>