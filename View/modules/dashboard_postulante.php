<?php
// 1. Verificación de sesión
if(!isset($_SESSION["validarSesion"])){
    echo '<script>window.location="index.php";</script>';
    exit();
}

$idEgresado = $_SESSION["id_egresado"] ?? $_SESSION["id"] ?? null; 
$nombreUsuario = $_SESSION["nombre"] ?? "Usuario";

// --- LÓGICA DE PAGINACIÓN ---
$postulacionesPorPagina = 5; // Tú elige cuántas ver
$paginaActual = isset($_GET["pagina"]) ? (int)$_GET["pagina"] : 1;
if($paginaActual < 1) $paginaActual = 1;
$inicio = ($paginaActual - 1) * $postulacionesPorPagina;

// Obtener el total para calcular cuántas páginas habrá
$resTotal = ($idEgresado) ? Datos::mdlContarMisPostulaciones($idEgresado) : ["total" => 0];
$totalPostulaciones = $resTotal["total"] ?? 0;
$totalPaginas = ceil($totalPostulaciones / $postulacionesPorPagina);
// Obtener conteos específicos para las tarjetas
$totalEntrevistas = ($idEgresado) ? Datos::mdlContarPostulacionesPorEstado($idEgresado, 2) : 0;
$totalVistos = ($idEgresado) ? Datos::mdlContarPostulacionesPorEstado($idEgresado, 1) : 0;
?>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-12">
            <h4 style="color: #001B3D;">
                ¡Bienvenido, <span style="color: #00BCA1; font-weight: bold;"><?php echo $nombreUsuario; ?></span>!
            </h4>
        </div>
    </div>

   
    
    <div class="row">
        <div class="col-12">
            <style>
                #tabDashboard .nav-link {
                    border-radius: 10px 10px 0 0; 
                    font-weight: bold; 
                    color: #555555; /* Color gris para pestañas inactivas */
                    padding: 10px 20px;
                    transition: all 0.3s ease;
                }
                #tabDashboard .nav-link.active {
                    background-color: #001B3D !important; /* Fondo azul marino al seleccionar */
                    color: #FFFFFF !important; /* Texto blanco para que resalte perfectamente */
                    border-color: #001B3D !important;
                }
                #tabDashboard .nav-link:hover:not(.active) {
                    background-color: #f0f4f8;
                    color: #001B3D;
                }
            </style>

            <ul class="nav nav-tabs border-bottom mb-4" id="tabDashboard" role="tablist" style="gap: 5px;">
                <li class="nav-item">
                    <a class="nav-link active shadow-sm" id="aplicaciones-tab" data-toggle="tab" href="#aplicaciones" role="tab" aria-controls="aplicaciones" aria-selected="true">
                        <i class="fas fa-history mr-1"></i> Mis Aplicaciones
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link shadow-sm" id="vacantes-tab" data-toggle="tab" href="#vacantes" role="tab" aria-controls="vacantes" aria-selected="false">
                        <i class="fas fa-briefcase mr-1"></i> Vacantes Disponibles
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="tab-content" id="tabDashboardContent">
        
        <div class="tab-pane fade show active" id="aplicaciones" role="tabpanel" aria-labelledby="aplicaciones-tab">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
                <h4 style="color: #B1893F; font-weight: bold;" class="m-0"><i class="fas fa-list-ul"></i> Historial de aplicaciones</h4>
                
                <div class="d-flex mt-2 mt-md-0" style="gap: 10px;">
                    <div class="input-group" style="max-width: 250px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-right-0 text-muted" style="border-radius: 8px 0 0 8px;">
                                <i class="fas fa-search"></i>
                            </span>
                        </div>
                        <input type="text" id="buscarAplicacion" class="form-control border-left-0" placeholder="Buscar empresa o puesto..." style="border-radius: 0 8px 8px 0; box-shadow: none;">
                    </div>

                    <select id="filtrarEstado" class="form-control" style="max-width: 180px; border-radius: 8px; box-shadow: none;">
                        <option value="">Todos los estados</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="visto">Visto</option>
                        <option value="entrevista">Entrevista</option>
                        <option value="seleccionado">Seleccionado</option>
                        <option value="descartado">Descartado</option>
                    </select>
                </div>
            </div>
            
            <div class="table-responsive shadow-sm mb-5 rounded">
                <table class="table table-hover bg-white mb-0">
                    <thead style="background-color: #04003d; color: white;">
                        <tr>
                            <th>Fecha</th>
                            <th>Empresa</th>
                            <th>Puesto</th>
                            <th class="text-center">Mi CV</th>
                            <th class="text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if($idEgresado){
                            $postulaciones = Datos::mdlMostrarPostulacionesPorEgresado($idEgresado, $inicio, $postulacionesPorPagina);

                            if(count($postulaciones) > 0){
                                foreach($postulaciones as $p){
                                    $estadoVal = $p["estado"];
                                    $estadosConfig = [
                                        0 => ["texto" => "Pendiente", "color" => "#6c757d"],
                                        1 => ["texto" => "Visto", "color" => "#17a2b8"],
                                        2 => ["texto" => "Entrevista", "color" => "#ffc107", "textCol" => "black"],
                                        3 => ["texto" => "Seleccionado", "color" => "#28a745"],
                                        4 => ["texto" => "Descartado", "color" => "#dc3545"]
                                    ];

                                    $config = $estadosConfig[$estadoVal] ?? $estadosConfig[0];
                                    $textColor = $config["textCol"] ?? "white";

                                    echo '<tr class="fila-aplicacion" 
                                        data-info="'.strtolower(htmlspecialchars($p["nombre_empresa"] ?? "Empresa Local")).' '.strtolower(htmlspecialchars($p["puesto"])).'" 
                                        data-estado="'.strtolower($config["texto"]).'">
                                        <td class="align-middle">'.date("d/m/Y", strtotime($p["fecha"])).'</td>
                                        <td class="align-middle"><strong>'.($p["nombre_empresa"] ?? "Empresa Local").'</strong></td>
                                        <td class="align-middle"><span class="badge badge-info">'.$p["puesto"].'</span></td>
                                        <td class="align-middle text-center">
                                            <a href="'.$p["cv_ruta"].'" target="_blank" class="btn btn-sm btn-danger shadow-sm">
                                                <i class="fas fa-file-pdf"></i> Ver PDF
                                            </a>
                                        </td>
                                        <td class="align-middle text-center">
                                            <span class="badge py-2 px-3 shadow-sm" style="background-color: '.$config["color"].'; color: '.$textColor.'; border-radius: 20px;">
                                                '.$config["texto"].'
                                            </span>
                                        </td>
                                    </tr>';
                                }
                            } else {
                                echo '<tr><td colspan="5" class="text-center py-4">Aún no tienes aplicaciones registradas.</td></tr>';
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <?php if($totalPaginas > 1): ?>
            <nav aria-label="Page navigation" class="mb-5">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php echo ($paginaActual <= 1) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="index.php?action=dashboard_postulante&pagina=<?php echo $paginaActual - 1; ?>">Anterior</a>
                    </li>

                    <?php for($i = 1; $i <= $totalPaginas; $i++): ?>
                        <li class="page-item <?php echo ($paginaActual == $i) ? 'active' : ''; ?>">
                            <a class="page-link" href="index.php?action=dashboard_postulante&pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?php echo ($paginaActual >= $totalPaginas) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="index.php?action=dashboard_postulante&pagina=<?php echo $paginaActual + 1; ?>">Siguiente</a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>
        </div>

        <div class="tab-pane fade" id="vacantes" role="tabpanel" aria-labelledby="vacantes-tab">
            <div class="row bg-light shadow-sm" style="border-radius: 15px; border: 1px solid #e0e0e0; min-height: 80vh; overflow: hidden; margin-left: 0; margin-right: 0;">
                
                <div class="col-lg-5 col-md-6 px-0" style="background-color: #f8f9fa; border-right: 2px solid #dee2e6;">
                    <div class="p-3">
                        <h4 class="text-black mb-3" style="border-bottom: 3px solid #f5a425; display: inline-block; font-weight: bold;">Vacantes Disponibles</h4>
                        
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white border-right-0 text-muted" style="border-radius: 10px 0 0 10px;">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                            <input type="text" id="buscarVacante" class="form-control border-left-0" placeholder="Buscar por puesto o empresa..." style="border-radius: 0 10px 10px 0; box-shadow: none; border-color: #ced4da;">
                        </div>
                    </div>
                    
                    <div style="max-height: 75vh; overflow-y: auto; padding: 0 20px 20px 20px;">
                        <?php 
                        $vacantes = Datos::mdlMostrarVacantesConEstado($idEgresado); 
                        
                        if(!empty($vacantes)): 
                            foreach($vacantes as $v): 
                                $postulado = ($v["ya_postulado"] == 1);
                        ?>
                                <div class="p-3 mb-3 bg-white border item-vacante" 
                                        onclick="mostrarDetalle('vacante_<?= $v['id_vacante'] ?>', this)"
                                        data-puesto="<?= strtolower(htmlspecialchars($v['puesto'])) ?>"
                                        data-empresa="<?= strtolower(htmlspecialchars($v['nombre_empresa'])) ?>"
                                        style="border-radius: 10px; cursor: pointer; transition: 0.3s; position: relative; border: 1px solid #d1d1d1 !important;">      
                                    <div class="d-flex justify-content-between">
                                        <h6 class="text-dark mb-1" style="font-weight: bold; width: 85%;"><?= htmlspecialchars($v['puesto']) ?></h6>
                                        <?php if($postulado): ?>
                                            <i class="fas fa-check-circle text-success" title="Ya te postulaste"></i>
                                        <?php endif; ?>
                                    </div>

                                    <p class="small text-muted mb-4"><?= htmlspecialchars($v['nombre_empresa']) ?></p>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge" style="background-color: #B1893F; color: white; font-size: 0.7rem;">
                                            <i class="fas fa-map-marker-alt"></i> Oaxaca, Méx.
                                        </span>
                                        <span class="text-success" style="font-weight: bold; font-size: 0.85rem;">
                                            $<?= number_format($v['sueldo'] ?? 0, 0) ?>
                                        </span>
                                    </div>

                                    <div id="vacante_<?= $v['id_vacante'] ?>" class="d-none contenido-reserva">
                                        <div class="p-4">
                                            <div class="d-flex justify-content-between align-items-start mb-4">
                                                <div>
                                                    <h4 style="color: #001B3D; font-weight: bold;"><?= htmlspecialchars($v['puesto']) ?></h4>
                                                    <h5 class="text-muted"><?= htmlspecialchars($v['nombre_empresa']) ?></h5>
                                                </div>
                                                
                                                <?php if(!$postulado): ?>
                                                    <button type="button" class="btn btn-primary btn-lg px-5" 
                                                            style="background-color: #001B3D; border: none; border-radius: 10px;" 
                                                            data-toggle="modal" data-target="#modalPostulacion<?= $v['id_vacante'] ?>">
                                                        Postularme
                                                    </button>
                                                <?php else: ?>
                                                    <button class="btn btn-success btn-lg px-5 disabled" style="border-radius: 10px;">
                                                        <i class="fas fa-check"></i> Ya postulado
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                            <hr>
                                            <div class="row mb-4 text-center">
                                                <div class="col-6 border-right"><strong>Sueldo</strong><br>$<?= number_format($v['sueldo'] ?? 0, 0) ?></div>
                                                <div class="col-6 border-right"><strong>Ubicación</strong><br>Oaxaca</div>
                                            </div>
                                            <h5>Descripción del puesto</h5>
                                            <p class="text-justify" style="line-height: 1.6; color: #444;">
                                                <?= nl2br(htmlspecialchars($v['descripcion'])) ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="modalPostulacion<?= $v['id_vacante'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header" style="background: #001B3D; color: white;">
                                                <h5 class="modal-title">Confirmar Postulación</h5>
                                                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <p>¿Estás seguro de que deseas postularte para la vacante de:</p>
                                                <h5 style="color: #B1893F;"><strong><?= htmlspecialchars($v['puesto']) ?></strong></h5>
                                                <p class="text-muted">en <?= htmlspecialchars($v['nombre_empresa']) ?>?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                                <button type="button" 
                                                        class="btn btn-primary btnConfirmarPostulacion" 
                                                        data-id-vacante="<?= $v['id_vacante'] ?>" 
                                                        data-id-egresado="<?= $idEgresado ?>">
                                                    Sí, postularme
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center p-5">
                                <p class="text-muted">No hay vacantes disponibles.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-7 col-md-6 bg-white p-0" id="contenedor-visor">
                    <div class="h-100 d-flex flex-column align-items-center justify-content-center text-center p-5 text-muted">
                        <i class="fas fa-briefcase fa-4x mb-4" style="color: #dee2e6;"></i>
                        <h3>Detalles de la vacante</h3>
                        <p>Selecciona una oferta de la izquierda para ver la información completa.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function mostrarDetalle(idContenido, elemento) {
    // Estilos de selección
    document.querySelectorAll('.item-vacante').forEach(card => {
        card.style.borderLeft = "1px solid #d1d1d1";
        card.style.backgroundColor = "white";
    });
    elemento.style.borderLeft = "6px solid #001B3D";
    elemento.style.backgroundColor = "#f0f4f8";

    // Carga de contenido
    const contenido = elemento.querySelector('.contenido-reserva').innerHTML;
    document.getElementById('contenedor-visor').innerHTML = contenido;
}

$(document).on("click", ".btnConfirmarPostulacion", function(){
    var idVacante = $(this).attr("data-id-vacante");
    var idEgresado = $(this).attr("data-id-egresado");

    console.log("Iniciando postulación para Vacante:", idVacante);

    var datos = new FormData();
    datos.append("idVacante", idVacante);
    datos.append("idEgresado", idEgresado);

    $.ajax({
        url: "ajax/nuevaPostulacion.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function(respuesta) {
            console.log("Respuesta servidor:", respuesta);
            if (respuesta == "ok") {
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: 'Te has postulado correctamente.',
                    confirmButtonColor: '#001B3D'
                }).then((result) => {
                    window.location.reload(); 
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo procesar: ' + respuesta
                });
            }
        },
        error: function(xhr){
            console.error("Error técnico:", xhr.responseText);
        }
    });
});

$("#buscarVacante").on("keyup", function() {
    var valorBusqueda = $(this).val().toLowerCase().trim();

    $(".item-vacante").each(function() {
        var puesto = $(this).attr("data-puesto") || "";
        var empresa = $(this).attr("data-empresa") || "";

        if (puesto.includes(valorBusqueda) || empresa.includes(valorBusqueda)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});

$("#buscarAplicacion, #filtrarEstado").on("keyup change", function() {
    var textoBusqueda = $("#buscarAplicacion").val().toLowerCase().trim();
    var estadoSeleccionado = $("#filtrarEstado").val();

    $(".fila-aplicacion").each(function() {
        var infoFila = $(this).attr("data-info") || "";
        var estadoFila = $(this).attr("data-estado") || "";

        var coincideTexto = infoFila.includes(textoBusqueda);
        var coincideEstado = (estadoSeleccionado === "") || (estadoFila === estadoSeleccionado);

        if (coincideTexto && coincideEstado) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});
</script>