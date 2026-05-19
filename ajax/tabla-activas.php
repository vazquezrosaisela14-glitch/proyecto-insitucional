<?php
require_once "../modelos/datos.modelo.php";

if(isset($_POST["partida"])){

    $registrosPorPagina = 5;
    $inicio = ($_POST["partida"] - 1) * $registrosPorPagina;

    // Estado 1 para vacantes activas
    $vacantes = Datos::mdlMostrarVacantesPorEstadoPaginado(1, $inicio, $registrosPorPagina);

    if(count($vacantes) > 0){
        foreach ($vacantes as $v) {
            echo '<tr>
                    <td class="align-middle">'.$v["nombre_empresa"].'</td>
                    <td class="align-middle">'.$v["puesto"].'</td>
                    <td class="align-middle">'.$v["ubicacion"].'</td>
                    <td class="text-center">
                        <span class="badge bg-success">Activa</span>
                    </td>
                  </tr>';
        }
    } else {
        echo '<tr><td colspan="4" class="text-center">No hay vacantes activas en esta página.</td></tr>';
    }
}