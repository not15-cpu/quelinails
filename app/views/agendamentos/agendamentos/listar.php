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
                    <th>Editar</th>
                    <th>Funcionário</th>
                    <th>Status Agendamento</th>
                    <th>Comunicar Cliente</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($instrutores as $instrutor): ?>
                    <tr class="align-middle professores">
                        <td><?= $instrutor['nome_servico']; ?></td>
                        <td><?= $instrutor['nome_clientes']; ?></td>
                        <td><?= $instrutor['data_dia_agendamento']; ?> - <?= $instrutor['data_hora_agendamento']; ?></td>
                        <td><?php if ($instrutor['status_agendamento'] === 'Confirmado'): ?>
                            <button style="background: #fd7e14;border:none;border-radius:15px;width:220px;height:40px;padding:10px;text-align:center;" class="text-bg-edit"><a style="color:#fff;text-decoration:none;" href="<?= URL_BASE; ?>admin/editarAgendamento/<?= $instrutor['id_agendamentos']; ?>"><i class="bi bi-pen"></i> Editar Agendamento</button></a>
                        </td>
                        <?php endif; ?>
                        
                        <td><?php if ($instrutor['status_agendamento'] === 'Confirmado'): ?>
                            <?= $instrutor['nome_funcionario'];?>
                            <?php endif; ?>
                        </td>
                    <td><?php if ($instrutor['status_agendamento'] === 'Confirmado'): ?>
                            <button style="background: #dc3545;border:none;border-radius:15px;width:150px;height:40px;"><a style="color:#fff;text-decoration:none;" href="<?= URL_BASE; ?>admin/cancelarAgendamento/<?= $instrutor['id_agendamentos']; ?>">Cancelar</a></button>
                        <?php elseif ($instrutor['status_agendamento'] === 'Pendente'): ?>
                            <?php $link = $this->gerarLinkCurso($instrutor['nome_servico']); ?>
                            <button style="background: #2ecc71;border:none;border-radius:15px;width:150px;height:40px;"><a style="color:#fff;text-decoration:none;" href="<?= URL_BASE; ?>admin/aceitarAgendamento/<?= $link; ?>" id="btn">Confirmar</a></button>
                        <?php else: ?>
                            <button style="background: #a71d2a;border:none;border-radius:15px;width:150px;height:40px;"><a style="color:#fff;text-decoration:none;">Cancelado</a></button>
                        <?php endif; ?>
                    </td>
                    <?php
                    $mensagem = "Olá, " . $instrutor['nome_clientes'] .
                        "! Gostaria de saber se o seu agendamento para o serviço: " .
                        $instrutor['nome_servico'] .
                        " está confirmado?";
                    $link = "https://wa.me/" . $instrutor['telefone_clientes'] . "?text=" . urlencode($mensagem);
                    ?>

                    <td><button style="background: #fd7e14;border:none;border-radius:15px;width:220px;height:40px;padding:10px;text-align:center;" class="text-bg-edit"><a style="color:#fff;text-decoration:none;" href="<?= $link; ?>"><i class="bi bi-telephone"></i> Comunicar Cliente</button></a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<script>
    const cargo = document.getElementById('cargo');
    const button = document.getElementById('btn');

    button.addEventListener('click', () => {
        const cargoSelecionado = cargo.value;

        // Monta os dados como um objeto
        const formData = new FormData();
        formData.append('cargo_funcionario', cargoSelecionado);

        // Envia via POST usando fetch
        fetch('<?= URL_BASE ?>admin/aceitarAgendamento/<?= $link; ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erro na requisição');
                }
                return response.text(); // ou .json() se for JSON
            })
            .then(data => {
                // Aqui você pode tratar a resposta como quiser
                console.log('Resposta:', data);
                // Redirecionar ou exibir sucesso
                window.location.href = '<?= URL_BASE ?>admin/agendamentos';
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao enviar o agendamento.');
            });
    });
</script>