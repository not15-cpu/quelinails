<?php


class Avaliacao extends Model{

    public function getAvaliacoes(){
        $sql = "SELECT * FROM tbl_avalicacoes";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function postNovaAvaliacao($id_c, $id_s, $content, $star){
        $sql = "INSERT INTO tbl_avalicacoes(id_cliente, id_servico, avaliacao_conteudo, total_estrelas)
                VALUES(:idC, :idS, :content, :totalE)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':idC', $id_c);    
        $stmt->bindValue(':idS', $id_s);    
        $stmt->bindValue(':content', $content);    
        $stmt->bindValue(':totalE', $star);
        if($stmt->execute()){
            return [
                'success' => true,
                'id_avaliacao' => $this->db->lastInsertId()
            ];
        } else {
            return [
                'success' => false,
                'error' => $stmt->errorInfo()
            ];
        }
    }
    public function patchAtualizarAvaliacao($dados, $id_avaliacao, $id_cliente){
        // Prepare an array to recognize the campos
        $campos = [];

        // Generate a loop to load the campos informations

        foreach($dados as $campo => $valor)
        {
            $campos[] = "$campo = :$campo"; 
        }

        // Query do Update


        $sql = "UPDATE tbl_avalicacoes SET " . implode(', ', $campos) . " WHERE id_avaliacao = :id AND id_cliente = :cliente";
        $stmt = $this->db->prepare($sql);
        foreach($dados as $campo => $valor)
        {
            $stmt->bindValue($campo, $valor);
        }
        $stmt->bindValue(':id', $id_avaliacao);
        $stmt->bindValue(':cliente', $id_cliente);
        return $stmt->execute();
    }
}