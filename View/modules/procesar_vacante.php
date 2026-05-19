<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

// Importamos lo necesario para que el controlador despierte
require_once __DIR__ . '/../../Model/conexion.php';
require_once __DIR__ . '/../../Model/crud.php';
require_once __DIR__ . '/../../Controller/controller.php';


// Cargamos la librería de correos que ya tienes en tu carpeta de Controller
require_once __DIR__ . '/../../Controller/PHPMailer5/PHPMailerAutoload.php';

// Instanciamos el controlador y llamamos a la función
$procesar = new OficialReu();
$procesar -> ctrValidarVacanteAdmin();