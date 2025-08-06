<title><?=$titulo;?></title>

<link rel="stylesheet" href="<?=URL_BASE;?>public/assets/css/styles.css">
<link rel="stylesheet" href="<?= URL_BASE; ?>assets/css/views.css">
<div class="card card-info card-outline mb-4">
    <!--begin::Header-->
    <div class="card-header">
        <div class="card-title">Adicionar Serviço</div>
    </div>
    <!--end::Header-->
    <!--begin::Form-->
    <form action="<?=URL_BASE;?>services/add" method="POST" class="needs-validation" enctype="multipart/form-data">
        <!--begin::Body-->
        <div class="card-body">
            <!--begin::Row-->
            <div class="row g-3">

    <!-- Coluna do formulário -->
    <div class="col-md-8">
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" name="nome_servico" class="form-control" placeholder="Informe um nome para o serviço" required>
            </div>
            <div class="col-md-4">
                <input type="number" name="duracao_servico" class="form-control" placeholder="Duração do Serviço" required>
            </div>
            <div class="col-md-4">
                <input type="number" name="valor_servico" class="form-control" placeholder="Valor do Serviço" required>
            </div>
            <div class="col-md-8">
                <textarea name="desc_servico" class="form-control" placeholder="Descrição do Serviço" required></textarea>
            </div>
            <div class="col-md-4">
                <input type="text" name="status_servico" class="form-control" placeholder="Status Serviço" required>
            </div>
            <div class="col-md-4">
                <input type="text" name="obs_servico" class="form-control" placeholder="Obs sobre o serviço" required>
            </div>
            <div class="col-md-4">
                <input type="text" name="foto_servico" class="form-control" placeholder="Foto Serviço ( apenas nome pq estou com preguiça de fazer todo o esquema para passar arquivo então vai ser nome mesmo nessa mrd )" required>
            </div>
            <div class="col-md-4">
                <input type="text" name="alt_servico" class="form-control" placeholder="Nome caso a imagem não carregue" required>
            </div>
        </div>
        
        <!--end::Col-->
    </div>
    <!--end::Row-->
        </div>
        <!--end::Body-->
        <!--begin::Footer-->
        <div class="card-footer">
            <button class="btn btn-info" type="submit">Cadastro do Serviço</button>
        </div>
        <!--end::Footer-->
    </form>
    <!--end::Form-->
</div>
<script src="<?=URL_BASE;?>assets/js/dash.js"></script>