<?php


class Clientes extends Model{

    public function login($email, $senha){
        $sql = "SELECT * FROM tbl_clientes WHERE email_clientes = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if($user && password_verify($senha, $user['senha_clientes'])){
            return $user;
        }

        return false;
    }

    
    public function loginFuncionario($email, $senha){
        $sql = "SELECT * FROM tbl_funcionarios WHERE email_funcionario = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
        $stmt->execute();
        $funcionario = $stmt->fetch(PDO::FETCH_ASSOC);
        if($funcionario && password_verify($senha, $funcionario['senha_funcionario'])){
            return $funcionario;
        }
        
        return false;
    }

    public function cadastro($nome, $email, $senha, $telefone){
        $sql = "INSERT INTO tbl_clientes(nome_clientes, email_clientes, senha_clientes, telefone_clientes)
                VALUES(:nome, :email, :senha, :telefone)";
        $stmt = $this->db->prepare($sql);
        $pass = password_hash($senha, PASSWORD_DEFAULT);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':senha', $pass);
        $stmt->bindValue(':telefone', $telefone);
        if($stmt->execute()){
            return [
                'success' => true,
                'id_clientes' => $this->db->lastInsertId()
            ];
        } else {
            return [
                'success' => false,
                'error' => $stmt->errorInfo()
            ];
        }
    }
    public function getClienteInfo($userId){
        $sql = 'SELECT * FROM tbl_clientes WHERE id_clientes = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $userId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUsers(){
        $sql = "SELECT * FROM tbl_clientes";
        $stmt = $this->db->query($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function editarCliente($id, $nome, $email, $telefone, $senha, $cargo){
        $sql = "UPDATE tbl_clientes 
                SET nome_clientes = :nome, email_clientes = :email, telefone_clientes = :telefone, senha_clientes = :senha, role = :role 
                WHERE id_clientes = :id";
        $stmt = $this->db->prepare($sql);
        $pass = password_hash($senha, PASSWORD_BCRYPT);
        $stmt->bindValue(":id", $id);
        $stmt->bindValue(":nome", $nome);
        $stmt->bindValue(":email", $email);
        $stmt->bindValue(":telefone", $telefone);
        $stmt->bindValue(":senha", $pass);
        $stmt->bindValue(":role", $cargo);
        $stmt->execute();
        return $stmt;
    }

    public function desativar($id){
        $sql = "UPDATE tbl_clientes SET status_clientes = 'Desativado' WHERE id_clientes = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        return $stmt;
    }

    public function cargos(){
        $sql = "SELECT DISTINCT role FROM tbl_clientes";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}