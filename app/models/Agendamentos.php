<?php

class Agendamentos extends Model
{
    // Métodos para APIs

    public function getUserAgendamentos($id_cliente)
    {
        $sql = "SELECT * FROM tbl_agendamentos a INNER JOIN tbl_servico s ON a.id_servico = s.id_servico WHERE id_clientes = :id LIMIT 4";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id_cliente);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllUserAgendamentos($id_cliente)
    {
        $sql = "SELECT * FROM tbl_agendamentos a INNER JOIN tbl_servico s ON a.id_servico = s.id_servico WHERE id_clientes = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", $id_cliente);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getServicoByName($nome)
    {
        $sql = "SELECT id_servico FROM tbl_servico WHERE nome_servico = :link";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":link", $nome);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function postNovoAgendamento($id_cliente, $id_servico)
    {
        $sql = "INSERT INTO tbl_agendamentos(id_clientes, id_servico, data_dia_agendamento, data_hora_agendamento, status_agendamento)
                VALUES(:id_cliente, :id_servico, NOW(), NOW(), 'Pendente')";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_cliente', $id_cliente);
        $stmt->bindValue(':id_servico', $id_servico);

        if ($stmt->execute()) {
            return [
                'success' => true,
                'id_agendamento' => $this->db->lastInsertId()
            ];
        } else {
            return [
                'success' => false,
                'error' => $stmt->errorInfo()
            ];
        }
    }

    public function patchAtualizarAgendamento($dados, $id_agendamento, $id_cliente)
    {
        // Prepare an array to recognize the campos
        $campos = [];

        // Generate a loop to load the campos informations

        foreach ($dados as $campo => $valor) {
            $campos[] = "$campo = :$campo";
        }

        // Query do Update


        $sql = "UPDATE tbl_agendamentos SET " . implode(', ', $campos) . " WHERE id_agendamentos = :id AND id_clientes = :cliente";
        $stmt = $this->db->prepare($sql);
        foreach ($dados as $campo => $valor) {
            $stmt->bindValue($campo, $valor);
        }
        $stmt->bindValue(':id', $id_agendamento);
        $stmt->bindValue(':cliente', $id_cliente);
        return $stmt->execute();
    }

    public function getUserAgendamentosDash($userId)
    {
        $sql = "SELECT * FROM tbl_agendamentos a INNER JOIN tbl_servico s ON a.id_servico = s.id_servico WHERE id_clientes = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getAgendamentoInfo($id)
    {
        $sql = "
             SELECT * 
             FROM tbl_agendamentos a 
             INNER JOIN tbl_servico s ON a.id_servico = s.id_servico 
             INNER JOIN tbl_clientes c ON a.id_clientes = c.id_clientes 
             WHERE id_agendamentos = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function editarAgendamento($id, $dia, $hora)
    {
        $sql = "UPDATE tbl_agendamentos SET data_dia_agendamento = :dia, data_hora_agendamento = :hora WHERE id_agendamentos = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", $id);
        $stmt->bindValue(":dia", $dia);
        $stmt->bindValue(":hora", $hora);
        $stmt->execute();
        return $stmt;
    }


    /*****************************************************************/
    /***************************ADMIN********************************/
    /***************************************************************/


    public function getAgendamentos()
    {
        $sql = "SELECT * FROM tbl_agendamentos a INNER JOIN tbl_clientes c ON a.id_clientes = c.id_clientes INNER JOIN tbl_servico s ON a.id_servico = s.id_servico
        INNER JOIN tbl_funcionarios f ON a.id_funcionario = f.id_funcionario WHERE status_agendamento = 'Pendente' OR status_agendamento = 'Cancelado' OR status_agendamento = 'Confirmado'";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function postAceitarAgendamento($agendamentoId, $idFuncionario)
    {
        $sql = "UPDATE tbl_agendamentos SET status_agendamento = 'Confirmado' AND id_funcionario = ':funcId' WHERE id_agendamentos = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':funcId', $idFuncionario);
        $stmt->bindValue(':id', $agendamentoId);
        $stmt->execute();
        return $stmt;
    }
    public function postCancelarAgendamento($agendamentoId)
    {
        $sql = "UPDATE tbl_agendamentos SET status_agendamento = 'Cancelado' WHERE id_agendamentos = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $agendamentoId);
        $stmt->execute();
        return $stmt;
    }

    public function postDesativarAgendamento($agendamentoId)
    {
        $sql = "UPDATE tbl_agendamentos SET status_agendamento = 'Desativado' WHERE id_agendamentos = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindvalue(':id', $agendamentoId);
        $stmt->execute();
        return $stmt;
    }

    public function getAgendamentosConfirmados()
    {
        $sql = "
             SELECT * 
             FROM tbl_agendamentos a 
             INNER JOIN tbl_servico s ON a.id_servico = s.id_servico 
             INNER JOIN tbl_clientes c ON a.id_clientes = c.id_clientes 
             WHERE status_agendamento = 'Confirmado'";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function setFuncionario($idAgendamento,$idFuncionario){
        $sql = "UPDATE tbl_agendamentos
                SET id_funcionario = :funcId
                WHERE id_agendamentos = :agendaId";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":funcId", $idFuncionario);
        $stmt->bindValue(":agendaId", $idAgendamento);
        $stmt->execute();
        return $stmt;
    }

    

}
