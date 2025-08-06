<?php


class ServicesController extends Controller
{
    private $servicesModel;
    private $agendarModel;
    private $adminModel;
    private $clientesModel;
    private $funcModel;

    public function __construct()
    {
        $this->adminModel = new Admin();
        $this->servicesModel = new Services();
        $this->agendarModel = new Agendamentos();
        $this->clientesModel = new Clientes();
        $this->funcModel = new Funcionarios();
    }

    public function index()
    {
        $dados = array();

        $funcId = $_SESSION['funcionario_id'] ?? null;
        $userId = $_SESSION['user_id'] ?? null;
        if(!isset($userId) && !isset($funcId)){
            header('Location: ' . URL_BASE . "auth");
            exit;
        }

        $dados['titulo'] = 'Quelinails - Serviços';
        $dados['clienteInfo'] = $this->clientesModel->getClienteInfo($userId);
        $dados['funcionario'] = $this->funcModel->getFuncInfo($funcId); 
        $dados['servico'] = $this->servicesModel->getServices();

        $this->carregarViews('services', $dados);
    }

    public function agendar($link)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $servico = $this->servicesModel->getAllServices();
        foreach($servico as $servicos){
            if ($this->gerarLinkServico($servicos['nome_servico']) == $link) {
                
                
                $userId = $_SESSION['user_id'];
                $id_servico = $servicos['id_servico'];
                $agendamento = $this->agendarModel->postNovoAgendamento($userId, $id_servico);
                
                if ($agendamento) {
                    $_SESSION['msg'] = "Agendamento realizado com sucesso!";
                    header('Location: ' . URL_BASE . "dashboard");
                    exit;
                }
            }
        }
    }

    public function listar()
    {
        $dados = array();
        if(!isset($_SESSION['user_id'])){
            header("Location:" . URL_BASE . "auth");
            exit;
        }
        $userId = $_SESSION['user_id'];
        $user= $this->clientesModel->getClienteInfo($userId);

        if($user['role'] !== 'Admin'){
            header("Location: " .URL_BASE. "dashboard");
            exit;
        }

        $dados['admin'] = $this->adminModel->getAdminInfo($userId);
        $dados['titulo'] = 'Listar Serviços | Quelinails';
        $dados['conteudo'] = 'servicos/listar';
        $dados['clienteInfo'] = $this->clientesModel->getClienteInfo($userId);
        $dados['users'] = $this->adminModel->getTotalUsers();
        $dados['services'] = $this->adminModel->getTotalServices();
        $dados['servicos'] = $this->servicesModel->getAllServices();
        $this->carregarViews('dashboard', $dados);
    }

   public function editar($id)
{
    $dados = array();

    // Obtém informações atuais do serviço
    $servicos = $this->servicesModel->getServiceInfo($id);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Dados do formulário
        $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
        $desc = filter_input(INPUT_POST, 'desc', FILTER_SANITIZE_SPECIAL_CHARS);
        $preco = filter_input(INPUT_POST, 'preco', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $duracao = filter_input(INPUT_POST, 'duracao', FILTER_SANITIZE_NUMBER_INT);
        $obs = filter_input(INPUT_POST, 'obs', FILTER_SANITIZE_SPECIAL_CHARS);

        // Verificações para manter valores antigos se não modificados
        $nome = ($nome !== null && $nome !== $servicos['nome_servico']) ? $nome : $servicos['nome_servico'];
        $desc = ($desc !== null && $desc !== $servicos['desc_servico']) ? $desc : $servicos['desc_servico'];
        $preco = ($preco !== null && $preco != $servicos['preco_servico']) ? $preco : $servicos['preco_servico'];
        $duracao = ($duracao !== null && $duracao != $servicos['duracao_servico']) ? $duracao : $servicos['duracao_servico'];
        $obs = ($obs !== null && $obs !== $servicos['obs_servico']) ? $obs : $servicos['obs_servico'];

        // Foto (verifica se foi enviado novo arquivo)
        $foto = $servicos['foto_servico']; // Padrão: mantém antiga

        if (isset($_FILES['foto_servico']) && $_FILES['foto_servico']['error'] === UPLOAD_ERR_OK) {
            $upload = $this->uploadFoto($_FILES['foto_servico'], $id, $nome);
            if ($upload) {
                $foto = $upload;
                // Atualiza somente a imagem, se necessário
                $this->servicesModel->updateFotoServico($id, $foto);
            } else {
                $_SESSION['msg'] = 'Erro ao fazer upload da foto do serviço.';
                header("Location: " . URL_BASE . "services/listar");
                exit;
            }
        }

        // Verifica se houve alteração
        if (
            $nome === $servicos['nome_servico'] &&
            $desc === $servicos['desc_servico'] &&
            $preco == $servicos['preco_servico'] &&
            $duracao == $servicos['duracao_servico'] &&
            $obs === $servicos['obs_servico'] &&
            $foto === $servicos['foto_servico']
        ) {
            $_SESSION['msg'] = "Nenhuma alteração foi feita.";
        } else {
            // Atualiza serviço
            $atualizar = $this->servicesModel->editarServico($id, $nome, $desc, $preco, $duracao, $obs, $foto);

            if ($atualizar) {
                $_SESSION['msg'] = "Serviço editado com sucesso!";
                header('Location: ' . URL_BASE . 'services/listar');
                exit;
            } else {
                $_SESSION['msg'] = "Erro ao editar serviço.";
            }
        }
    }
    if(!isset($_SESSION['user_id'])){
        header("Location:" . URL_BASE . "auth");
        exit;
    }
    $userId = $_SESSION['user_id'];

    // View
    $dados['users'] = $this->adminModel->getTotalUsers();
    $dados['services'] = $this->adminModel->getTotalServices();
    $dados['servico'] = $this->servicesModel->getServiceInfo($id);
    $dados['clienteInfo'] = $this->clientesModel->getClienteInfo($userId);
    $dados['titulo'] = 'Editar Serviço | Quelinails';

    $this->carregarViews('servicos/editar', $dados);
}


    public function uploadFoto($file, $id, $nome){
    $baseDir = 'uploads/servicos/';
    $dir = $baseDir . $id . '/';

    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    // Função para limpar nome
    $nomeLimpo = $this->gerarLinkServico($nome); // Você pode trocar por um `slugify()` ou algo semelhante

    $novoNome = $id . '-' . $nomeLimpo . '.' . $ext;
    $destino = $dir . $novoNome;

    if (move_uploaded_file($file['tmp_name'], $destino)) {
        return $id . '/' . $novoNome; // Caminho relativo salvo no banco
    } else {
        return false;
    }
}

    public function buscar()
    {
        $dados = [];
        $userId = $_SESSION['user_id'];
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nome = filter_input(INPUT_POST, 'search_input', FILTER_SANITIZE_SPECIAL_CHARS);

            // Busca no model com base no termo digitado
            $buscar = $this->servicesModel->buscarServico($nome);

            if ($buscar) {
                $dados['servico'] = $buscar;
                $dados['placeholder'] = $nome;
                $dados['titulo'] = 'Pesquisa de Serviços | Quelinails';
                $this->carregarViews('busca', $dados);
            } else {
                // Nenhum resultado, pode enviar uma flag para a view
                $dados['servico'] = [];
                $dados['titulo'] = 'Nenhum resultado encontrado para: ' . $nome;
                $this->carregarViews('busca', $dados);
            }
        } else {
            // Redireciona se não for POST
            header("Location: " . URL_BASE . "services");
            exit;
        }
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

    public function desativar($id){
        if($this->servicesModel->desativar($id)){
            $_SESSION['msg'] = "Serviço desativado com sucesso!";
        } else {
            $_SESSION['msg'] = "Erro ao desativar serviço.";
        }
        header('Location: ' . URL_BASE . 'services/listar');
        exit;
    }

    public function ativar($id){
        if($this->servicesModel->ativar($id)){
            $_SESSION['msg'] = "Serviço ativado com sucesso!";
        } else {
            $_SESSION['msg'] = "Erro ao ativar serviço.";
        }
        header('Location: ' . URL_BASE . 'services/listar');
        exit;
    }
}
