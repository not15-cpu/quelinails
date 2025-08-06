<?php


class AgendaController extends Controller{

    private $adminModel;
    private $agendaModel;
    private $clientesModel;

    public function __construct()
    {
        $this->adminModel = new Admin();
        $this->agendaModel = new Agenda();
        $this->clientesModel = new Clientes();
    }

    public function index(){
        $dados = array();

        $userId = $_SESSION['user_id'];

        $dados['admin'] = $this->adminModel->getAdminInfo($userId);
        $dados['agendamentos'] = $this->adminModel->getAgendas();
        $dados['agendas'] = $this->agendaModel->getAgenda($userId);
        $dados['users'] = $this->adminModel->getTotalUsers();   
        $dados['clienteInfo'] = $this->clientesModel->getClienteInfo($userId);
        $dados['services'] = $this->adminModel->getTotalServices();
        $dados['titulo'] = 'Agenda do Dia | Quelinails';
        $dados['conteudo'] = 'agenda/listar';
        $this->carregarViews('dashboard', $dados);

    }

    public function add(){
        $dados = array();

        $dados['conteudo'] = 'agenda/add';

        $userId = $_SESSION['user_id'];

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $funcionario = filter_input(INPUT_POST,'id', FILTER_SANITIZE_NUMBER_INT);
        $id = filter_input(INPUT_POST,'id', FILTER_SANITIZE_NUMBER_INT);
        $nome = filter_input(INPUT_POST,'nome_atividade', FILTER_SANITIZE_SPECIAL_CHARS);
        $desc = filter_input(INPUT_POST, 'desc_atividade', FILTER_SANITIZE_SPECIAL_CHARS);
        $data = filter_input(INPUT_POST, 'data_atividade', FILTER_SANITIZE_SPECIAL_CHARS);

        $this->agendaModel->addActivity($funcionario, $id, $nome, $desc, $data);
        header("Location: ". URL_BASE . "agenda");
        exit;
        }
        $dados['users'] = $this->adminModel->getTotalUsers();
        $dados['services'] = $this->adminModel->getTotalServices();
        $dados['admin'] = $this->adminModel->getAdminInfo($userId);
        $dados['agendamentos'] = $this->agendaModel->getAgenda($userId);
        $this->carregarViews('dashboard', $dados);
    }

}