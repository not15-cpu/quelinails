<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/styles.css">
</head>

<body>

    <main class="main">
        <div class="welcome-section">
            <form action="<?= URL_BASE; ?>services/buscar" method="POST">
                <input type="search" name="search_input" class="search-input" placeholder="<?= $placeholder; ?>">
                <button type="submit" class="search-btn"><i class="fas fa-magnifying-glass"></i></button>
            </form>
        </div>
        <main>
            <h2 class="subtitle"><?= $titulo; ?></h2>
            <div class="grid-cards">
                <?php foreach ($servico as $servicos): ?>

                    <div class="card">
                        <img src="<?= URL_BASE; ?>assets/img/<?= $servicos['foto_servico']; ?>" alt="<?= $servicos['nome_servico']; ?>" />
                        <h3><?= $servicos['nome_servico']; ?></h3>
                        <p><?= $servicos['desc_servico']; ?></p>
                        <button class="agendar"><a href="<?= URL_BASE; ?>services">Agendar</a></button>
                    </div>
                <?php endforeach; ?>
        </main>
        <footer>
            <h3><?= SITE_NAME; ?></h3>
            <div class="links-rapidos">
                <nav>
                    <ul>
                        <li><a href="<?= URL_BASE; ?>dashboardE">Página Inicial</a></li>
                        <li><a href="#about">Sobre</a></li>
                        <li><a href="#galeria">Nossa Galeria</a></li>
                        <li><a href="<?= URL_BASE; ?>space">Espaço</a></li>
                        <li><a href="<?= URL_BASE; ?>services">Serviços</a></li>
                    </ul>
                </nav>
            </div>
        </footer>
</body>

</html>