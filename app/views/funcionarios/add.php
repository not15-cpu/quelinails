<title><?=$titulo;?></title>

<link rel="stylesheet" href="<?=URL_BASE;?>assets/css/styles.css">
<div class="card card-info card-outline mb-4">
    <!--begin::Header-->
    <div class="card-header">
        <div class="card-title">Adicionar Funcionário</div>
    </div>
    <!--end::Header-->
    <!--begin::Form-->
    <form action="<?=URL_BASE;?>funcionario/add" method="POST" class="needs-validation" enctype="multipart/form-data">
        <!--begin::Body-->
        <div class="card-body">
            <!--begin::Row-->
            <div class="row g-3">

    <!-- Coluna do formulário -->
    <div class="col-md-8">
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" name="nome_funcionario" class="form-control" placeholder="Informe o nome do funcionário" required>
            </div>
            <div class="col-md-4">
                <input type="text" name="email_funcionario" class="form-control" placeholder="Informe um email para o funcionário" required>
            </div>
            <div class="col-md-4">
                <input type="password" name="senha_funcionario" class="form-control" id="passwordHideShow" placeholder="Insira uma senha do Funcionário" required>
                <button id="eyeBtn" type="button"><i class="fas fa-eye"></i></button>
            </div>
        </div>
        
        <!--end::Col-->
    </div>
    <!--end::Row-->
        </div>
        <!--end::Body-->
        <!--begin::Footer-->
        <div class="card-footer">
            <button class="btn btn-info" type="submit">Cadastro do Funcionário</button>
        </div>
        <!--end::Footer-->
    </form>
    <!--end::Form-->
</div>
<script>
const eyeButton = document.getElementById('eyeBtn');
const input = document.getElementById('passwordHideShow');
    
eyeButton.addEventListener('click', () => {
    if(input.type === 'password'){
        input.type = 'text';
        eyeButton.innerHTML = '<i class="fas fa-eye-slash"></i>'; 
    }else{
        input.type = 'password';
        eyeButton.innerHTML = '<i class="fas fa-eye"></i>';
    }
})
</script>