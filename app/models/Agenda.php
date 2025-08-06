<?php


class Agenda extends Model{

    public function getAgenda($userId){
        $sql = "SELECT * FROM tbl_agenda a INNER JOIN tbl_clientes c ON a.user_id = c.id_clientes 
                WHERE user_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserAgenda($userId){
        $sql = "SELECT * FROM tbl_agenda WHERE = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addActivity($funcionario,$id, $nome, $desc, $data){
        $sql = "INSERT INTO tbl_agenda(funcionario_id, user_id, nome_tarefa, desc_tarefa, data_tarefa)
                VALUES (:funcionario, :user, :nome, :desc, :data)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":funcionario", $funcionario);
        $stmt->bindValue(":user", $id);
        $stmt->bindValue(":nome", $nome);
        $stmt->bindValue(":desc", $desc);
        $stmt->bindValue(":data", $data);
        $stmt->execute();
        return $stmt;
    }
}