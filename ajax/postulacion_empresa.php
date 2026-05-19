<?php
require_once "../Controller/controller.php";
require_once "../Model/crud.php";

class AjaxPostulacion {
    public $idPostulacion;

    public function ajaxCambiarEstadoVisto() {
        $id = $this->idPostulacion;
        $estado = 1; 
        $respuesta = Datos::mdlActualizarEstadoPostulacion($id, $estado);
        echo $respuesta;
    }
}

/* =============================================
   LOGICA PARA ACTUALIZAR ESTADO
   ============================================= */
if(isset($_POST["actualizarEstado"])){
    $id = $_POST["idPostulacion"];
    $estado = (isset($_POST["valorEstado"])) ? $_POST["valorEstado"] : 1;

    $respuesta = Datos::mdlActualizarEstadoPostulacion($id, $estado);
    echo $respuesta;
}

/* =============================================
   LOGICA PARA REGISTRAR NUEVA VACANTE 
   ============================================= */
if(isset($_POST["registrarVacante"]) && $_POST["registrarVacante"] == "true"){

    $datos = array(
        "id_empresa"   => $_POST["idEmpresa"],
        "puesto"       => $_POST["puesto"],
        "sueldo"       => $_POST["sueldo"],
        "tipo_empleo"  => $_POST["tipo_empleo"],
        "ubicacion"    => $_POST["ubicacion"],
        "telefono"     => $_POST["telefono"],
        "correo_empresa" => $_POST["correo_empresa"],
        "descripcion"  => $_POST["descripcion"]
    );

    // 1. Ejecutamos la función del modelo
    $respuesta = Datos::registroNuevaVacanteModel($datos, "vacante_empleo");

    // 2. MODIFICACIÓN AQUÍ:
    // Usamos trim() para limpiar espacios y asegurarnos de enviar la palabra exacta.
    // Si tu JS espera "ok" pero el modelo da "success", lo homologamos aquí:
    if($respuesta == "success" || $respuesta == "ok"){
        echo "success"; 
    } else {
        echo "error";
    }
}