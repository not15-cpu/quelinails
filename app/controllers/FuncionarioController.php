<?php

class FuncionarioController extends Controller{

    private $funcModel;
    private $clientesModel;
    
    public function __construct()
    {
        $this->funcModel = new Funcionarios();
        $this->clientesModel = new Clientes();
    }
    
    public function index(){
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

        $dados = array();


        $dados['titulo'] = 'Listar Funcionários | Quelinails';
        $dados['clienteInfo'] = $this->clientesModel->getClienteInfo($userId);
        $dados['funcionarios'] = $this->funcModel->getFuncionarios();
        $dados['roles'] = $this->funcModel->getCargos();
        $dados['conteudo'] = 'funcionarios/listar';
        $this->carregarViews('dashboard', $dados);

    }

      function gerarLinkCurso($link)
    {

        $link = mb_strtolower($link, 'UTF-8');
        $caracter = [


            'á' => 'a',
            'à' => 'a',
            'ã' => 'a',
            'â' => 'a',
            'ä' => 'a',
            'é' => 'e',
            'è' => 'e',
            'ê' => 'e',
            'ë' => 'e',
            'í' => 'i',
            'ì' => 'i',
            'î' => 'i',
            'ï' => 'i',
            'ó' => 'o',
            'ò' => 'o',
            'õ' => 'o',
            'ô' => 'o',
            'ö' => 'o',
            'ú' => 'u',
            'ù' => 'u',
            'û' => 'u',
            'ü' => 'u',
            'ç' => 'c',
            ' ' => '-',
            '!' => '',
            '"' => '',
            '#' => '',
            '$' => '',
            '%' => '',
            '&' => '',
            "'" => '',
            '(' => '',
            ')' => '',
            '*' => '',
            '+' => '',
            ',' => '',
            '.' => '',
            '/' => '',
            ':' => '',
            ';' => '',
            '<' => '',
            '=' => '',
            '>' => '',
            '?' => '',
            '@' => '',
            '[' => '',
            ']' => '',
            '^' => '',
            '`' => '',
            '{' => '',
            '|' => '',
            '}' => '',
            '~' => '',
            '\\' => '',
            '–' => '-',
            '—' => '-',
            '“' => '',
            '”' => '',
            '´' => '',
        ];

        $link = strtr($link, $caracter);

        return $link;
    }

public function add(){
    if(!isset($_SESSION['user_id'])){
        header("Location:" . URL_BASE . "auth");
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = filter_input(INPUT_POST, 'nome_funcionario', FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, 'email_funcionario', FILTER_SANITIZE_EMAIL);
        $senha = filter_input(INPUT_POST, 'senha_funcionario', FILTER_SANITIZE_SPECIAL_CHARS);
        $cargo = filter_input(INPUT_POST, 'cargo_funcionario', FILTER_SANITIZE_SPECIAL_CHARS);

        $dadosFuncionario = array(
            'nome_funcionario' => $nome,
            'email_funcionario' => $email,
            'senha_funcionario' => $senha,
            'cargo_funcionario' => $cargo,
            'status_funcionario' => 'Ativo'
        );

        $id_funcionario = $this->funcModel->postNovoFuncionario($dadosFuncionario);

        if ($id_funcionario && isset($_FILES['foto_funcionario']) && $_FILES['foto_funcionario']['error'] === UPLOAD_ERR_OK) {
            $upload = $this->uploadFoto($_FILES['foto_funcionario'], $id_funcionario, $nome);
            if ($upload) {
                $this->funcModel->updateFotoFuncionario($id_funcionario, $upload);
            } else {
                $_SESSION['msg'] = 'Erro ao fazer upload da foto do funcionário.';
                header("Location: " . URL_BASE . "funcionario");
                exit;
            }
        }

        if ($id_funcionario) {
            $_SESSION['msg'] = 'Funcionário adicionado com sucesso!';
        } else {
            $_SESSION['msg'] = 'Ocorreu um erro ao adicionar o funcionário.';
        }

        header("Location: " . URL_BASE . "funcionario");
        exit;
    }
}

public function uploadFoto($file, $id, $nome){
    $baseDir = 'uploads/funcionarios/';
    $dir = $baseDir . $id . '/';

    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    // Função para limpar nome
    $nomeLimpo = $this->gerarLinkCurso($nome); // Você pode trocar por um `slugify()` ou algo semelhante

    $novoNome = $id . '-' . $nomeLimpo . '.' . $ext;
    $destino = $dir . $novoNome;

    if (move_uploaded_file($file['tmp_name'], $destino)) {
        return $id . '/' . $novoNome; // Caminho relativo salvo no banco
    } else {
        return false;
    }
}


   public function editar($id){
    $dados = array();
    if(!isset($_SESSION['user_id'])){
        header("Location:" . URL_BASE . "auth");
        exit;
    }
    $userId = $_SESSION['user_id'];
    
    // Verifica se o método é POST
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL, FILTER_VALIDATE_EMAIL);
        $cargo = filter_input(INPUT_POST, 'cargo_funcionario', FILTER_SANITIZE_SPECIAL_CHARS);
        // Verifica se o usuário enviou um arquivo de foto
        if (isset($_FILES['foto_funcionario']) && $_FILES['foto_funcionario']['error'] !== UPLOAD_ERR_NO_FILE) {
            // Caso tenha enviado, faz a tratativa do upload da foto
            $foto = $this->uploadFoto($_FILES['foto_funcionario'], $id, $_POST['nome_funcionario']);
            if (!$foto) {
                $_SESSION['msg'] = 'Erro ao fazer upload da foto do funcionário';
                header("Location: " . URL_BASE . "funcionario");
                exit;
            }
        } else {
            // Caso não tenha enviado um novo arquivo, mantém a foto antiga
            $foto = $this->funcModel->getFotoFuncionario($id); // Você precisa implementar esse método na sua model
        }

        // Atualiza as informações do funcionário
        $editar = $this->funcModel->editarFuncionario($id, $email, $cargo, $foto);

        // Verifica se a edição foi bem-sucedida
        if ($editar) {
            $_SESSION['msg'] = 'Funcionário editado com sucesso';
            header("Location: " . URL_BASE . "funcionario");
            exit;
        } else {
            $_SESSION['msg'] = 'Ocorreu um erro ao editar o funcionário';
            header("Location: " . URL_BASE . "funcionario");
            exit;
        }
    }

    // Dados para carregar a página de edição
    $dados['titulo'] = 'Editar Funcionário | Quelinails';
    $dados['conteudo'] = 'funcionarios/editar';
    $dados['funcionario'] = $this->funcModel->getFuncInfo($id);
    $dados['clienteInfo'] = $this->clientesModel->getClienteInfo($userId);
    $dados['roles'] = $this->funcModel->getCargos();
    
    // Carregar as views
    $this->carregarViews('dashboard', $dados);
}

    public function desativar($id){
        $desativar = $this->funcModel->desativarFuncionario($id);
        if($desativar){
            $_SESSION['msg'] = 'Funcionário desativado com sucesso';
            header("Location: " . URL_BASE . "funcionario");
            exit;
        }else{
            $_SESSION['msg'] = 'Ocorreu um erro ao desativar o funcionário';
            header("Location: ". URL_BASE. "funcionario");
            exit;
        }
    }
    public function ativar($id){
        $desativar = $this->funcModel->ativarFuncionario($id);
        if($desativar){
            $_SESSION['msg'] = 'Funcionário ativado com sucesso';
            header("Location: " . URL_BASE . "funcionario");
            exit;
        }else{
            $_SESSION['msg'] = 'Ocorreu um erro ao ativar o funcionário';
            header("Location: ". URL_BASE. "funcionario");
            exit;
        }
    }
    public function demitir($id){
        $desativar = $this->funcModel->demitirFuncionario($id);
        if($desativar){
            $_SESSION['msg'] = 'Funcionário demitido com sucesso';
            header("Location: " . URL_BASE . "funcionario");
            exit;
        }else{
            $_SESSION['msg'] = 'Ocorreu um erro ao demitir o funcionário';
            header("Location: ". URL_BASE. "funcionario");
            exit;
        }
    }

    public function painelFunc(){
        $dados = array();

        

        $this->carregarViews('funcionarios/painel', $dados);
    }
}