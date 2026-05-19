<?php
require_once "../Model/models.php";
require_once "../Model/crud.php"; 

if(isset($_POST["idEgresado"])){
    
    $idEgresado = $_POST["idEgresado"];
    $pagina = $_POST["pagina"] ?? 1;
    $registrosPorPagina = 5;
    $inicio = ($pagina - 1) * $registrosPorPagina;

    // LLAMADA AL MODELO: Necesitamos una función que busque por el ID del egresado
    $misPostulaciones = Datos::mdlMostrarPostulacionesPorEgresado($idEgresado, $inicio, $registrosPorPagina);

    if(count($misPostulaciones) > 0){
        foreach($misPostulaciones as $p){
            echo '<tr>
                    <td class="align-middle">'.date("d/m/Y", strtotime($p['fecha'])).'</td>
                    <td class="align-middle"><strong>'.$p['nombre_empresa'].'</strong></td>
                    <td class="align-middle"><span class="badge badge-info" style="background-color: #007bff;">'.$p['puesto'].'</span></td>
                    <td class="align-middle">
                        <i class="fas fa-map-marker-alt text-muted"></i> '.$p['ubicación'].'
                    </td>
                    <td class="align-middle text-center">
                        <a href="'.$p['cv_ruta'].'" target="_blank" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-file-pdf"></i> Mi CV enviado
                        </a>
                    </td>
                  </tr>';
        }
    } else {
        echo '<tr><td colspan="5" class="text-center py-4">Aún no te has postulado a ninguna vacante.</td></tr>';
    }
}