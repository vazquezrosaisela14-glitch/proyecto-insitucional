<?php
require_once "../Controller/controller.php";
require_once "../Model/crud.php";


class AjaxPostulaciones{

    public $idEnviar;
    public $partida; // Nueva variable para la página

    // Función que ya tenías para enviar el correo
    public function ajaxEnviarCV(){
        $id = $this->idEnviar;
        $respuesta = OficialReu::ctrEnviarCVValidado($id);
        echo $respuesta;
    }
    public function ajaxPaginacionAlumnos(){
        $limite = 5;
        // página segura
        $paginaActual = isset($this->partida) 
            ? (int)$this->partida 
            : 1;
        if($paginaActual < 1){
            $paginaActual = 1;
        }
        $offset = ($paginaActual - 1) * $limite;
        $postulaciones = Datos::mdlMostrarPostulacionesPaginadas(
            $limite,
            $offset
        );
        if(count($postulaciones) > 0){
            foreach ($postulaciones as $p) {
                echo '
                    <tr>

                        <!-- FECHA -->
                        <td class="align-middle text-center">
                            <span class="badge badge-light border px-3 py-2">
                                <i class="fas fa-calendar-alt text-primary mr-1"></i>
                                '.date("d/m/Y", strtotime($p['fecha_postulacion'])).'
                            </span>
                        </td>

                        <!-- ALUMNO -->
                        <td class="align-middle">
                            <strong style="color:#001B3D; font-size:15px;">
                                '.htmlspecialchars($p['nombre_alumno']).'
                            </strong>
                        </td>

                        <!-- CARRERA -->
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
                                <i class="fas fa-graduation-cap mr-1"></i>
                                '.htmlspecialchars($p['carrera_alumno']).'
                            </span>
                        </td>

                        <!-- EMPRESA Y PUESTO -->
                        <td class="align-middle">

                            <small class="text-muted d-block mb-1">
                                <i class="fas fa-building mr-1"></i>
                                '.htmlspecialchars($p['nombre_empresa']).'
                            </small>

                            <span style="
                                display:inline-block;
                                padding:6px 14px;
                                background:#f3f4f6;
                                color:#7a5a1d;
                                border-radius:20px;
                                font-size:13px;
                                font-weight:600;
                            ">
                                <i class="fas fa-briefcase mr-1"></i>
                                '.htmlspecialchars($p['puesto']).'
                            </span>

                        </td>

                        <!-- CV -->
                        <td class="align-middle text-center">

                            <a href="'.$p['cv_ruta'].'"
                            target="_blank"
                            class="btn btn-sm btn-outline-danger shadow-sm">

                                <i class="fas fa-file-pdf"></i>
                                Ver CV

                            </a>

                        </td>

                        <!-- CONTACTO -->
                        <td class="align-middle small">

                            <div class="mb-2">
                                <i class="fas fa-envelope text-primary mr-2"></i>

                                <span class="text-break">
                                    '.$p['correo_alumno'].'
                                </span>
                            </div>

                            <div>
                                <i class="fas fa-phone-alt text-success mr-2"></i>

                                <span>
                                    '.$p['telefono_alumno'].'
                                </span>
                            </div>

                        </td>

                    </tr>';
            }
        } else {
            echo '
            <tr>
                <td colspan="6" class="text-center text-muted">
                    No hay registros
                </td>
            </tr>';
        }
    }
}
// Lógica para enviar CV (lo que ya funcionaba)
if(isset($_POST["id_enviar"])){
    $envio = new AjaxPostulaciones();
    $envio -> idEnviar = $_POST["id_enviar"];
    $envio -> ajaxEnviarCV();
}

// Lógica para la paginación (lo nuevo)
if(isset($_POST["partida"])){
    $pag = new AjaxPostulaciones();
    $pag -> partida = $_POST["partida"];
    $pag -> ajaxPaginacionAlumnos();
}