<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
//session_start(); // <--- Ponlo aquí, al principio de todo.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "Controller/controller.php";
require_once "Model/models.php";
require_once "Model/crud.php";
require_once "Model/crudSTC.php";

/*=============================================
LÓGICA DE RECUPERACIÓN (USANDO LA CLASE CORRECTA)
=============================================*/
if(isset($_GET["action"]) && $_GET["action"] == "recuperar_password"){
    
    // Como la función está dentro de OficialReu, usamos esa misma instancia
    $recuperar = new OficialReu(); 
    $recuperar -> ctrRecuperarPassword();
}

$mvc = new OficialReu();
$mvc->plantilla();