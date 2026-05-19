<?php
session_start(); 
require_once "../Model/models.php";
require_once "../Model/crud.php";

if(isset($_POST["pagina"])){
    $idEmpresa = $_POST["idEmpresa"];
    $pagina = (int)$_POST["pagina"];
    
    $registrosPorPagina = 5; 
    $inicio = ($pagina - 1) * $registrosPorPagina;

    $vacantesPendientes = Datos::mdlMostrarVacantesPorEmpresaYEstado($idEmpresa, 0);
    $vacantesActivas = Datos::mdlMostrarVacantesPorEmpresaYEstado($idEmpresa, 1);
    $todas = array_merge($vacantesActivas, $vacantesPendientes);
    
    $totalRegistros = count($todas);
    $totalPaginas = ceil($totalRegistros / $registrosPorPagina);
    $paginadas = array_slice($todas, $inicio, $registrosPorPagina);

    // Renderizar filas
    if(count($paginadas) > 0){
        foreach ($paginadas as $v) {
            $clase = ($v["estado"] == 1) ? 'bg-success' : 'bg-info';
            $texto = ($v["estado"] == 1) ? 'Activa' : 'En Revisión';
            $sueldo = "$" . number_format((float)str_replace(['$', ','], '', $v["sueldo"]), 2);
            
            // Obtenemos el total de postulados para esta vacante específica
            $totalPostulados = Datos::mdlContarPostuladosPorVacante($v["id_vacante"]);
            
            echo '<tr>
                    <td class="align-middle"><strong>'.$v["puesto"].'</strong></td>
                    <td class="align-middle">'.date("d/m/Y", strtotime($v["fecha_registro"])).'</td>
                    <td class="align-middle">'.$sueldo.'</td>
                    
                    <!-- NUEVA COLUMNA DE POSTULADOS EN AJAX -->
                    <td class="align-middle text-center">
                        <span class="badge badge-pill badge-light border" style="font-size: 0.95rem; padding: 5px 12px;">
                            <i class="fas fa-users text-muted mr-1"></i> '.$totalPostulados.'
                        </span>
                    </td>

                    <td class="align-middle text-center">
                        <span class="badge '.$clase.' text-white py-2 px-3">'.$texto.'</span>
                    </td>

                    <td class="align-middle text-center">';
                    if($v["estado"] == 1){

                        echo '<button 
                                class="btn btn-sm btn-danger btnCerrarVacante"
                                idVacante="'.$v["id_vacante"].'">

                                <i class="fas fa-lock"></i>
                                Cerrar

                            </button>';

                    }else{

                        echo '<button class="btn btn-sm btn-secondary" disabled>

                                <i class="fas fa-ban"></i>
                                Sin acciones

                            </button>';
                    }

                    echo '</td>
                        </tr>';
                
        }
    } else {
        // Ajustamos el colspan a 5 porque ahora hay 5 columnas
        echo '<tr><td colspan="5" class="text-center py-3">No hay vacantes en esta página.</td></tr>';
    }

    echo "|||"; // Separador para el JS

    // Renderizar botones (Estilo UNIREU)
    if ($totalPaginas > 1) {
        echo '<nav><ul class="pagination justify-content-end mb-0">';
        
        // Botón Anterior
        $disabledAnt = ($pagina <= 1) ? 'disabled' : '';
        echo '<li class="page-item '.$disabledAnt.'">
                <a class="page-link pag-link-vacante" href="#" data-page="'.($pagina-1).'" style="color: #001B3D;">Anterior</a>
              </li>';

        for ($i = 1; $i <= $totalPaginas; $i++) {
            $active = ($pagina == $i) ? 'active' : '';
            $style = ($pagina == $i) ? 'background-color: #B1893F; border-color: #B1893F; color:white;' : 'color: #001B3D;';
            echo '<li class="page-item '.$active.'">
                    <a class="page-link pag-link-vacante" href="#" data-page="'.$i.'" style="'.$style.'">'.$i.'</a>
                  </li>';
        }

        // Botón Siguiente
        $disabledSig = ($pagina >= $totalPaginas) ? 'disabled' : '';
        echo '<li class="page-item '.$disabledSig.'">
                <a class="page-link pag-link-vacante" href="#" data-page="'.($pagina+1).'" style="color: #001B3D;">Siguiente</a>
              </li>';
              
        echo '</ul></nav>';
    }
}