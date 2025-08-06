
<div class="edit-funcionarios card-info card-outline mb-4">

    <div class="card-header">
        <div class="card-title">Editar um Funcionário</div>
    </div>

    <form class="needs-validation" method="POST" action="<?= URL_BASE ?>services/editar/<?= $servico['id_servico'] ?>" enctype="multipart/form-data">
        <div class="card-body">
            <div class="row g-3">   


                <div class="col-md-8">

                    <div style="font-weight: 650;" class="row g-3">


                        <div class="col-md-6">
                            <label for="validationCustom02" class="form-label">Nome do Funcionário: </label>
                            <input type="text" name="nome" class="form-control" id="nome" value="<?= $funcionario['nome_funcionario'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="validationCustom02" class="form-label">Cargo do Funcionário:</label>
                            <select name="cargo_funcionario" class="form-select" id="validationCustom02" required>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= $role; ?>"><?= $role; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="validationCustom02" class="form-label">Foto do Funcionário: </label>
                            <input type="file" name="foto_servico" id="foto_funcionario" class="form-control" id="nome" value="<?= $servico['foto_servico'] ?>">
                        </div>
                    </div>
                    <img src="" id="img-form-func">

                </div>
                <!--end::Col-->
            </div>
            <!--end::Row-->
        </div>
        <!--end::Body-->
        <!--begin::Footer-->
        <div style="justify-content: end; display: flex;" class="card-footer">
            <button style="width: 180px; background: #0dcaf0;; color: white;" class="btn btn-info" type="submit">Editar Funcionário</button>
        </div>
        <!--end::Footer-->
    </form>
    <!--end::Form-->
</div>
<script src="<?= URL_BASE; ?>assets/js/script.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function (){

const visualizarImg  = document.getElementById('img-form-func');
const arquivo        = document.getElementById('foto_funcionario');

visualizarImg.addEventListener('click', function () {
    // alert("cliquei na img")
    // console.log("clique img")
    arquivo.click();
});    

arquivo.addEventListener('change', function(){

    if(arquivo.files && arquivo.files[0]){

        let render = new FileReader()
        render.onload = function(e){
            visualizarImg.src = e.target.result
        }

        render.readAsDataURL(arquivo.files[0])

    }

})

})
</script>