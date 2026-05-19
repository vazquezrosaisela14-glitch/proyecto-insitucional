<?php
require_once "../Controller/controller.php";
require_once "../Model/crud.php";

class AjaxEmpresas {
    public $idEmpresa;

    public function ajaxVerDetalleEmpresa() {
        $item = "id_empresa";
        $valor = $this->idEmpresa;

        // Aquí debes tener un método en tu modelo que traiga TODA la info de una sola empresa
        $respuesta = Datos::mdlMostrarEmpresasIndividual($item, $valor);

        echo json_encode($respuesta);
    }
}
if(isset($_POST["idEmpresa"])) {
    $ver = new AjaxEmpresas();
    $ver -> idEmpresa = $_POST["idEmpresa"];
    $ver -> ajaxVerDetalleEmpresa();
}