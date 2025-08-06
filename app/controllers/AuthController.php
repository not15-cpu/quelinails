<?php


class AuthController extends Controller{
    private $authModel;

    public function __construct()
    {
        $this->authModel = new Clientes();
    }

    public function index(){
        $this->carregarViews('login');   
    }

   public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            session_start();

            $email = filter_input(INPUT_POST,'email',FILTER_VALIDATE_EMAIL) ?? '';
            $senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_SPECIAL_CHARS) ?? '';
    
         $user = $this->authModel->login($email, $senha);
$funcionario = $this->authModel->loginFuncionario($email, $senha);

// Se for funcionário, redireciona para dashboard
if ($funcionario) {
    $_SESSION['funcionario_id'] = $funcionario['id_funcionario'];
    $_SESSION['funcionario_name'] = $funcionario['nome_funcionario'];
    $_SESSION['funcionario_email'] = $funcionario['email_funcionario'];
    header("Location: " . URL_BASE . "dashboard");
    exit;
}

// Se for usuário comum
if ($user) {
    $_SESSION['user_id'] = $user['id_clientes'];
    $_SESSION['user_name'] = $user['nome_clientes'];
    $_SESSION['user_email'] = $user['email_clientes'];

    // Verifica papel do usuário
    if ($user['role'] == 'Funcionario' || $user['role'] == 'Admin') {
        header("Location: " . URL_BASE . "dashboard");
        exit;
    } else {
        header("Location: " . URL_BASE . "dashboard");
        exit;
    }
}

// Se não for usuário nem funcionário
echo "E-mail ou senha inválidos!";

    }
    }
    public function cadastrar(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? null;
            $senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_SPECIAL_CHARS) ?? null;
            $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_NUMBER_INT) ?? null;

            $cadastrado = $this->authModel->cadastro($nome, $email, $senha, $telefone);
        
        }else{
            echo "Metódo Inválido";
        }if($cadastrado){
            header("Location: /quelinails/public/auth");
        }
    }
    public function logout(){
        session_unset();
        session_destroy();
        header("Location: " . URL_BASE . "auth");
        exit;
        
    }
}