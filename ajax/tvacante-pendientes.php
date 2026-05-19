<?php
require_once "../modelos/datos.modelo.php"; // Ajusta la ruta a tu modelo

if(isset($_POST["partida"])){

    $registrosPorPagina = 5;
    $inicio = ($_POST["partida"] - 1) * $registrosPorPagina;

    // Supongamos que tu método recibe el estado (0 para pendientes)
    // y los parámetros de limit para la paginación
    $vacantes = Datos::mdlMostrarVacantesPorEstadoPaginado(0, $inicio, $registrosPorPagina);

    if(count($vacantes) > 0){
        foreach ($vacantes as $v) {
            echo '<tr>
                    <td class="align-middle">'.$v["nombre_empresa"].'</td>
                    <td class="align-middle">'.$v["puesto"].'</td>
                    <td class="align-middle">'.date("d/m/Y", strtotime($v["fecha_registro"])).'</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-success btnAprobar" idVacante="'.$v["id"].'"><i class="fas fa-check"></i></button>
                        <button class="btn btn-sm btn-danger btnRechazar" idVacante="'.$v["id"].'"><i class="fas fa-times"></i></button>
                    </td>
                  </tr>';
        }
    } else {
        echo '<tr><td colspan="4" class="text-center">No hay más vacantes pendientes.</td></tr>';
    }
}