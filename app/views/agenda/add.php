<title><?=$titulo;?></title>

<link rel="stylesheet" href="<?=URL_BASE;?>assets/css/styles.css">
<div class="card card-info card-outline mb-4">
    <!--begin::Header-->
    <div class="card-header">
        <div class="card-title">Adicionar Serviço</div>
    </div>
    <!--end::Header-->
    <!--begin::Form-->
    <form action="<?=URL_BASE;?>agenda/add" method="POST" class="needs-validation" enctype="multipart/form-data">
        <!--begin::Body-->
        <div class="card-body">
            <!--begin::Row-->
            <div class="row g-3">

    <!-- Coluna do formulário -->
    <div class="col-md-8">
        <div class="row g-3">
            <div class="col-md-6">
                <input type="number" name="id" class="form-control" placeholder="Informe o ID do funcionário responsável" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="nome_atividade" class="form-control" placeholder="Informe um título para a atividade" required>
            </div>
            <div class="col-md-4">
                <input type="text" name="desc_atividade" class="form-control" placeholder="Descrição da atividade" required>
            </div>
            <div class="col-md-4">
                <input type="date" name="data_atividade" class="form-control" placeholder="Data de expiração da atividade" required>
            </div>
        </div>
        
        <!--end::Col-->
    </div>
    <!--end::Row-->
        </div>
        <!--end::Body-->
        <!--begin::Footer-->
        <div class="card-footer">
            <button class="btn btn-info" type="submit">Cadastro da Tarefa</button>
        </div>
        <!--end::Footer-->
    </form>
    <!--end::Form-->
</div>
<script src="<?=URL_BASE;?>assets/js/dash.js"></script>