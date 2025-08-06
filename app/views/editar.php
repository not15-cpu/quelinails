<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/styles.css">
    <link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/views.css">
    <style>
    </style>
</head>

<body>
    <div class="container">
        <?php require_once('templates/sidebar.php'); ?>
        <div class="main-content">
            <div class="section-title">
                <h3>Editar Agendamento</h3>
            </div>
            
            <div class="auth-card">
                <form action="<?= URL_BASE; ?>agendamentos/editar/<?= $agendamento['id_agendamentos']; ?>" method="post">
                    <div class="form-floating">
                        <input type="date" class="form-control" id="data" name="data" value="<?= $agendamento['data_dia_agendamento']; ?>" required>
                        <label for="data">Data do Agendamento</label>
                    </div>

                    <div class="form-floating">
                        <input type="text" class="form-control" id="hora" name="hora" value="<?= $agendamento['data_hora_agendamento']; ?>" required>
                        <label for="hora">Hora do Agendamento</label>
                    </div>

                    <button type="submit" class="btn-auth">
                        <i class="fas fa-save"></i>
                        Salvar Alterações
                    </button>
                </form>
            </div>
        </div>
    </div>
    <script src="<?=URL_BASE;?>assets/js/main.js"></script>
</body>

</html>