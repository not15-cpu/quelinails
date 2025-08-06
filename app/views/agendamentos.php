<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/styles.css">

</head>

<body>
    <?php require_once('templates/sidebar.php');?>
            <main class="main">
                <div class="welcome-section">
                    <h2>Seja bem-vindo(a), <?= $clienteInfo['nome_clientes']; ?></h2>
                <p>Confira seus próximos agendamentos e os serviços disponíveis para você.</p>
            </div>
    <?php

    if (isset($conteudo)) {
        $this->carregarViews($conteudo, $dados);
    } else {
        echo '<h2> Bem-vindo ao Admin Control Panel da Quelinails </h2>';
    }

    ?>
    </div>
<script src="<?=URL_BASE;?>assets/js/main.js"></script>
</body>

</html>
<script src="<?=URL_BASE;?>assets/js/script.js"></script>