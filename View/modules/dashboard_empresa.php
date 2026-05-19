<?php
// 1. Candado de seguridad
if(!isset($_SESSION["validarSesion"]) || $_SESSION["rol"] != "empresa"){
    echo '<script>window.location="index.php";</script>';
    exit();
}

// 2. Variables de sesión
$idEmpresa = $_SESSION['id']; 

// CONSULTA AL MODELO (Trae los datos reales de la tabla bt_empresas)
$datosEmpresaDB = Datos::mdlObtenerEmpresaPorId($idEmpresa);

// ASIGNACIÓN CORRECTA (Usa los datos que acabas de traer de la DB)
$correoEmpresa = $datosEmpresaDB['correo_empresa']; 
$nombreEmpresa = $datosEmpresaDB['nombre_empresa'];

// ELIMINA O COMENTA ESTAS LÍNEAS PARA QUE NO SOBRESCRIBAN TU DATO REAL:
// $nombreEmpresa = $_SESSION['nombre_empresa']; <-- No la necesitas
// $correoEmpresa = $_SESSION['correo_empresa'] ?? ''; <-- Esta es la que te lo borraba

$registrosPorPagina = 5; 

// --- LÓGICA DE VACANTES ---
$vacantesPendientes = Datos::mdlMostrarVacantesPorEmpresaYEstado($idEmpresa, 0);
$vacantesActivas = Datos::mdlMostrarVacantesPorEmpresaYEstado($idEmpresa, 1);
$todasVacantesCompletas = array_merge($vacantesActivas, $vacantesPendientes);

// Paginación de vacantes
$totalRegistrosVacantes = count($todasVacantesCompletas);
$totalPaginasVacantes = ceil($totalRegistrosVacantes / $registrosPorPagina);
$paginaActualVacantes = isset($_GET['pv']) ? (int)$_GET['pv'] : 1;
$inicioVacantes = ($paginaActualVacantes - 1) * $registrosPorPagina;
$todasVacantes = array_slice($todasVacantesCompletas, $inicioVacantes, $registrosPorPagina);

// --- LÓGICA DE CANDIDATOS ---
$postulacionesTotales = Datos::mdlMostrarPostulacionesPorEmpresa($idEmpresa);
$idsVacantesActuales = array_column($todasVacantesCompletas, 'id_vacante');
$postulacionesFiltradas = array_filter($postulacionesTotales, function($p) use ($idsVacantesActuales) {
    return in_array($p['id_vacante'], $idsVacantesActuales);
});

$totalRegistros = count($postulacionesFiltradas);
$totalPaginas = ceil($totalRegistros / $registrosPorPagina);
$paginaActual = isset($_GET['p']) ? (int)$_GET['p'] : 1;
$inicio = ($paginaActual - 1) * $registrosPorPagina;
$postulaciones = array_slice($postulacionesFiltradas, $inicio, $registrosPorPagina);
?>

<div class="container mt-4">
    <!-- Encabezado y Estadísticas -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 style="color: #001B3D; margin-bottom: 0; font-weight: bold;">Panel de Empresa</h2>
            <p class="text-muted"><strong>Bienvenido, <span class="text-primary"><?php echo $nombreEmpresa; ?></span></strong></p>
        </div>
    </div>
<div class="row mb-5">
    <!-- Tarjeta: Vacantes Activas -->
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100" style="background-color: #001B3D; color: white; border-radius: 12px;">
            <div class="card-body d-flex align-items-center">
                <div class="mr-3 p-3" style="background: rgba(255,255,255,0.1); border-radius: 10px;">
                    <i class="fas fa-briefcase fa-2x"></i>
                </div>
                <div>
                    <h6 class="card-title mb-1" style="font-size: 0.85rem; text-transform: uppercase; opacity: 0.8;">Vacantes Activas</h6>
                    <h2 class="mb-0 font-weight-bold"><?php echo count($vacantesActivas); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta: Por Validar -->
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100" style="background-color: #487c18; color: white; border-radius: 12px;">
            <div class="card-body d-flex align-items-center">
                <div class="mr-3 p-3" style="background: rgba(255,255,255,0.2); border-radius: 10px;">
                    <i class="fas fa-clock fa-2x"></i>
                </div>
                <div>
                    <h6 class="card-title mb-1" style="font-size: 0.85rem; text-transform: uppercase; opacity: 0.9;">En Revisión</h6>
                    <h2 class="mb-0 font-weight-bold"><?php echo count($vacantesPendientes); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta: Total Postulados -->
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100" style="background-color: #0b9cb3; color: white; border-radius: 12px;">
            <div class="card-body d-flex align-items-center">
                <div class="mr-3 p-3" style="background: rgba(255,255,255,0.2); border-radius: 10px;">
                    <i class="fas fa-users fa-2x"></i>
                </div>
                <div>
                    <h6 class="card-title mb-2" style="font-size: 0.6rem; text-transform: uppercase; opacity: 10;">Total Postulados</h6>
                    <h2 class="mb-0 font-weight-bold"><?php echo $totalRegistros; ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>
    

<!-- PESTAÑAS -->
<ul class="nav nav-tabs mb-4" id="tabsEmpresa" role="tablist">

    <li class="nav-item">
        <a class="nav-link active"
           id="candidatos-tab"
           data-toggle="tab"
           href="#candidatos"
           role="tab"
           style="color: #001B3D; font-weight:bold;">
            <i class="fas fa-user-graduate"></i>
            Candidatos
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link"
           id="vacantes-tab"
           data-toggle="tab"
           href="#vacantes"
           role="tab"
           style="color: #001B3D; font-weight:bold;">
            <i class="fas fa-briefcase"></i>
            Vacantes
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link"
           id="nueva-tab"
           data-toggle="tab"
           href="#nuevaVacante"
           role="tab"
           style="color: #001B3D; font-weight:bold;">
            <i class="fas fa-plus-circle"></i>
            Nueva Vacante
        </a>
    </li>

</ul>
<style>

#tabsEmpresa .nav-link{
    color:#001B3D !important;
    font-weight:bold;
}

#tabsEmpresa .nav-link.active{
    background:#B1893F !important;
    color:white !important;
    border-color:#B1893F !important;
}

</style>
<div class="tab-content">
<div class="tab-pane fade show active"
     id="candidatos"
     role="tabpanel">

    <!-- Filtros Candidatos -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <label class="mr-2">Filtrar por vacante:</label>
            <select id="filtro-vacante" class="form-control d-inline-block" style="width: auto;">
                <option value="">Todas las vacantes</option>
                <?php foreach($vacantesActivas as $v): ?>
                    <option value="<?= $v['id_vacante'] ?>"><?= $v['puesto'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="input-group" style="width: 300px;">
            <div class="input-group-prepend">
                <span class="input-group-text bg-white border-right-0"><i class="fas fa-search text-muted"></i></span>
            </div>
            <input type="text" id="busqueda-candidato" class="form-control border-left-0" placeholder="Buscar por nombre...">
        </div>
    </div>

    <h3 style="color: #B1893F; font-weight: bold;"><i class="fas fa-user-graduate"></i> Candidatos Postulados</h3>
    
    <div class="table-responsive shadow-sm mb-4 rounded">
        <table class="table table-hover bg-white mb-0">
            <thead style="background-color: #001B3D; color: white;">
                <tr>
                    <th>Fecha</th>
                    <th>Alumno</th>
                    <th>Puesto</th>
                    <th>Currículum</th>
                    <th>Contacto</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody id="tabla-candidatos-body"> 
                <?php if(count($postulaciones) > 0): ?>
                    <?php foreach($postulaciones as $p): ?>
                    <tr>
                        <td class="align-middle"><?= date("d/m/Y", strtotime($p['fecha'] ?? "now")) ?></td>
                        <td class="align-middle"><strong><?= $p['nombre_egresado'] ?></strong></td>
                        <td class="align-middle"><span class="badge badge-info"><?= $p['puesto'] ?></span></td>
                        <td class="align-middle text-center">
                            <a href="<?= $p['cv_ruta'] ?>" target="_blank" class="btn btn-sm btn-danger"><i class="fas fa-file-pdf"></i> Ver CV</a>
                        </td>
                        <td class="align-middle small">
                            <i class="fas fa-envelope text-muted"></i> <?= $p['correo_egresado'] ?><br>
                            <i class="fas fa-phone text-muted"></i> <?= $p['telefono_egresado'] ?>
                        </td>
                        <td class="align-middle text-center">
                            <select class="form-control form-control-sm selectEstado" 
                                    idPostulacion="<?= $p['id_postulacion'] ?>" 
                                    style="width: 140px; font-size: 0.85rem; border-color: #B1893F;">
                                <option value="0" <?= ($p['estado'] == 0) ? 'selected' : '' ?>>Pendiente</option>
                                <option value="1" <?= ($p['estado'] == 1) ? 'selected' : '' ?>>Visto</option>
                                <option value="2" <?= ($p['estado'] == 2) ? 'selected' : '' ?>>Entrevista</option>
                                <option value="3" <?= ($p['estado'] == 3) ? 'selected' : '' ?>>Seleccionado</option>
                                <option value="4" <?= ($p['estado'] == 4) ? 'selected' : '' ?>>Descartado</option>
                            </select>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center py-4">Sin candidatos para mostrar.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

        <!-- Paginación Candidatos -->
        <div id="contenedor-paginacion">
            <?php if ($totalPaginas > 1): ?>
            <nav><ul class="pagination justify-content-end">
                <li class="page-item <?= ($paginaActual <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="index.php?action=dashboard_empresa&p=<?= $paginaActual - 1 ?>&pv=<?= $paginaActualVacantes ?>" style="color: #001B3D;">Anterior</a>
                </li>
                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                    <li class="page-item <?= ($paginaActual == $i) ? 'active' : '' ?>">
                        <a class="page-link" href="index.php?action=dashboard_empresa&p=<?= $i ?>&pv=<?= $paginaActualVacantes ?>" 
                        style="<?= ($paginaActual == $i) ? 'background-color: #B1893F; border-color: #B1893F; color:white;' : 'color: #001B3D;' ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= ($paginaActual >= $totalPaginas) ? 'disabled' : '' ?>">
                    <a class="page-link" href="index.php?action=dashboard_empresa&p=<?= $paginaActual + 1 ?>&pv=<?= $paginaActualVacantes ?>" style="color: #001B3D;">Siguiente</a>
                </li>
            </ul></nav>
            <?php endif; ?>
        </div>
    </div>


<div class="tab-pane fade"
     id="vacantes"
     role="tabpanel">
   <!-- TABLA DE VACANTES -->
<h3 style="color: #B1893F; font-weight: bold;"><i class="fas fa-briefcase"></i> Vacantes Publicadas</h3>
<div class="table-responsive shadow-sm mb-0">
    <table class="table table-hover bg-white mb-0">
        <thead style="background-color: #001B3D; color: white;">
            <tr>
                <th>Puesto</th>
                <th>Fecha Registro</th>
                <th>Sueldo</th>
                <th class="text-center">Postulados</th> <!-- Nueva Columna -->
                <th>Estado</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody id="tabla-vacantes-body"> 
            <?php foreach ($todasVacantes as $v): ?>
                <tr>
                    <td class="align-middle"><strong><?= $v["puesto"] ?></strong></td>
                    <td class="align-middle"><?= date("d/m/Y", strtotime($v["fecha_registro"])) ?></td>
                    <td class="align-middle">
                        <?php 
                            $sueldoLimpio = str_replace(['$', ','], '', $v["sueldo"]);
                            echo "$" . number_format((float)$sueldoLimpio, 2); 
                        ?>
                    </td>
                    
                    <!-- CELDA DE CONTEO DE POSTULADOS -->
                    <td class="align-middle text-center">
                        <span class="badge badge-pill badge-light border" style="font-size: 0.95rem; padding: 5px 12px;">
                            <i class="fas fa-users text-muted mr-1"></i> 
                            <?php 
                                // Llamamos a la función que cuenta los registros para esta vacante
                                echo Datos::mdlContarPostuladosPorVacante($v["id_vacante"]); 
                            ?>
                        </span>
                    </td>

                                    <!-- ESTADO -->
                    <td class="align-middle text-center">

                        <?php if($v["estado"] == 1): ?>

                            <span class="badge bg-success text-white py-2 px-3">
                                Activa
                            </span>

                        <?php elseif($v["estado"] == 2): ?>

                            <span class="badge bg-danger text-white py-2 px-3">
                                Rechazada
                            </span>

                        <?php elseif($v["estado"] == 3): ?>

                            <span class="badge bg-secondary text-white py-2 px-3">
                                Cerrada
                            </span>

                        <?php else: ?>

                            <span class="badge bg-info text-white py-2 px-3">
                                En revisión
                            </span>

                        <?php endif; ?>

                    </td>

                    <!-- ACCIONES -->
                    <td class="align-middle text-center">

                        <?php if($v["estado"] == 1): ?>

                            <button class="btn btn-sm btn-danger btnCerrarVacante"
                                    idVacante="<?= $v["id_vacante"] ?>">

                                <i class="fas fa-lock"></i>
                                Cerrar

                            </button>

                        <?php else: ?>

                            <button class="btn btn-sm btn-secondary" disabled>
                                <i class="fas fa-ban"></i>
                                Sin acciones
                            </button>
                        <?php endif; ?>

                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<!-- CONTENEDOR DE PAGINACIÓN VACANTES (Limpio y sin bordes azules) -->
<div id="contenedor-paginacion-vacantes" class="bg-white p-3 mt-2" style="border: none; outline: none; box-shadow: none;">
    <?php if ($totalPaginasVacantes > 1): ?>
    <nav>
        <ul class="pagination justify-content-end mb-0">
            <!-- Botón Anterior -->
            <li class="page-item <?= ($paginaActualVacantes <= 1) ? 'disabled' : '' ?>">
                <a class="page-link pag-link-vacante" href="#" data-page="<?= $paginaActualVacantes - 1 ?>" 
                   style="color: #001B3D; border: none; background: none;">Anterior</a>
            </li>

            <!-- Números -->
            <?php for ($i = 1; $i <= $totalPaginasVacantes; $i++): ?>
                <li class="page-item <?= ($paginaActualVacantes == $i) ? 'active' : '' ?>">
                    <a class="page-link pag-link-vacante" href="#" data-page="<?= $i ?>" 
                       style="<?= ($paginaActualVacantes == $i) 
                                ? 'background-color: #B1893F; border-color: #B1893F; color:white; border-radius: 5px;' 
                                : 'color: #001B3D; border: none; background: none;' ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>

            <!-- Botón Siguiente -->
            <li class="page-item <?= ($paginaActualVacantes >= $totalPaginasVacantes) ? 'disabled' : '' ?>">
                <a class="page-link pag-link-vacante" href="#" data-page="<?= $paginaActualVacantes + 1 ?>" 
                   style="color: #001B3D; border: none; background: none;">Siguiente</a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>
</div>
</div>

<div class="tab-pane fade"
     id="nuevaVacante"
     role="tabpanel">
    <!-- Formulario de Nueva Vacante -->
    <div class="py-4" style="width: 100%; clear: both;">
        <h3 style="color: #001B3D; font-weight: bold; border-bottom: 2px solid #B1893F; padding-bottom: 10px; margin-bottom: 25px;">
            <i class="fas fa-plus-circle"></i> Publicar Nueva Vacante
        </h3>
        <form id="formNuevaVacante" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted"><strong>Nombre de la empresa</strong></label>
                    <input type="text" name="nombre_empresa" class="form-control" style="background-color: #e2e8ee;" value="<?= $nombreEmpresa ?>" readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label"><strong>Puesto o Cargo</strong></label>
                    <input type="text" name="puesto" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Sueldo Mensual</strong></label>
                    <input type="text" name="sueldo" class="form-control" placeholder="$ 0.00" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Tipo de Empleo</strong></label>
                    <select name="tipo_empleo" class="form-control">
                        <option value="Tiempo Completo">Tiempo Completo</option>
                        <option value="Medio Tiempo">Medio Tiempo</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted"><strong>Constancia de RFC</strong></label>
                    <input type="text" class="form-control" style="color: #28a745;" value="✓ Documento Validado" readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label"><strong>Ubicación</strong></label>
                    <input type="text" name="ubicacion" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label"><strong>Teléfono</strong></label>
                    <input type="tel" name="telefono" class="form-control" required>
                </div>
               <div class="col-md-3 mb-3">
                    <label class="form-label text-muted"><strong>Correo Empresarial</strong></label>
                    <!-- Cambiamos $_SESSION['correo_empresa'] por la variable $correoEmpresa -->
                    <input type="email" name="correo_empresa" class="form-control" value="<?= $correoEmpresa ?>" readonly>
                </div>
        
                <div class="col-12 mb-3">
                    <label class="form-label"><strong>Descripción y Requerimientos</strong></label>
                    <textarea name="descripcion" rows="5" class="form-control" required></textarea>
                </div>
            </div>
            <!-- Cambia esta línea en tu formulario -->
                <div class="d-flex justify-content-end">
                    <button type="button" id="btnPublicarAhora" class="btn btn-lg px-10 shadow-sm" style="background-color: #001B3D; color: white; font-weight: bold;">
                        </i> PUBLICAR AHORA
                    </button>
                </div>
        </form>
    </div>
</div>
 </div>
 </div>         

<!-- Al final de tu archivo PHP de la vista -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// --- FUNCIONES AUXILIARES ---
function pintarEstado(select) {
    const valor = $(select).val();
    const colores = {
        '0': { bg: '#6c757d', text: 'white' },
        '1': { bg: '#17a2b8', text: 'white' },
        '2': { bg: '#ffc107', text: 'black' },
        '3': { bg: '#28a745', text: 'white' },
        '4': { bg: '#dc3545', text: 'white' }
    };
    if(colores[valor]){
        $(select).css({'background-color': colores[valor].bg, 'color': colores[valor].text, 'font-weight': 'bold', 'border': 'none'});
    }
}

function aplicarColoresATodos() {
    $('.selectEstado').each(function() { pintarEstado(this); });
}

$(document).ready(function(){
    aplicarColoresATodos();

    // --- 1. PUBLICAR NUEVA VACANTE (UNIFICADO) ---
    $("#btnPublicarAhora").off("click").on("click", function(e) {
        e.preventDefault(); 

        var datosFormulario = $("#formNuevaVacante").serialize();
        var datosExtra = "&registrarVacante=true&idEmpresa=<?= $idEmpresa ?>";

        $.ajax({
            url: "ajax/postulacion_empresa.php",
            method: "POST",
            data: datosFormulario + datosExtra,
            success: function(respuesta) {
                var res = respuesta.trim();
                
                // Si la respuesta es success u ok, refrescamos
                if (res == "success" || res == "ok") {
                    alert("¡Vacante publicada con éxito!");
                    // Recarga completa: Limpia el formulario y actualiza las listas de UNIREU
                    window.location.reload(); 
                } else {
                    // Solo si hay un error real se muestra el alert de error
                    alert("Nota: " + res);
                    window.location.reload();
                }
            },
            error: function() {
                alert("Error técnico: No se pudo conectar con el servidor.");
            }
        });
    });

    // --- 2. LÓGICA DE CANDIDATOS ---
    function actualizarCandidatos(pagina = 1) {
        var texto = $("#busqueda-candidato").val();
        var idVacante = $("#filtro-vacante").val();
        $.ajax({
            url: "ajax/paginacion_candidatos.php",
            method: "POST",
            data: { "busqueda": texto, "idEmpresa": "<?= $idEmpresa ?>", "idVacante": idVacante, "pagina": pagina },
            success: function(respuesta){ 
                var partes = respuesta.split("|||");
                $("#tabla-candidatos-body").html(partes[0]); 
                if(partes[1]) $("#contenedor-paginacion").html(partes[1]);
                aplicarColoresATodos(); 
            }
        });
    }

    $("#busqueda-candidato").on("keyup", function(){ actualizarCandidatos(1); });
    $("#filtro-vacante").on("change", function(){ actualizarCandidatos(1); });

    $(document).on("click", "#contenedor-paginacion .page-link", function(e){
        e.preventDefault();
        var url = $(this).attr("href");
        if(url && url.includes("p=")){
            var params = new URLSearchParams(url.split('?')[1]);
            var pagina = params.get('p');
            if(pagina) {
                actualizarCandidatos(pagina);
                window.history.pushState({}, '', url);
            }
        }
    });

    // --- 3. LÓGICA DE TABLA VACANTES ---
    function actualizarTablaVacantes(pagina) {
        var p = parseInt(pagina);
        if(isNaN(p) || p < 1) return;

        $.ajax({
            url: "ajax/paginacion_vacantes.php",
            method: "POST",
            data: { "idEmpresa": "<?= $idEmpresa ?>", "pagina": p }, 
            success: function(respuesta){ 
                var partes = respuesta.split("|||");
                if(partes.length >= 2) {
                    $("#tabla-vacantes-body").html(partes[0]); 
                    $("#contenedor-paginacion-vacantes").html(partes[1]);
                }
            }
        });
    }

    $(document).on("click", "#contenedor-paginacion-vacantes .pag-link-vacante", function(e){
        e.preventDefault();
        var pagina = $(this).attr("data-page");
        if(pagina && !$(this).parent().hasClass("disabled") && pagina > 0){
            actualizarTablaVacantes(pagina);
            var urlActual = new URL(window.location.href);
            urlActual.searchParams.set("pv", pagina);
            window.history.pushState({}, '', urlActual.href);
        }
    });

    // --- 4. CAMBIO DE ESTADO ---
    $(document).on("change", ".selectEstado", function(){
        var nuevoEstado = $(this).val();
        var idPostulacion = $(this).attr("idPostulacion");
        var selectActual = $(this);
        $.ajax({
            url: "ajax/postulacion_empresa.php",
            method: "POST",
            data: { idPostulacion: idPostulacion, actualizarEstado: "true", valorEstado: nuevoEstado },
            success: function(respuesta){
                if(respuesta.trim() == "ok") pintarEstado(selectActual);
            }
        });
    });
});
$(document).ready(function() {
    // Guardamos el valor actual antes de que cambie (por si cancelan la alerta)
    var valorAnterior;
    
    $(".selectEstado").on('focus', function () {
        valorAnterior = $(this).val();
    }).change(function() {
        var select = $(this);
        var nuevoEstado = select.val();
        var idPostulacion = select.attr("idPostulacion");
        var textoEstado = select.find("option:selected").text();

        Swal.fire({
            title: "¿Actualizar estado?",
            text: "El candidato será marcado como: " + textoEstado,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#B1893F', // El color dorado de la UNIREU
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, cambiar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Si confirma, ejecutamos el AJAX que ya tienes
                $.ajax({
                    url: "ajax/postulacion_empresa.php",
                    method: "POST",
                    data: { 
                        idPostulacion: idPostulacion, 
                        nuevoEstado: nuevoEstado 
                    },
                    success: function(respuesta) {
                        Swal.fire({
                            title: "¡Actualizado!",
                            text: "El estado se ha cambiado a " + textoEstado,
                            icon: "success",
                            timer: 1500,
                            showConfirmButton: false
                        });
                        // Actualizamos el valor anterior al nuevo
                        valorAnterior = nuevoEstado;
                    }
                });
            } else {
                // Si cancela, regresamos el select al valor que tenía antes
                select.val(valorAnterior);
            }
        });
    });
});

$(document).on("click", ".btnCerrarVacante", function(){

    let idVacante = $(this).attr("idVacante");

    Swal.fire({
        title: '¿Cerrar vacante?',
        text: 'La vacante dejará de mostrarse en bolsa de trabajo.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, cerrar'
    }).then((result)=>{

        if(result.isConfirmed){

            $.ajax({

                url: "ajax/cerrar-vacante.php",
                method: "POST",

                data:{
                    idVacante:idVacante
                },

                success:function(respuesta){

                    if(respuesta.trim() == "success"){

                        Swal.fire({
                            icon:'success',
                            title:'Vacante cerrada',
                            timer:1500,
                            showConfirmButton:false
                        });

                        setTimeout(()=>{
                            location.reload();
                        },1500);

                    }else{

                        Swal.fire(
                            'Error',
                            'No se pudo cerrar',
                            'error'
                        );
                    }
                }
            });
        }
    });
});
</script>