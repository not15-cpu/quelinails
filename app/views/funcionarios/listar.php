<link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/dash/css/adminlte.css">
<link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/styles.css">
<link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/dash.css">
<div class="funcionarios mb-4">
    <div class="card-header">
        <h3 class="card-title">Lista de Funcionários</h3>
        <button class="text-bg-edit create-service" onclick="abrirModalAdicionar()"><i class="bi bi-plus"></i> Add Funcionário</button></td>
    </div>
    <!-- /.card-header -->
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Cargo</th>
                    <th>Status</th>
                    <th>Editar</th>
                    <th>Desativar</th>
                    <th>Demitir</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($funcionarios as $funcionario): ?>
                    <tr class="align-middle">
                        <td><img src="<?= URL_BASE; ?>uploads/funcionarios/<?= $funcionario['foto_funcionario']; ?>" alt=""></td>
                        <td><?= $funcionario['nome_funcionario']; ?></td>
                        <td><?= $funcionario['email_funcionario']; ?></td>
                        <td><?= $funcionario['cargo_funcionario']; ?></td>
                        <td><?= $funcionario['status_funcionario']; ?></td>
                        <td><button class="text-bg-edit edit"><a href="<?= URL_BASE; ?>funcionario/editar/<?= $funcionario['id_funcionario']; ?>"><i class="bi bi-pencil"></i></button></a></td>
                        <?php if ($funcionario['status_funcionario'] == 'Ativo'): ?>
                            <td><button class="text-bg-danger desativar"><a href="<?= URL_BASE; ?>funcionario/desativar/<?= $funcionario['id_funcionario']; ?>" onclick="return confirm('Tem certeza que deseja desativar este funcionário?');"><i class="bi bi-trash"></i></a>
                                <?php else: ?>
                            <td><button class="text-bg-edit edit"><a href="<?= URL_BASE; ?>funcionario/ativar/<?= $funcionario['id_funcionario']; ?>"><i class="bi bi-check"></i></button></a></td>
                        <?php endif; ?>
                        <td><button class="text-bg-danger desativar"><a href="<?= URL_BASE; ?>funcionario/demitir/<?= $funcionario['id_funcionario']; ?>" onclick="return confirm('Tem certeza que deseja demitir este funcionário?');"><i class="bi bi-x"></i></a></button></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<div class="modal fade" id="adicionarFuncionario" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Adicionar Funcionário</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= URL_BASE; ?>funcionario/add" class="addForm" method="post">
                    <input type="text" name="nome_funcionario" placeholder="Insira o nome do funcionário: " required>
                    <input type="email" name="email_funcionario" placeholder="Insira o email do funcionário: " required>
                    <input type="password" name="senha_funcionario" placeholder="Insira uma senha para o funcionário: " required>
                    <input type="file" name="foto_funcionario">
                    <select name="cargo_funcionario" class="form-select" id="validationCustom02" required>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= $role; ?>"><?= $role; ?></option>
                        <?php endforeach; ?>
                    </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="submit" class="btn btn-primary">Adicionar</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function abrirModalAdicionar() {
        $('#adicionarFuncionario').modal('show');
    }
</script>