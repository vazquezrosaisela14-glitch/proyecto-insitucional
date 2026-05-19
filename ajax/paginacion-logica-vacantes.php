<?php
require_once "../Model/conexion.php";
require_once "../Model/crud.php";

$vacantesPorPagina = 5;

$paginaActual = isset($_POST['partida']) 
    ? (int)$_POST['partida'] 
    : 1;

if($paginaActual < 1){
    $paginaActual = 1;
}

$offsetVacantes = ($paginaActual - 1) * $vacantesPorPagina;

$vacantes = Datos::mdlMostrarVacantesPendientesPaginadas(
    $vacantesPorPagina,
    $offsetVacantes
);

if(is_array($vacantes) && count($vacantes) > 0){

    foreach($vacantes as $v){
        // REAGREGADO: El <tr> que abre la fila
        echo '<tr>
        <td class="align-middle"><strong>'.htmlspecialchars($v['nombre_empresa']).'</strong></td>
        <td class="align-middle text-center">';

            if (!empty($v['rfc'])){
                echo '
                <a href="'.$v['rfc'].'"
                target="_blank"
                class="btn btn-outline-danger btn-sm"
                title="Ver RFC">
                    <i class="fas fa-file-pdf"></i>
                </a>';
            } else {
                echo '<span class="text-muted small">Sin RFC</span>';
            }

        echo '
        </td>

            <td class="align-middle">
                <span style="display:inline-block; padding:6px 14px; background:#f3f4f6; color:#7a5a1d; border-radius:20px; font-size:13px; font-weight:600;">
                    <i class="fas fa-briefcase mr-1"></i>
                    '.htmlspecialchars($v['puesto']).'
                </span>
            </td>

            <td class="align-middle">
                <span style="display:inline-block; padding:6px 14px; background:#f5f5f5; color:#001B3D; border-radius:20px; font-size:13px; font-weight:600;">
                    <i class="fas fa-map-marker-alt mr-1 text-danger"></i>
                    '.htmlspecialchars($v['ubicacion']).'
                </span>
            </td>

            <td class="align-middle text-center">
                <button type="button"
                        class="btn btn-link btn-sm font-weight-bold"
                        style="color: #001B3D; text-decoration: none;"
                        data-toggle="modal"
                        data-target="#modalDescripcion"
                        data-puesto="'.htmlspecialchars($v['puesto']).'"
                        data-desc="'.htmlspecialchars($v['descripcion']).'">
                    <i class="fas fa-eye"></i>
                    Ver detalles
                </button>
            </td>

            <td class="align-middle text-center">
                <span class="badge badge-light border px-3 py-2" style="font-size:14px; color:#198754;">
                    <i class="fas fa-dollar-sign mr-1"></i>
                    '.number_format($v['sueldo'], 2).'
                </span>
            </td>

            <td class="align-middle small">
                <div class="d-flex align-items-center mb-1">
                    <i class="fas fa-phone-alt text-muted mr-2" style="width: 15px;"></i>
                    <span>'.$v['telefono'].'</span>
                </div>
                <div class="d-flex align-items-center">
                    <i class="fas fa-envelope text-muted mr-2" style="width: 15px;"></i>
                    <span class="text-break">'.$v['correo_empresa'].'</span>
                </div>
            </td>

            <td class="align-middle text-center">
                <span class="badge badge-light border px-3 py-2">
                    <i class="fas fa-calendar-alt text-primary mr-1"></i>
                    '.date("d/m/Y", strtotime($v['fecha_registro'])).'
                </span>
            </td>

            <td class="align-middle text-center">
                <form method="POST" class="d-inline">
                    <input type="hidden" name="id_vacante_admin" value="'.$v['id_vacante'].'">
                    <button type="button" class="btn btn-success btn-sm shadow-sm btn-block mb-1 btnAprobar">
                        <i class="fas fa-check"></i> Aprobar
                    </button>
                </form>

                <form method="POST" class="d-inline">
                    <input type="hidden" name="id_vacante_admin" value="'.$v['id_vacante'].'">
                    <button type="button" class="btn btn-danger btn-sm shadow-sm btn-block btnRechazar">
                        <i class="fas fa-times"></i> Rechazar
                    </button>
                </form>
            </td>
        </tr>'; // REAGREGADO: El </tr> que cierra la fila
    }

}else{
    echo '<tr><td colspan="9" class="text-center text-muted py-4"><i class="fas fa-info-circle mr-2"></i>No hay más vacantes pendientes</td></tr>';
}
?>