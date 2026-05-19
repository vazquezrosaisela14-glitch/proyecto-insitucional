<?php

require_once "../Model/conexion.php";
require_once "../Model/crud.php";
require_once "../Controller/controller.php";

if(isset($_POST["idAlumno"])){

    $procesar = new OficialReu();

    $id = $_POST["idAlumno"];
    $accion = $_POST["accion"];

    $respuesta = $procesar->ctrProcesarAlumnoAjax($id, $accion);

    echo $respuesta;

}