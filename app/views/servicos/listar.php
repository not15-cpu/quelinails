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
          <div class="main-content">
            <div class="services-list">
                <div class="list-header">
                    <h3>Lista de Serviços</h3>
                    <button class="add-button" onclick="abrirModalAdicionar()">
                        <i class="bi bi-plus-lg"></i>
                        Adicionar Serviço
                    </button>
                </div>

                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nome</th>
                                <th>Descrição</th>
                                <th>Preço</th>
                                <th>Duração</th>
                                <th>Status</th>
                                <th>Observações</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($servicos as $servico): ?>
                                <tr>
                                    <td>
                                        <img src="<?= URL_BASE; ?>uploads/servicos/<?= $servico['foto_servico']; ?>" 
                                             class="service-image" 
                                             alt="<?= $servico['nome_servico']; ?>">
                                    </td>
                                    <td><?= $servico['nome_servico']; ?></td>
                                    <td><?= $servico['desc_servico']; ?></td>
                                    <td>R$ <?= number_format($servico['preco_servico'], 2, ',', '.'); ?></td>
                                    <td><?= $servico['duracao_servico']; ?> min</td>
                                    <td>
                                        <span class="badge bg-<?= $servico['status_servico'] === 'Ativo' ? 'success' : 'danger'; ?>">
                                            <?= $servico['status_servico']; ?>
                                        </span>
                                    </td>
                                    <td><?= $servico['obs_servico']; ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="<?= URL_BASE; ?>services/editar/<?= $servico['id_servico']; ?>" 
                                               class="btn-edit" 
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="<?= URL_BASE; ?>services/desativar/<?= $servico['id_servico']; ?>" 
                                               class="btn-delete" 
                                               title="Desativar"
                                               onclick="return confirm('Tem certeza que deseja desativar este serviço?');">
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

    <!-- Modal -->
    <div class="modal fade" id="adicionarServico" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Adicionar Serviço</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>

                <form action="<?= URL_BASE; ?>services/add" method="POST" class="needs-validation" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nome do Serviço</label>
                                <input type="text" name="nome_servico" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Duração (minutos)</label>
                                <input type="number" name="duracao_servico" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Preço (R$)</label>
                                <input type="number" step="0.01" name="valor_servico" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status_servico" class="form-control" required>
                                    <option value="Ativo">Ativo</option>
                                    <option value="Inativo">Inativo</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Descrição</label>
                                <textarea name="desc_servico" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Observações</label>
                                <textarea name="obs_servico" class="form-control" rows="2" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Foto do Serviço</label>
                                <input type="file" name="foto_servico" class="form-control" accept="image/*" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Texto Alternativo da Imagem</label>
                                <input type="text" name="alt_servico" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Cadastrar Serviço</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function abrirModalAdicionar() {
            const modal = new bootstrap.Modal(document.getElementById('adicionarServico'));
            modal.show();
        }
    </script>
</body>
</html>
