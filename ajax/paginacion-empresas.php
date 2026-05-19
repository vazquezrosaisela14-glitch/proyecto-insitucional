<?php
require_once "../Model/crud.php";
require_once "../Model/conexion.php";

class AjaxEmpresas{
    public $partida;

    public function ajaxPaginacionEmpresas(){
        $limite = 7;
        $pagina = (int)$this->partida;
        if($pagina < 1){
            $pagina = 1;
        }
        $offset = ($pagina - 1) * $limite;

        $empresas = Datos::mdlCargarControlEmpresasPaginadas($limite, $offset);

        if(count($empresas) > 0){
            foreach($empresas as $empresa){
                echo '
                <tr>
                    <td class="align-middle">
                        <strong class="text-uppercase" style="color: #001B3D;">
                            '.$empresa["nombre_empresa"].'
                        </strong>
                    </td>
                    <td class="align-middle text-center">
                        <span class="badge badge-pill bg-primary text-white" style="font-size: 0.95rem; padding: 5px 12px;">
                            <i class="fas fa-file-invoice mr-1"></i>
                            '.$empresa["total_vacantes"].'
                        </span>
                    </td>
                    <td class="align-middle text-center">
                        <span class="badge badge-pill badge-light border" style="font-size: 0.95rem; padding: 5px 12px;">
                            <i class="fas fa-users text-info mr-1"></i>
                            '.$empresa["total_postulados"].'
                        </span>
                    </td>
                    <td class="align-middle text-center">';                  
                        
                        // LÓGICA DE ESTADOS CORREGIDA (1, 2, 0)
                        if($empresa["estado_empresa"] == 1){
                            // ACTIVA - VERDE
                            echo '<span style="display: inline-block; padding: 2px 12px; font-size: 12px; font-weight: 700; border-radius: 2px; text-align: center; min-width: 95px; background-color: #5cb85c; color: white; box-shadow: 0 1px 3px rgba(0,0,0,0.2); text-transform: uppercase;">Activa</span>';
                        } elseif($empresa["estado_empresa"] == 2){
                            // RECHAZADA - ROJO
                            echo '<span style="display: inline-block; padding: 2px 12px; font-size: 12px; font-weight: 700; border-radius: 2px; text-align: center; min-width: 95px; background-color: #d9534f; color: white; box-shadow: 0 1px 3px rgba(0,0,0,0.2); text-transform: uppercase;">Rechazada</span>';
                        } else {
                            // PENDIENTE (0) - GRIS
                            echo '<span style="display: inline-block; padding: 2px 12px; font-size: 12px; font-weight: 700; border-radius: 2px; text-align: center; min-width: 95px; background-color: #999999; color: white; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-transform: uppercase;">Pendiente</span>';
                        }

                    echo '
                    </td>
                    <td class="align-middle text-center">
                        <button class="btn btn-sm btn-outline-dark btnVerDetalles"
                            idEmpresa="'.$empresa['id_empresa'].'"
                            nombreEmpresa="'.$empresa['nombre_empresa'].'"
                            totalVacantes="'.$empresa['total_vacantes'].'"
                            totalPostulados="'.$empresa['total_postulados'].'"
                            data-toggle="modal"
                            data-target="#modalDetallesEmpresa">
                            <i class="fas fa-search-plus"></i> Ver Datos
                        </button>
                    </td>
                </tr>';
            }

            // --- BOTONES DE PAGINACIÓN ---
            $totalEmpresas = Datos::mdlContarEmpresas(); 
            $totalPaginas = ceil($totalEmpresas / $limite);

            if($totalPaginas > 1){
                echo '<tr>
                        <td colspan="5" class="border-0">
                            <nav class="mt-3">
                                <ul class="pagination pagination-sm justify-content-center m-0">';
                for($i = 1; $i <= $totalPaginas; $i++){
                    $active = ($i == $pagina) ? "active" : "";
                    echo '<li class="page-item '.$active.'">
                            <a class="page-link btnPaginaEmpresa" href="javascript:void(0)" partida="'.$i.'">'.$i.'</a>
                          </li>';
                }
                echo '          </ul>
                            </nav>
                        </td>
                      </tr>';
            }
        } else {
            echo '<tr><td colspan="5" class="text-center text-muted">No hay empresas registradas</td></tr>';
        }
    }
}
if(isset($_POST["partida"])){
    $a = new AjaxEmpresas();
    $a->partida = $_POST["partida"];
    $a->ajaxPaginacionEmpresas();
}
?>