<?php



class Admin extends Model
{
    public function postNovoAdmin($id)
    {
        $sql = "INSERT INTO tbl_admin(id_cliente) VALUES(:id)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        
        if($stmt->execute()){
            return [
                'success' => true,
                'message' => 'Administrador Registrado com Sucesso',
                'id_admin' => $this->db->lastInsertId()
            ];
        } else {
            return [
                'success' => false,
                'error' => $stmt->errorInfo()
            ];
        }
    }
    public function getAdmin(){
        $sql = "SELECT * FROM tbl_admin a INNER JOIN tbl_clientes c ON a.id_cliente = c.id_clientes";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*****************************************************/
    /*******************ADMIN CP*************************/
    /***************************************************/

    public function getTotalUsers(){
        $sql = "SELECT COUNT(*) as total_users FROM tbl_clientes";
        $stmt = $this->db->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAdminInfo($userId){
        $sql = "SELECT * FROM tbl_clientes WHERE id_clientes = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", $userId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getTotalServices(){
        $sql = "SELECT COUNT(*) as total_servicos FROM tbl_servico";
        $stmt = $this->db->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAgendas(){
        $sql = "SELECT * FROM tbl_agenda a INNER JOIN tbl_clientes c ON a.user_id = c.id_clientes";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}