<?php



class ClientesController extends Controller{

    private $clienteModel;
    private $adminModel;
    public function __construct()
    {
        $this->clienteModel = new Clientes();
        $this->adminModel = new Admin();
    }

    public function listar(){
        $dados = array();

        $userId = $_SESSION['user_id'];
        $user= $this->clienteModel->getClienteInfo($userId);

        if($user['role'] !== 'Admin'){
            header("Location: " .URL_BASE. "dashboard");
            exit;
        }


        $dados['admin'] = $this->adminModel->getAdminInfo($userId);
        $dados['titulo'] = 'Listar Clientes | Quelinails';
        $dados['conteudo'] = 'clientes/listar';
        $dados['users'] = $this->adminModel->getTotalUsers();
        $dados['clienteInfo'] = $this->clienteModel->getClienteInfo($userId);
        $dados['services'] = $this->adminModel->getTotalServices();
        $dados['clientes'] = $this->clienteModel->getUsers();
        $this->carregarViews('dashboard', $dados);
    }

    public function editar($id){
        $dados = array();
        if(!isset($_SESSION['user_id'])){
            header("Location:" . URL_BASE . "auth");
            exit;
        }
        $dados['userInfo'] = $this->clienteModel->getClienteInfo($id);
        $user = $dados['userInfo'];

        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS);
            $senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_SPECIAL_CHARS) ?? $senha = $user['senha_clientes'];
            $cargo = filter_input(INPUT_POST, 'cargo', FILTER_SANITIZE_SPECIAL_CHARS);

            if($this->clienteModel->editarCliente($id, $nome, $email, $telefone, $senha, $cargo)){
                $_SESSION['msg'] = "Cliente editado com sucesso!";
                header('Location: ' . URL_BASE . 'clientes/listar');
                exit;
            } else {
                $_SESSION['msg'] = "Erro ao editar cliente.";
            }
        }

        

        $dados['users'] = $this->adminModel->getTotalUsers();
        $dados['services'] = $this->adminModel->getTotalServices();
        $dados['roles'] = $this->clienteModel->cargos();
        $userId = $_SESSION['user_id'];

        $user = $this->clienteModel->getClienteInfo($userId);

        if($user['role'] !== 'Admin'){
            header("Location: " .URL_BASE. "dashboard");
            exit;
        }

        $dados['admin'] = $this->adminModel->getAdminInfo($userId);
        $dados['titulo'] = 'Editar Cliente | Quelinails';
        
        $this->carregarViews('clientes/editar', $dados);
    }

    public function desativar($id){
        if($this->clienteModel->desativar($id)){
            $_SESSION['msg'] = "Cliente desativado com sucesso!";
        } else {
            $_SESSION['msg'] = "Erro ao desativar cliente.";
        }
        header('Location: ' . URL_BASE . 'clientes/listar');
        exit;
    }

}