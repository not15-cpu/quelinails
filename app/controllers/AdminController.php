<?php



class AdminController extends Controller{


    private $servicesModel;
    private $adminModel;
    private $funcModel;
    private $agendamentosModel;
    private $clientesModel;
    
    public function __construct()
    {
        $this->servicesModel = new Services();
        $this->agendamentosModel = new Agendamentos();
        $this->adminModel = new Admin();
        $this->clientesModel = new Clientes();
        $this->funcModel = new Funcionarios();
    }
    

    public function index(){
        

        $dados = array();

        $userId = $_SESSION['user_id'];

        $user = $this->clientesModel->getClienteInfo($userId);

        if($user['role'] !== 'Admin'){
            header("Location: " .URL_BASE. "dashboard");
            exit;
        }

        $dados['admin'] = $this->adminModel->getAdminInfo($userId);

        $dados['titulo'] = 'Admin CP | Quelinails';
        $dados['users'] = $this->adminModel->getTotalUsers();
        $dados['services'] = $this->adminModel->getTotalServices();
        $this->carregarViews('admin/dash', $dados);
    }

    public function agendamentos(){
        $dados = array();

        $userId = $_SESSION['user_id'];
        $user= $this->clientesModel->getClienteInfo($userId);

        if($user['role'] !== 'Admin'){
            header("Location: " .URL_BASE. "dashboard");
            exit;
        }

        $dados['titulo'] = 'Listar Agendamentos | Quelinails';
        $dados['conteudo'] = 'agendamentos/agendamentos/listar';
        $dados['users'] = $this->adminModel->getTotalUsers();
        $dados['clienteInfo'] = $this->clientesModel->getClienteInfo($userId);
        $dados['services'] = $this->adminModel->getTotalServices();
        $dados['funcionarios'] = $this->funcModel->getCargosDistintos();
        $dados['instrutores'] = $this->agendamentosModel->getAgendamentos();
        $this->carregarViews('dashboard', $dados);
    }

    public function aceitarAgendamento($idAgendamento){

            $cargo = filter_input(INPUT_POST, 'cargo_funcionario', FILTER_SANITIZE_SPECIAL_CHARS);
            var_dump($cargo);
            $escolhido = $this->funcModel->setRandFunc($cargo);

            if ($escolhido) {
                $aceitar = $this->agendamentosModel->postAceitarAgendamento($idAgendamento, $escolhido);
                if($aceitar){
                    header("Location: " . URL_BASE . "admin/agendamentos");
                    exit;
                } else {
                    echo '<h1>Erro ao confirmar agendamento</h1>';
                }
            
            } else {
                $_SESSION['msg'] = 'Nenhum funcionário disponível para esse cargo';
            }            
}

    public function cancelarAgendamento($idAgendamento){
        $cancelar = $this->agendamentosModel->postCancelarAgendamento($idAgendamento);
        
        if($cancelar){
            header("Location: " . URL_BASE . "admin/agendamentos");
            exit;
        }else{
            echo '<h1>Erro ao confirmar agendamento</h1>';
        }
    }
    public function desativarAgendamento($idAgendamento){
        $cancelar = $this->agendamentosModel->postDesativarAgendamento($idAgendamento);
        
        if($cancelar){
            header("Location: " . URL_BASE . "admin/agendamentos");
            exit;
        }else{
            echo '<h1>Erro ao destativar agendamento</h1>';
        }
    }

    function gerarLinkCurso($link)
    {
        $link = mb_strtolower($link, 'UTF-8');
        $caracter = [
            // Minúsculas
            'à' => 'a',
            'á' => 'a',
            'â' => 'a',
            'ã' => 'a',
            'ä' => 'a',
            'å' => 'a',
            'æ' => 'ae',
            'ç' => 'c',
            'ð' => 'd',
            'è' => 'e',
            'é' => 'e',
            'ê' => 'e',
            'ë' => 'e',
            'ì' => 'i',
            'í' => 'i',
            'î' => 'i',
            'ï' => 'i',
            'ñ' => 'n',
            'ò' => 'o',
            'ó' => 'o',
            'ô' => 'o',
            'õ' => 'o',
            'ö' => 'o',
            'ø' => 'o',
            'ù' => 'u',
            'ú' => 'u',
            'û' => 'u',
            'ü' => 'u',
            'ý' => 'y',
            'ÿ' => 'y',
            'ß' => 'ss',
            'ś' => 's',
            'š' => 's',
            ' ' => '-'
        ];

        $link = strtr($link, $caracter);
        return $link;
    }

    public function confirmados(){
        $dados = array();

        $funcId = $_SESSION['funcionario_id'] ?? null;
        $userId = $_SESSION['user_id'] ?? null;
        if(!isset($userId) && !isset($funcId)){
            header('Location: ' . URL_BASE . "auth");
            exit;
        }

        $dados['clienteInfo'] = $this->clientesModel->getClienteInfo($userId);
        $dados['funcionario'] = $this->funcModel->getFuncInfo($funcId);
        $dados['servicos'] = $this->agendamentosModel->getAgendamentosConfirmados();
        $dados['cargos'] = $this->funcModel->getCargosDistintos();
        $dados['titulo'] = 'Agendamentos Confirmados | Quelinails';
        $dados['conteudo'] = 'agendamentos/agendamentos/confirmados';
        $this->carregarViews('dashboard', $dados);
    }
    
    public function editarAgendamento($idAgendamento){
        $dados = array();
        
        $funcId = $_SESSION['funcionario_id'] ?? null;
        $userId = $_SESSION['user_id'] ?? null;
        if(!isset($userId) && !isset($funcId)){
            header('Location: ' . URL_BASE . "auth");
            exit;
        }

        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $cargo = filter_input(INPUT_POST, 'funcionario', FILTER_SANITIZE_SPECIAL_CHARS);

            $idFuncionario = $this->funcModel->getFuncInfoByName($cargo);

            $editar = $this->agendamentosModel->setFuncionario($idAgendamento, $idFuncionario);

            if($editar){
                $_SESSION['msg'] = 'Funcionário atribuído com sucesso!';
                header("Location: " . URL_BASE . "  admin/agendamentos");
                exit;
            }else{
                $_SESSION['msg'] = 'Ocorreu um erro ao tentar atribuir o funcionário!';
                header("Location: " . URL_BASE . "admin/agendamentos");
                exit;
            }
        }

        $dados['agendamento'] = $this->agendamentosModel->getAgendamentoInfo($idAgendamento);
        $dados['clienteInfo'] = $this->clientesModel->getClienteInfo($userId);
        $dados['funcionario'] = $this->funcModel->getFuncInfo($funcId);
        $dados['funcionarios'] = $this->funcModel->getFuncionarios();
        $dados['servicos'] = $this->agendamentosModel->getAgendamentosConfirmados();
        $dados['cargos'] = $this->funcModel->getCargosDistintos();
        $dados['titulo'] = 'Editar Agendamento | Quelinails';
        $dados['conteudo'] = 'agendamentos/agendamentos/editar';
        $this->carregarViews('dashboard', $dados);
    }
}