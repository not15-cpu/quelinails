<?php


class Auth extends Model{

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

    public function getUserInfo($userId){
        $sql = "SELECT * FROM tbl_clientes WHERE id_clientes = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}