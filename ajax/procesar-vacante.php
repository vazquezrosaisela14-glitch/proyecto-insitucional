<?php
require_once "../Model/conexion.php";
require_once "../Model/crud.php"; 
require_once "../Controller/controller.php"; 

if(isset($_POST["id_vacante_admin"])){    
    $procesar = new OficialReu();
    $id = $_POST["id_vacante_admin"];
    $accion = $_POST["accion"];
    // Llamamos a la nueva función limpia
    $respuesta = $procesar->ctrProcesarVacanteAjax($id, $accion);
    echo $respuesta; // Esto imprimirá solo la palabra "success"
}