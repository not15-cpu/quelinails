<?php



class Funcionarios extends Model
{

    /* Nada d+ só sdds de comentar alguma coisa na mrd do código kkskskskskksksk */

    public function getFuncionarios()
    {

        /* Está merda vai puxar todos os funcionários que não estiverem demitidos */

        $sql = "SELECT * FROM tbl_funcionarios WHERE status_funcionario != 'Demitido'";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* Está merda que vou fazer agora vai pegar a mrd do id de um funcionário e encaixá-lo em uma função */

    public function getFuncInfoByName($cargo){
        $sql = "SELECT id_funcionario FROM tbl_funcionario WHERE nome_funcionario = :nome";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":nome", $cargo);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getFuncInfo($func_id)
    {
        $sql = "SELECT * FROM tbl_funcionarios WHERE id_funcionario = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", $func_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function postNovoFuncionario($dadosFuncionario){
        $sql = "INSERT INTO tbl_funcionarios(nome_funcionario, email_funcionario, senha_funcionario, cargo_funcionario, role, status_funcionario)
                VALUES(:nome, :email, :senha, :cargo, 'Funcionário' ,'Ativo')";
        $stmt = $this->db->prepare($sql);
        $hash = password_hash($dadosFuncionario['senha_funcionario'], PASSWORD_BCRYPT);
        $stmt->bindValue(':nome', $dadosFuncionario['nome_funcionario']);
        $stmt->bindValue(':email', $dadosFuncionario['email_funcionario']);
        $stmt->bindValue(':senha', $hash);
        $stmt->bindValue(':cargo', $dadosFuncionario['cargo_funcionario']);
        $stmt->execute();
        return $stmt;
    }

     public function updateFotoFuncionario($id_funcionario, $upload)
    {

        $sql  = "UPDATE tbl_funcionarios SET foto_funcionario = :foto WHERE id_funcionario = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':foto', $upload);
        $stmt->bindValue(':id', $id_funcionario);
        $stmt->execute();
    }

    public function editarFuncionario($id, $email, $cargo,  $foto)
    {
        $sql = "UPDATE tbl_funcionarios 
            SET 
                email_funcionario = :email,
                cargo_funcionario = :cargo,
                foto_funcionario = :foto 
            WHERE 
                id_funcionario = :id
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":email", $email);
        $stmt->bindValue(":cargo", $cargo);
        $stmt->bindValue(":foto", $foto);
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        return $stmt;
    }

    public function desativarFuncionario($id){
        $sql = "UPDATE tbl_funcionarios SET status_funcionario = 'Desativado' WHERE id_funcionario = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        return $stmt;
    }

    public function ativarFuncionario($id){
        $sql = "UPDATE tbl_funcionarios SET status_funcionario = 'Ativo' WHERE id_funcionario = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        return $stmt;
    }

    public function getCargos(){
    $sql = "SHOW COLUMNS FROM tbl_funcionarios LIKE 'cargo_funcionario'";
    $stmt = $this->db->query($sql);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    // Extrai os valores do ENUM
    $enum = $row['Type']; // Ex: enum('Manicure','Cabeleireira','Recepcionista')
    $enum = str_replace(["enum(", ")", "'"], "", $enum);
    $cargos = explode(",", $enum);

    return $cargos;
}

public function getFotoFuncionario($id){
    $sql = "SELECT foto_funcionario FROM tbl_funcionarios WHERE id_funcionario = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(":id", $id);
    $stmt->execute();
    $foto = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($foto) {
        return $foto['foto_funcionario'];
    } else {
        return null; // Retorna null se não encontrar o funcionário
    }
}

public function demitirFuncionario($id){
    $sql = "UPDATE tbl_funcionarios SET status_funcionario = 'Demitido' WHERE id_funcionario = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(":id", $id);
    $stmt->execute();
    return $stmt;
}

public function setRandFunc($cargo){
    $sql = "SELECT id_funcionario FROM tbl_funcionarios WHERE cargo_funcionario = :cargo";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(":cargo", $cargo);
    $stmt->execute();
    $funcionario = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if(count($funcionario) > 0){
        $escolhido = $funcionario[array_rand($funcionario)];
        return $escolhido['id_funcionario'];
    }else{
        return null;
    }
}

public function getCargosDistintos(){
    $sql = "SELECT DISTINCT cargo_funcionario FROM tbl_funcionarios WHERE cargo_funcionario != 'Recepcionista' AND cargo_funcionario != 'Administradora' ORDER BY cargo_funcionario ASC";
    $stmt = $this->db->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}