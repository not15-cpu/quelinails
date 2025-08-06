

<link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/dash.css">
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Tarefas do Dia</h3>
        <?php if($admin['role'] == 'Admin'): ?>
            <button class="text-bg-edit create-service"><a href="<?= URL_BASE; ?>agenda/add"><i class="bi bi-plus"></i> Adicionar Tarefa</button></a></td>
        <?php endif;?>
    </div>
    <!-- /.card-header -->
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Funcionário Responsável</th>
                    <th>Título Tarefa</th>
                    <th>Descrição Tarefa</th>
                    <th>Data Limite Tarefa</th>
                    <th>Status Tarefa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($agendamentos as $agenda): ?>
                    <tr class="align-middle">
                        <td><?=$agenda['nome_clientes'];?></td>
                        <td><?= $agenda['nome_tarefa']; ?></td>
                        <td><?= $agenda['desc_tarefa']; ?></td>
                        <td><?= $agenda['data_tarefa']; ?></td>
                        <td><?=$agenda['status_tarefa'];?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>