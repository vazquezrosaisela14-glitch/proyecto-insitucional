<?php
// Asegúrate de que estas rutas sean las correctas según tu estructura de carpetas
require_once "../Controller/controller.php";
require_once "../Model/crud.php";

class AjaxPostulaciones {

    public $idVacante;
    public $idEgresado;

    public function ajaxRegistrarPostulacion() {
        
        $datos = array(
            "idVacante" => $this->idVacante,
            "idEgresado" => $this->idEgresado
        );

        /* OJO AQUÍ: En el código que me pasaste antes, la función 
           ctrRegistroPostulacion estaba dentro de la clase 'Datos'. 
           Si es así, cámbialo a Datos::ctrRegistroPostulacion
        */
        
        $respuesta = OficialReu::ctrNuevaPostulacionAjax($datos);

        echo json_encode($respuesta);
    }
}

// Verificamos que vengan los datos por POST
if (isset($_POST["idVacante"]) && isset($_POST["idEgresado"])) {

    $postulacion = new AjaxPostulaciones();
    $postulacion->idVacante = $_POST["idVacante"];
    $postulacion->idEgresado = $_POST["idEgresado"];
    $postulacion->ajaxRegistrarPostulacion();

}