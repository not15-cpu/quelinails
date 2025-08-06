<div class="appointment-section">
                <div class="section-title">
                    <h3>Seus Agendamentos</h3>
                    <a href="<?=URL_BASE;?>agendamentos" class="view-all">Ver todos</a>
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
                                <a href="https://github.com/not15-cpu" target="_blank" class="btn btn-whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>


            <div class="service-section">
                <div class="section-title">
                    <h3>Serviços Disponíveis</h3>
                </div>
                <div class="services">
                    <?php foreach ($servico as $linha): ?>
                        <div class="service-card">
                            <img class="service-image" src="<?=URL_BASE;?>uploads/servicos/<?=$linha['foto_servico'];?>" alt="">
                            <h4 class="service-title"><?= $linha['nome_servico']; ?></h4>
                            <p class="service-desc"><?= $linha['desc_servico']; ?></p>
                            <div class="service-price">R$ <?= number_format($linha['preco_servico'], 2, ',', '.'); ?></div>
                            <?php $link = $this->gerarLinkServico($linha['nome_servico']);?>
                            <button class="agendar"><a href="<?= URL_BASE; ?>services/agendar/<?= $link; ?>">Agendar</a></button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="see-all"><a href="<?= URL_BASE; ?>services" class="view-all">Veja todos os nossos serviços</a></button>
            </div>
        </main>