<?php


class DashboardController extends Controller{
    private $clientesModel;
    private $agendamentosModel;
    private $servicosModel;
    private $funcModel;
    
    public function __construct(){
        $this->clientesModel = new Clientes();
        $this->agendamentosModel = new Agendamentos();
        $this->servicosModel = new Services();
        $this->funcModel = new Funcionarios();
    }

    public function index(){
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

        
        $dados['titulo'] = 'Dashboard - Quelinails';
        $dados['agendamento'] = $this->agendamentosModel->getUserAgendamentos($userId);
        $dados['servico'] = $this->servicosModel->getServices();
        $dados['clienteInfo'] = $this->clientesModel->getClienteInfo($userId);
        $dados['funcionario'] = $this->funcModel->getFuncInfo($funcId);
        $dados['conteudo'] = 'dashboard/index';
        $this->carregarViews('dashboard', $dados);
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
    function gerarLinkServico($link)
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