<link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/views.css">
<link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/styles.css">
<div class="edit-funcionarios card-info card-outline mb-4">

    <div class="card-header">
        <div class="card-title">Editar um Agendamento</div>
        <div class="card-sub-title">⚠️Veja todos os funcionários para saber qual atribuir para cada agendamento!⚠️</div>
    </div>

    <form class="needs-validation" method="POST" action="<?= URL_BASE ?>agendamentos/editar/<?= $agendamento['id_servico'] ?>" enctype="multipart/form-data">
        <div class="card-body">
            <div class="row g-3">


                <div class="col-md-8">

                    <div style="font-weight: 650;" class="row g-3">


                        <div class="col-md-6">
                            <label for="validationCustom02" class="form-label">Nome do Serviço: </label>
                            <input type="text" class="form-control" id="nome" value="<?= $agendamento['nome_servico'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="validationCustom02" class="form-label">Cargo do Funcionário:</label>
                            <select name="funcionario" class="form-select" id="validationCustom02" required>
                                <?php foreach ($funcionarios as $role): ?>
                                    <option value="<?= $role['nome_funcionario']; ?>"><?= $role['nome_funcionario']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <!--end::Col-->
            </div>
            <!--end::Row-->
        </div>
        <!--end::Body-->
        <!--begin::Footer-->
        <div style="justify-content: end; display: flex;" class="card-footer">
            <button style="width: 180px;height:40px;padding:10px;border: solid 1px #333;border-radius:10px;background: #0dcaf0;; color: #000;" class="btn btn-info" type="submit">Editar Agendamento</button>
        </div>
        <!--end::Footer-->
    </form>
    <!--end::Form-->
</div>