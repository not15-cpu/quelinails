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
                    <h3>Editar Serviço</h3>
                </div>

                <form method="POST" action="<?= URL_BASE ?>services/editar/<?= $servico['id_servico'] ?>" enctype="multipart/form-data" class="needs-validation">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nome do Serviço</label>
                                <input type="text" name="nome" class="form-control" value="<?= $servico['nome_servico'] ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Descrição do Serviço</label>
                                <input type="text" name="desc" class="form-control" value="<?= $servico['desc_servico'] ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Preço do Serviço (R$)</label>
                                <input type="number" step="0.01" name="preco" class="form-control" value="<?= $servico['preco_servico'] ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Duração (minutos)</label>
                                <input type="number" name="duracao" class="form-control" value="<?= $servico['duracao_servico'] ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="Ativo" <?= $servico['status_servico'] === 'Ativo' ? 'selected' : ''; ?>>Ativo</option>
                                    <option value="Inativo" <?= $servico['status_servico'] === 'Inativo' ? 'selected' : ''; ?>>Inativo</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Observações</label>
                                <input type="text" name="obs" class="form-control" value="<?= $servico['obs_servico'] ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Foto do Serviço</label>
                                <input type="file" name="foto_servico" id="foto_servico" class="form-control" accept="image/*">
                                <small class="text-muted">Deixe em branco para manter a foto atual</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Preview da Imagem</label>
                                <img src="<?= URL_BASE; ?>uploads/servicos/<?= $servico['foto_servico']; ?>" 
                                     id="img-form" 
                                     class="image-preview" 
                                     alt="Preview da imagem">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= URL_BASE; ?>services/listar" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const visualizarImg = document.getElementById('img-form');
            const arquivo = document.getElementById('foto_servico');

            visualizarImg.addEventListener('click', function() {
                arquivo.click();
            });

            arquivo.addEventListener('change', function() {
                if (arquivo.files && arquivo.files[0]) {
                    let reader = new FileReader();
                    reader.onload = function(e) {
                        visualizarImg.src = e.target.result;
                    }
                    reader.readAsDataURL(arquivo.files[0]);
                }
            });
        });
    </script>
</body>
</html>