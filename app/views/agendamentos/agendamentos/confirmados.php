<link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/styles.css">
<link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/views.css">
<div class="agendamentos-lista mb-4 agendamentos">
    <div class="card-header">
        <h3 class="card-title">Lista de Agendamentos</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nome Serviço</th>
                    <th>Nome Cliente</th>
                    <th>Data e Hora do Agendamento</th>
                    <th>Funcionário</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($servicos as $servico): ?>
                        <tr class="align-middle professores">
                            <td><?= $servico['nome_servico']; ?></td>
                            <td><?= $servico['nome_clientes']; ?></td>
                            <td><?= $servico['data_dia_agendamento']; ?> - <?= $servico['data_hora_agendamento']; ?></td>
                            <td>
                                <select name="cargo_funcionario">
                                    <?php foreach($cargos as $funcionario): ?>
                                    <option value="<?=$funcionario['cargo_funcionario'];?>"><?=$funcionario['cargo_funcionario'];?></option>
                                    <?php endforeach;?>
                                </select>
                            </td>
                            <button style="background: #2ecc71;border:none;border-radius:15px;width:150px;height:40px;"><a style="color:#fff;text-decoration:none;" href="<?= URL_BASE; ?>admin/atribuirFuncionario/<?= $funcionario['id_funcionario']; ?>" id="btn">Atribuir Funcionário</a></button>
                        </tr>
                    <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>
