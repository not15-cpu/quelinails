<?php


class AgendamentosController extends Controller
{

    private $agendarModel;
    private $clientesModel;
    private $adminModel;
    private $funcModel;

    public function __construct()
    {
        $this->agendarModel = new Agendamentos();
        $this->clientesModel = new Clientes();
        $this->adminModel = new Admin();
        $this->funcModel = new Funcionarios();
    }

    public function index()
    {
        $dados = array();

        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }

       $funcId = $_SESSION['funcionario_id'] ?? null;
        $userId = $_SESSION['user_id'] ?? null;
        if(!isset($userId) && !isset($funcId)){
            header('Location: ' . URL_BASE . "auth");
            exit;
        }

        
        
        $dados['titulo'] = 'Agendamentos - Quelinails';
        $dados['admin'] = $this->adminModel->getAdminInfo($userId);
        $dados['agendamento'] = $this->agendarModel->getAllUserAgendamentos($userId);
        if(isset($userId)){
        }else{
        }
        $dados['funcionario'] = $this->funcModel->getFuncInfo($funcId);
        $dados['clienteInfo'] = $this->clientesModel->getClienteInfo($userId);
        $dados['conteudo'] = 'agendamentos/index';
        $this->carregarViews('dashboard', $dados);
    }

    public function editar($id)
    {

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $dia = filter_input(INPUT_POST, 'data', FILTER_SANITIZE_NUMBER_INT);
            $hora = filter_input(INPUT_POST, 'hora', FILTER_SANITIZE_NUMBER_INT);

            $editar = $this->agendarModel->editarAgendamento($id, $dia, $hora);

            if ($editar) {
                $_SESSION['msg'] = "Agendamento editado com sucesso!";
                header('Location: ' . URL_BASE . 'agendamentos');
                exit;
            }
        }

        $agendamento = $this->agendarModel->getAgendamentoInfo($id);

        $dados = array();
        if(isset($_SESSION['user_id'])){
            $userId = $_SESSION['user_id'];
        }else{
            header("Location:" . URL_BASE . "auth");
            exit;
        }
        $dados['titulo'] = 'Editar Agendamento - Quelinails';
        $dados['agendamento'] = $agendamento;
        $dados['clienteInfo'] = $this->clientesModel->getClienteInfo($userId);
        $this->carregarViews('editar', $dados);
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
}
