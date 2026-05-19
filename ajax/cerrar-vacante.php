<?php

require_once "../Controller/controller.php";
require_once "../Model/crud.php";

if(isset($_POST["idVacante"])){

    $idVacante = $_POST["idVacante"];

    $respuesta = Datos::mdlCerrarVacante($idVacante);

    if($respuesta == "success"){

        echo "success";

    }else{

        echo "error";
    }
}