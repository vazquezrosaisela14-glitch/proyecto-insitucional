<?php
require_once "../Model/conexion.php";
require_once "../Model/datos.php"; // O crud.php, donde tengas tus modelos
require_once "../Controller/controller.php"; 

if(isset($_POST["id_egresado_admin"])){    
    // Instanciamos el controlador
    $procesar = new MvcController(); // Asegúrate de que el nombre de la clase sea el correcto
    
    $id = $_POST["id_egresado_admin"];
    $accion = $_POST["accion"];
    
    // LLAMAMOS AL CONTROLADOR (Él se encarga de encriptar y enviar el mail)
    $respuesta = $procesar->ctrProcesarAlumnoAjax($id, $accion);
    
    echo $respuesta; // Imprimirá "success" si el controlador termina bien
}
