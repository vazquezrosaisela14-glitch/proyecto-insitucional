<?php
require_once "../Model/models.php";
require_once "../Model/crud.php"; 

if(isset($_POST["pagina"])){
    
    $idEmpresa = $_POST["idEmpresa"];
    $pagina = (int)$_POST["pagina"];
    $idVacante = (isset($_POST["idVacante"]) && $_POST["idVacante"] != "") ? $_POST["idVacante"] : "";
    $busqueda = (isset($_POST["busqueda"])) ? $_POST["busqueda"] : "";
    $registrosPorPagina = 5;
    $inicio = ($pagina - 1) * $registrosPorPagina;
    // 1. OBTENER LOS DATOS FILTRADOS
    $postulaciones = Datos::mdlMostrarPostulacionesPorEmpresaFiltrado($idEmpresa, $idVacante, $inicio, $registrosPorPagina, $busqueda);
    // --- PARTE 1: LA TABLA ---
    if(count($postulaciones) > 0){
        foreach($postulaciones as $p){
            $estado = $p['estado'];
            echo '<tr>
                    <td class="align-middle">'.date("d/m/Y", strtotime($p['fecha'] ?? "now")).'</td>
                    <td class="align-middle"><strong>'.($p['nombre'] ?? 'Sin nombre').'</strong></td>
                    <td class="align-middle"><span class="badge badge-info">'.$p['puesto'].'</span></td>
                    <td class="align-middle text-center">
                        <a href="'.$p['cv_ruta'].'" target="_blank" class="btn btn-sm btn-danger shadow-sm btnVerCV" idPostulacion="'.$p['id_postulacion'].'">
                            <i class="fas fa-file-pdf"></i> Ver CV
                        </a>
                    </td>
                    <td class="align-middle">
                        <div class="mb-1 small"><i class="fas fa-envelope text-muted"></i> '.($p['correo'] ?? 'Sin correo').'</div>
                        <div class="small"><i class="fas fa-phone text-muted"></i> '.($p['telefono'] ?? 'Sin teléfono').'</div>
                    </td>
                    <td class="align-middle text-center">
                        <select class="form-control form-control-sm selectEstado" idPostulacion="'.$p['id_postulacion'].'" style="width: 140px; font-size: 0.85rem; border-color: #B1893F; font-weight: bold;">
                            <option value="0" '.($estado == 0 ? "selected" : "").'>Pendiente</option>
                            <option value="1" '.($estado == 1 ? "selected" : "").'>Visto</option>
                            <option value="2" '.($estado == 2 ? "selected" : "").'>Entrevista</option>
                            <option value="3" '.($estado == 3 ? "selected" : "").'>Seleccionado</option>
                            <option value="4" '.($estado == 4 ? "selected" : "").'>Descartado</option>
                        </select>
                    </td>
                </tr>';
        }
    } else {
        echo '<tr><td colspan="6" class="text-center py-4">No se encontraron candidatos.</td></tr>';
    }

    // --- SEPARADOR CRUCIAL ---
    echo "|||";

    // --- PARTE 2: LA PAGINACIÓN (Aquí se genera el color café) ---
    // Calculamos el total (puedes ajustar esta consulta para que sea exacta)
    $totalRegistrosArray = Datos::mdlMostrarPostulacionesPorEmpresaFiltrado($idEmpresa, $idVacante, 0, 1000, $busqueda);
    $totalRegistros = count($totalRegistrosArray);
    $totalPaginas = ceil($totalRegistros / $registrosPorPagina);

    if ($totalPaginas > 1) {
        echo '<nav><ul class="pagination justify-content-end">';        
        // Anterior
        $disabledAnt = ($pagina <= 1) ? 'disabled' : '';
        echo '<li class="page-item '.$disabledAnt.'"><a class="page-link" href="index.php?action=dashboard_empresa&p='.($pagina - 1).'" style="color: #001B3D;">Anterior</a></li>';
        for ($i = 1; $i <= $totalPaginas; $i++) {
            $active = ($pagina == $i) ? 'active' : '';
            $style = ($pagina == $i) ? 'background-color: #B1893F; border-color: #B1893F; color:white;' : 'color: #001B3D;';
            echo '<li class="page-item '.$active.'"><a class="page-link" href="index.php?action=dashboard_empresa&p='.$i.'" style="'.$style.'">'.$i.'</a></li>';
        }
        // Siguiente
        $disabledSig = ($pagina >= $totalPaginas) ? 'disabled' : '';
        echo '<li class="page-item '.$disabledSig.'"><a class="page-link" href="index.php?action=dashboard_empresa&p='.($pagina + 1).'" style="color: #001B3D;">Siguiente</a></li>';
        
        echo '</ul></nav>';
    }
}