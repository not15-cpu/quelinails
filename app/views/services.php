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
    <link rel="stylesheet" href="<?=URL_BASE;?>assets/css/views.css">
    <link rel="stylesheet" href="<?=URL_BASE;?>assets/css/styles.css"> 
</head>

<body>

    <?php require_once('templates/sidebar.php'); ?>
    <main class="main">
        <div class="welcome-section">
            <h2>Seja bem-vindo(a), <?= $clienteInfo['nome_clientes'] ?? $funcionario['nome_funcionario']; ?></h2>
            <form action="<?=URL_BASE;?>services/buscar" method="POST">
                <input type="search" name="search_input" class="search-input" placeholder="Pesquise um de nossos serviços">
                <button type="submit" class="search-btn"><i class="fas fa-magnifying-glass"></i></button>
            </form>
        </div>
        <main>
            <h2 class="subtitle">Nossos Serviços</h2>
            <div class="grid-cards">
                <?php foreach ($servico as $servicos): ?>
                    <div class="servicos-lista">
                        <img src="<?= URL_BASE; ?>uploads/servicos/<?= $servicos['foto_servico']; ?>" alt="<?= $servicos['nome_servico']; ?>" />
                        <h3><?= $servicos['nome_servico']; ?></h3>
                        <p><?= $servicos['desc_servico']; ?></p>
                        <p>R$ <?=$servicos['preco_servico'];?></p>
                        <?php $link = $this->gerarLinkServico($servicos['nome_servico']);?>
                        <button class="agendar"><a href="<?= URL_BASE; ?>services/agendar/<?= $link; ?>">Agendar</a></button>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
        <footer>
            <h3><?= SITE_NAME; ?></h3>
            <div class="links-rapidos">
                <nav>
                    <ul>
                        <li><a href="<?= URL_BASE; ?>">Página Inicial</a></li>
                        <li><a href="<?= URL_BASE; ?>about">Sobre</a></li>
                        <li><a href="<?= URL_BASE; ?>home#galeria">Nossa Galeria</a></li>
                    </ul>
                </nav>
            </div>
        </footer>
<script src="<?=URL_BASE;?>assets/js/main.js"></script>
</body>

</html>
<script src="<?=URL_BASE;?>assets/js/script.js"></script>