<link rel="stylesheet" href="<?=URL_BASE;?>assets/css/styles.css">
<link rel="stylesheet" href="<?=URL_BASE;?>assets/css/views.css">
<div class="appointment-section">
    <div class="section-title">
        <h3>Seus Agendamentos</h3>
    </div>
    <div class="appointments">
        <?php foreach ($agendamento as $agendamentos): ?>
            <?php
            $dias = [
                'Sunday' => 'Domingo',
                'Monday' => 'Segunda-feira',
                'Tuesday' => 'Terça-feira',
                'Wednesday' => 'Quarta-feira',
                'Thursday' => 'Quinta-feira',
                'Friday' => 'Sexta-feira',
                'Saturday' => 'Sábado'
            ];

            $timestamp = strtotime($agendamentos['data_dia_agendamento']);
            $diaIngles = date('l', $timestamp);
            $diaSemana = $dias[$diaIngles];
            ?>
            <div class="appointment-card">
                <div class="appointment-info">
                    <p><?= $agendamentos['status_agendamento']; ?></p>
                    <p class="appoinment-date"><?=$agendamentos['data_dia_agendamento'];?></p>
                    <p class="appoinment-date">Horário Agendado: <?=$agendamentos['data_hora_agendamento'];?></p>             
                    <p class="appointment-date"><?= $diaSemana; ?></p>
                    <h4 class="appointment-service"><?= $agendamentos['nome_servico']; ?></h4>
                    <p class="appointment-details"><?= $agendamentos['duracao_servico']; ?></p>
                </div>

                <div class="appointment-actions">
                    <a href="#" class="btn btn-whatsapp"><i class="fab fa-whatsapp" style="margin-right: 5px;margin-left:-10px;"></i>WhatsApp</a>
                    <a href="<?= URL_BASE; ?>agendamentos/editar/<?= $agendamentos['id_agendamentos']; ?>" class="btn" style="color:#333;background:#FCE4EC"><i class="fas fa-pen" style="margin-right: 5px;margin-left:-10px;"></i> Editar</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</main>