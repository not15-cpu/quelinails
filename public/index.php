<?php

// Carregando as configurações iniciais do sistema

if(session_status() === PHP_SESSION_NONE){
    session_start();
}
require_once('../config/config.php');

$routes = new Routes();
$routes->executar();