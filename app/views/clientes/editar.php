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
            <div class="edit-form">
                <div class="list-header">
                    <h3>Editar Cliente</h3>
                </div>

                <form method="POST" action="<?= URL_BASE ?>clientes/editar/<?= $userInfo['id_clientes'] ?>" class="needs-validation">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nome do Cliente</label>
                                <input type="text" name="nome" class="form-control" value="<?= $userInfo['nome_clientes'] ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Email do Cliente</label>
                                <input type="email" name="email" class="form-control" value="<?= $userInfo['email_clientes'] ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Telefone do Cliente</label>
                                <input type="tel" name="telefone" class="form-control" value="<?= $userInfo['telefone_clientes'] ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Cargo do Usuário</label>
                                <select name="cargo" class="form-control" required>
                                    <?php foreach($roles as $role): ?>
                                        <option value="<?= $role['role']; ?>" <?= $userInfo['role'] === $role['role'] ? 'selected' : ''; ?>>
                                            <?= $role['role']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= URL_BASE; ?>clientes/listar" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>