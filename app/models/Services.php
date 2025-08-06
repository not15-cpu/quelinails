<?php


class Services extends Model
{
    public function getServices(){
        $sql = "SELECT * FROM tbl_servico WHERE status_servico = 'Ativo' LIMIT 12";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function postNovoServico($nome, $desc, $preco, $durac, $status, $obs, $foto, $alt){
        $sql = "INSERT INTO tbl_servico(nome_servico, desc_servico, preco_servico, duracao_servico, status_servico, obs_servico, foto_servico, alt_servico) 
                VALUES(:nome, :desc, :preco, :duracao, :status, :obs, :foto, :alt)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':desc', $desc);
        $stmt->bindValue(':preco', $preco);
        $stmt->bindValue(':duracao', $durac);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':obs', $obs);
        $stmt->bindValue(':foto', $foto);
        $stmt->bindValue(':alt', $alt);
        if($stmt->execute()){
            return [
                'success' => true,
                'message' => 'Servico adicionado com sucesso.',
                'id_servico' => $this->db->lastInsertId()
            ];
        } else {
            return [
                'success' => false,
                'error' => $stmt->errorInfo()
            ];
        }
    }
    public function patchAtualizarServico($dados, $id){
        // Prepare an array to recognize the campos
        $campos = [];

        // Generate a loop to load the campos informations

        foreach($dados as $campo => $valor)
        {
            $campos[] = "$campo = :$campo"; 
        }

        // Query do Update


        $sql = "UPDATE tbl_servico SET " . implode(', ', $campos) . " WHERE id_servico = :id_servico";
        $stmt = $this->db->prepare($sql);
        foreach($dados as $campo => $valor)
        {
            $stmt->bindValue($campo, $valor);
        }
        $stmt->bindValue(':id_servico', $id);
        return $stmt->execute();
    }

 public function updateFotoServico($id, $foto)
    {

        $sql  = "UPDATE tbl_servico SET foto_servico = :foto WHERE id_servico = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':foto', $foto);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
    }

    public function addService($dadosServico){
        $sql = "INSERT INTO tbl_servico(nome_servico, desc_servico, preco_servico, duracao_servico, status_servico, obs_servico, alt_servico) 
                VALUES(:nome, :desc, :preco, :duracao, :status, :obs, :alt)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nome', $dadosServico['nome_servico']);
        $stmt->bindValue(':desc', $dadosServico['desc_servico']);
        $stmt->bindValue(':preco', $dadosServico['preco_servico']);
        $stmt->bindValue(':duracao', $dadosServico['duracao_servico']);
        $stmt->bindValue(':status', $dadosServico['status_servico']);
        $stmt->bindValue(':obs', $dadosServico['obs_servico']);
        $stmt->bindValue(':alt', $dadosServico['alt_servico']);
        $stmt->execute();
        return $stmt;   
    }

    public function getServiceInfo($id){
        $sql = "SELECT * FROM tbl_servico WHERE id_servico = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllServices(){
        $sql = "SELECT * FROM tbl_servico";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function editarServico($id, $nome, $desc, $preco, $duracao, $obs, $foto){
        $sql = "UPDATE tbl_servico SET nome_servico = :nome, desc_servico = :desc, preco_servico = :preco,
                duracao_servico = :time, obs_servico = :obs, foto_servico = :foto WHERE id_servico = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":nome", $nome);
        $stmt->bindValue(":desc", $desc);
        $stmt->bindValue(":preco", $preco);
        $stmt->bindValue(":time", $duracao);
        $stmt->bindValue(":obs", $obs);
        $stmt->bindValue(":foto", $foto);
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        return $stmt;
    }

    public function desativar($id){
        $sql = "UPDATE tbl_servico SET status_servico = 'Desativado' WHERE id_servico = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        return $stmt;
    }
    public function ativar($id){
        $sql = "UPDATE tbl_servico SET status_servico = 'Ativo' WHERE id_servico = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        return $stmt;
    }

    public function buscarServico($nome){
        $sql = "SELECT * FROM tbl_servico WHERE nome_servico LIKE :q";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":q", "%$nome%");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}