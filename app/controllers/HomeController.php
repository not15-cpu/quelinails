<?php



class HomeController extends Controller
{

    public function index()
    {
        $dados = array();
        $dados['titulo'] = 'Quelinails - Home';
        $this->carregarViews('home', $dados);
    }
    public function about()
    {
        $dados = array();
        $dados['titulo'] = 'Quelinails - Sobre Nós';
        $this->carregarViews('about', $dados);
    }
}