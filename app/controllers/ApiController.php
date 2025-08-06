<?php

class ApiController extends Controller
{
    private $agendamentosModel;
    private $adminModel;
    private $serviceModel;
    private $authModel;
    private $avaliacaoModel;

    public function __construct()
    {
        $this->agendamentosModel = new Agendamentos();
        $this->serviceModel = new Services();
        $this->adminModel = new Admin();
        $this->authModel = new Auth();
        $this->avaliacaoModel = new Avaliacao();
}

    /***************SERVIÇOS*****************/

    public function AdicionarAgendamento(){
        $id_cliente = $_POST['id_cliente'];
        $id_servico = $_POST['id_servico'];

        if(!$id_cliente || !$id_servico) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Os campos de id são obrigatórios'
            ]);
            exit;
        }
        $resposta = $this->agendamentosModel->postNovoAgendamento($id_cliente, $id_servico);
        header('Content-Type: application/json');
        echo json_encode($resposta);
        exit;
    }

    public function listarAgendamentos($id_cliente){
        if(!$id_cliente){
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Os campos de id são obrigatórios'
            ]);
            exit;
        }
        $resposta = $this->agendamentosModel->getUserAgendamentos($id_cliente);
        header('Content-Type: application/json');
        echo json_encode($resposta);
        exit;
    }

    public function AtualizarAgendamento($id_agendamento, $id_cliente){
        if($_SERVER['REQUEST_METHOD'] === 'PATCH'){
            parse_str(file_get_contents("php://input"), $dados);

            if(empty($dados)){
                http_response_code(400);
                echo json_encode(["erro" => "Nenhum dado enviado para realizar a atualização"]);
                return;
            }
            $resultado = $this->agendamentosModel->patchAtualizarAgendamento($dados, $id_agendamento, $id_cliente);
            if($resultado){
                http_response_code(200);
                echo json_encode(["success" => "Agendamento atualizado com sucesso."]);
            }else{
                http_response_code(500);
                echo json_encode(["erro" => "Erro ao atualizar agendamento. Erro no servidor."]);
            }
        }else{
            http_response_code(405);
            echo json_encode(["erro" => "Método não permitido."]);
        }
    }

      public function editar($id_agendamento){
        $dadoss = array();
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            parse_str(file_get_contents("php://input"), $dados);

            if(empty($dados)){
                http_response_code(400);
                echo json_encode(["erro" => "Nenhum dado enviado para realizar a atualização"]);
                return;
            }
            if(session_status() === PHP_SESSION_NONE){
                session_start();
            }

            $id_cliente = $_SESSION['user_id'];
            $resultado = $this->agendamentosModel->patchAtualizarAgendamento($dados, $id_agendamento, $id_cliente);
            if($resultado){
                http_response_code(200);
                echo json_encode(["success" => "Agendamento atualizado com sucesso."]);
            }else{
                http_response_code(500);
                echo json_encode(["erro" => "Erro ao atualizar agendamento. Erro no servidor."]);
            }
        }
        $this->carregarViews('editar', $dadoss);
    }

    public function AdicionarServico(){
        $nome = $_POST['nome_servico'];
        $desc = $_POST['desc_servico'];
        $preco = $_POST['preco_servico'];
        $durac = $_POST['duracao_servico'];
        $status = $_POST['status_servico'];
        $obs = $_POST['obs_servico'];
        $foto = $_POST['foto_servico'];
        $alt = $_POST['alt_servico'];

        if(!$nome || !$desc) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Todoss campos são obrigatórios'
            ]);
            exit;
        }
        $resposta = $this->serviceModel->postNovoServico($nome, $desc, $preco, $durac, $status, $obs, $foto, $alt);
        header('Content-Type: application/json');
        echo json_encode($resposta);
        exit;
    }
    public function AtualizarServico($id){
        if($_SERVER['REQUEST_METHOD'] === 'PATCH'){
            parse_str(file_get_contents("php://input"), $dados);

            if(empty($dados)){
                http_response_code(400);
                echo json_encode(["erro" => "Nenhum dado enviado para realizar a atualização"]);
                return;
            }
            $resultado = $this->serviceModel->patchAtualizarServico($dados, $id);
            if($resultado){
                http_response_code(200);
                echo json_encode(["success" => "Servico atualizado com sucesso."]);
            }else{
                http_response_code(500);
                echo json_encode(["erro" => "Erro ao atualizar servico. Erro no servidor."]);
            }
        }else{
            http_response_code(405);
            echo json_encode(["erro" => "Método não permitido."]);
        }
    }

     /***************ADMIN*****************/

    public function AdicionarAdiministrador(){
        $id = $_POST['id_cliente'];

        if(!$id) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Todoss campos são obrigatórios'
            ]);
            exit;
        }
        $resposta = $this->adminModel->postNovoAdmin($id);
        header('Content-Type: application/json');
        echo json_encode($resposta);
        exit;        
    }
    public function  ListarAdministradores(){
        $admins = $this->adminModel->getAdmin();
        if (empty($admins)) {
            http_response_code(404);
            echo json_encode(["mensagem" => "Nenhum admin encontrado."]);
            return;
        } else {
            http_response_code(200);
            echo json_encode([$admins, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE]);
            return;
        }
    }

    /*****************************AUTHENTICATION****************************************/

    public function LoginCliente(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $email = $_POST['email_clientes'] ?? null;
            $senha = $_POST['senha_clientes'] ?? null;
            if(!$email || !$senha){
                http_response_code(400);
                    echo json_encode(["erro" => "Email e senha são obrigatórios!"]);
                    return;
            }
            $cliente = $this->authModel->login($email, $senha);
            if($cliente){
                http_response_code(200);
                    echo json_encode(["messagem" => "Login realizado com sucesso",
                                      "Cliente" => $cliente], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }else{
                http_response_code(401);
                echo json_encode(["erro" => "Email ou senha inválidos ou cliente inativo."]);
            }
        }else{
            http_response_code(405);
            echo json_encode(["erro" => "Método não permitido."]);
        }
    }

    public function cadastroCliente(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $nome = $_POST['nome_clientes'] ?? null;
            $email = $_POST['email_clientes'] ?? null;
            $senha = $_POST['senha_clientes'] ?? null;
            $telefone = $_POST['telefone_clientes'] ?? null;
            if(!$email || !$senha){
                http_response_code(400);
                    echo json_encode(["erro" => "Email e senha são obrigatórios!"]);
                    return;
            }
            $cliente = $this->authModel->cadastro($nome, $email, $senha, $telefone);
            if($cliente){
                http_response_code(200);
                    echo json_encode(["messagem" => "Cadastro realizado com sucesso",
                                      "Cliente" => $cliente], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }else{
                http_response_code(401);
                echo json_encode(["erro" => "Senha ou email não coincidem."]);
            }
        }else{
            http_response_code(405);
            echo json_encode(["erro" => "Método não permitido."]);
        }
    }

    // AVALICAÇÔES

    public function ListarAvaliacoes(){
        $avaliacoes = $this->avaliacaoModel->getAvaliacoes();
        if (empty($avaliacoes)) {
            http_response_code(404);
            echo json_encode(["mensagem" => "Nenhuma avaliacao encontrado."]);
            return;
        } else {
            http_response_code(200);
            echo json_encode([$avaliacoes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE]);
            return;
        }
    }

    public function CriarAvaliacao(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id_c = $_POST['id_cliente'] ?? null;
            $id_s = $_POST['id_servico'] ?? null;
            $content = $_POST['avalicao_conteudo'] ?? null;
            $star = $_POST['total_estrela'] ?? null;
            if(!$id_c || !$id_s){
                http_response_code(400);
                    echo json_encode(["erro" => "Os id's são obrigatórios!"]);
                    return;
            }
            $avaliacao = $this->avaliacaoModel->postNovaAvaliacao($id_c, $id_s, $content, $star);
            if($avaliacao){
                http_response_code(200);
                    echo json_encode(["messagem" => "Avaliacao criada com sucesso",
                                      "Avalicacao" => $avaliacao], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }else{
                http_response_code(401);
                echo json_encode(["erro" => "Senha ou email não coincidem."]);
            }
        }
    }
    public function AtualizarAvaliacao($id_avaliacao, $id_cliente){
        if($_SERVER['REQUEST_METHOD'] === 'PATCH'){
            parse_str(file_get_contents("php://input"), $dados);

            if(empty($dados)){
                http_response_code(400);
                echo json_encode(["erro" => "Nenhum dado enviado para realizar a atualização"]);
                return;
            }
            $resultado = $this->avaliacaoModel->patchAtualizarAvaliacao($dados, $id_avaliacao, $id_cliente);
            if($resultado){
                http_response_code(200);
                echo json_encode(["success" => "Avalicação atualizada com sucesso."]);
            }else{
                http_response_code(500);
                echo json_encode(["erro" => "Erro ao atualizar avaliação. Erro no servidor."]);
            }
        }else{
            http_response_code(405);
            echo json_encode(["erro" => "Método não permitido."]);
        }
    }
}