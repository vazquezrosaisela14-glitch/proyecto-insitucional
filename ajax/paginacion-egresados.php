<?php

require_once "../Controller/controller.php";
require_once "../Model/crud.php";

class AjaxEgresados{

    public $partida;

    /*=============================================
    PAGINACIÓN EGRESADOS
    =============================================*/
    public function ajaxPaginacionEgresados(){

        $limite = 5;

        $paginaActual = isset($this->partida)
            ? (int)$this->partida
            : 1;

        if($paginaActual < 1){
            $paginaActual = 1;
        }

        $offset = ($paginaActual - 1) * $limite;

        $egresados = Datos::mdlMostrarEgresadosPendientesPaginados(
            $limite,
            $offset
        );

        if(count($egresados) > 0){

            foreach($egresados as $e){

                echo '

                <tr>

                    <td class="align-middle">
                        <strong style="color:#001B3D; font-size:15px;">
                            '.htmlspecialchars($e['nombre']).'
                        </strong>
                    </td>

                    <td class="align-middle text-center">
                        <span class="badge badge-info px-3 py-2">
                            '.htmlspecialchars($e['plantel']).'
                        </span>
                    </td>

                    <td class="align-middle">
                        <span style="
                            display:inline-block;
                            padding:6px 14px;
                            background:#f5f5f5;
                            color:#001B3D;
                            border-radius:20px;
                            font-size:13px;
                            font-weight:600;
                        ">
                            '.htmlspecialchars($e['carrera']).'
                        </span>
                    </td>

                    <td class="align-middle text-center">
                        '.htmlspecialchars($e['generacion']).'
                    </td>

                    <td class="align-middle small">

                        <div class="mb-2">
                            <i class="fas fa-envelope text-primary mr-2"></i>

                            <span class="text-break">
                                '.htmlspecialchars($e['correo']).'
                            </span>
                        </div>

                        <div>
                            <i class="fas fa-phone-alt text-success mr-2"></i>

                            <span>
                                '.htmlspecialchars($e['telefono']).'
                            </span>
                        </div>

                    </td>

                    <td class="align-middle text-center">

                        <form class="formProcesarAlumno">

                            <input type="hidden"
                                   name="id_egresado_admin"
                                   value="'.$e['id_egresado'].'">

                            <div class="d-flex flex-column align-items-center">

                                <button type="button"
                                        class="btn btn-sm btn-success btnAprobarAlumno mb-2">

                                    Aprobar

                                </button>

                                <button type="button"
                                        class="btn btn-sm btn-danger btnRechazarAlumno">

                                    Rechazar

                                </button>

                            </div>

                        </form>

                    </td>

                </tr>';

            }

        } else {

            echo '

            <tr>

                <td colspan="6"
                    class="text-center text-muted py-5">

                    No hay alumnos pendientes

                </td>

            </tr>';

        }

    }

}

/*=============================================
PAGINACIÓN
=============================================*/

if(isset($_POST["partida"])){

    $pag = new AjaxEgresados();
    $pag->partida = $_POST["partida"];
    $pag->ajaxPaginacionEgresados();

}