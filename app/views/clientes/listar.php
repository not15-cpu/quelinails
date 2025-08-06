<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/styles.css">
    <link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/views.css">
</head>
<body>
    <div class="container">
        <div class="main-content">
            <div class="clients-list">
                <div class="list-header">
                    <h3>Lista de Clientes</h3>
                </div>

                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Email</th>
                                <th>Telefone</th>
                                <th>Cargo</th>
                                <th>Status</th>
                                <th>Data de Cadastro</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clientes as $cliente): ?>
                                <tr>
                                    <td><?= $cliente['nome_clientes']; ?></td>
                                    <td><?= $cliente['email_clientes']; ?></td>
                                    <td><?= $cliente['telefone_clientes']; ?></td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?= $cliente['role']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $cliente['status_clientes'] === 'Ativo' ? 'success' : 'danger'; ?>">
                                            <?= $cliente['status_clientes']; ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($cliente['data_cadastro_cliente'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="<?= URL_BASE; ?>clientes/editar/<?= $cliente['id_clientes']; ?>" 
                                               class="btn-edit" 
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="<?= URL_BASE; ?>clientes/desativar/<?= $cliente['id_clientes']; ?>" 
                                               class="btn-delete" 
                                               title="Desativar"
                                               onclick="return confirm('Tem certeza que deseja desativar este cliente?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>