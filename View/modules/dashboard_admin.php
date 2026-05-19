<?php
// --- 1. SEGURIDAD ---
if(!isset($_SESSION["validarSesion"]) || $_SESSION["rol"] != "admin"){
    echo '<script>window.location = "index.php?action=inicio";</script>';
    exit();
}
// --- 2. ACCIONES (POST) ---
//$procesar = new OficialReu(); 
//$procesar->ctrProcesarVacante();

//url: "ajax/procesar-vacante.php";

// --- 3. LÓGICA DE DATOS: VACANTES ---
$vacantesPorPagina = 5;
$pagActualVac = (isset($_GET['pv'])) ? (int)$_GET['pv'] : 1;
if ($pagActualVac < 1) $pagActualVac = 1;
$offsetVacantes = ($pagActualVac - 1) * $vacantesPorPagina;

$totalVacantesPendientes = Datos::mdlContarVacantesPendientes();
$totalPaginasVacantes = ceil($totalVacantesPendientes / $vacantesPorPagina);
$vacantes = Datos::mdlMostrarVacantesPendientesPaginadas($vacantesPorPagina, $offsetVacantes);

// --- 4. LÓGICA DE DATOS: POSTULACIONES ---
$alumnosPorPagina = 5;
$paginaActual = isset($_GET['p']) ? (int)$_GET['p'] : 1;
if ($paginaActual < 1) $paginaActual = 1;
$offset = ($paginaActual - 1) * $alumnosPorPagina;

$totalPostulados = Datos::mdlContarTotalPostulacionesGeneral(); // Para la tarjeta
$totalPostulaciones = Datos::mdlContarTotalPostulaciones();      // Para la paginación
$totalPaginas = ceil($totalPostulaciones / $alumnosPorPagina);
$postulaciones = Datos::mdlMostrarPostulacionesPaginadas($alumnosPorPagina, $offset);
// --- 5. OTROS DATOS ---
$totalEmpresas = Datos::mdlContarTotalEmpresas();
$totalEgresados = Datos::mdlContarTotalEgresados();
$empresasRechazadas = Datos::mdlContarEmpresasPorEstado(2);
$empresasActivas = Datos::mdlContarEmpresasPorEstado(1);
////////////////////////////////////////////
// --- PAGINACIÓN EMPRESAS ---
$empresasPorPagina = 7;
$paginaEmpresa = isset($_GET['pe']) ? (int)$_GET['pe'] : 1;
if($paginaEmpresa < 1){
    $paginaEmpresa = 1;
}
$offsetEmpresa = ($paginaEmpresa - 1) * $empresasPorPagina;
// TOTAL EMPRESAS
$totalEmpresasTabla = Datos::mdlContarEmpresasTabla();
$totalPaginasEmpresa = ceil($totalEmpresasTabla / $empresasPorPagina);
// EMPRESAS PAGINADAS
$listaEmpresas = Datos::mdlCargarControlEmpresasPaginadas($empresasPorPagina, $offsetEmpresa);
/*=============================================
EGRESADOS PENDIENTES
=============================================*/
//$egresadosPendientes = Datos::mdlMostrarEgresadosPendientes();
/*=============================================
PAGINACIÓN EGRESADOS PENDIENTES
=============================================*/
$egresadosPorPagina = 5;

$paginaEgresados = isset($_GET['pg']) ? (int)$_GET['pg'] : 1;

if($paginaEgresados < 1){
    $paginaEgresados = 1;
}

$offsetEgresados = ($paginaEgresados - 1) * $egresadosPorPagina;

/* TOTAL */
$totalEgresadosPendientes = Datos::mdlContarEgresadosPendientes();

$totalPaginasEgresados = ceil($totalEgresadosPendientes / $egresadosPorPagina);

/* LISTADO PAGINADO */
$egresadosPendientes = Datos::mdlMostrarEgresadosPendientesPaginados(
    $egresadosPorPagina,
    $offsetEgresados
);
?>

<div class="container mt-5">
    
    <!-- --- BIENVENIDA --- -->
    <h2 class="mb-4" style="color: #001B3D; font-weight: bold;">
        Bienvenido, <span style="color: #006400;"><?php echo $_SESSION["nombre"]; ?></span>
    </h2>

    <!-- MENU ADMIN -->
<ul class="nav nav-tabs mb-4" id="panelAdminTabs">

    <li class="nav-item">
        <a class="nav-link active" href="#vacantes" data-toggle="tab">
            <i class="fas fa-briefcase"></i> Vacantes
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="#empresas" data-toggle="tab">
            <i class="fas fa-building"></i> Empresa
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="#alumnos" data-toggle="tab">
            <i class="fas fa-user-graduate"></i> Postulados
        </a>
    </li>

</ul>


    
    <!-- --- SECCIÓN 1: TABLA VACANTES PENDIENTES --- -->
<div class="tab-content">
<div class="tab-pane fade show active" id="vacantes">

<div id="seccion-vacantes" class="mb-5">
     <h3 class="mb-4" style="color: #B1893F;"><i class="fas fa-clock"><strong></i> Vacantes Pendientes por validar</h3></strong>
    <div class="col-md-5">   
     <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-dark text-white">
                    <i class="fas fa-search"></i>
                </span>
            </div>
            <input type="text"
                    id="buscadorVacantes"
                    class="form-control"
                    placeholder="Buscar empresa, puesto, ubicación...">
        </div>
</div>
       
        <div class="table-responsive shadow-sm">
            
            <table class="table table-hover bg-white">
                <thead style="background-color: #001B3D; color: white;">
                    <tr>
                        <th style="width: 15%;">Empresa</th>
                        <th style="width: 60px;" class="text-center">RFC</th>
                        <th style="width: 15%;">Puesto</th>
                        <th style="width: 15%;">Ubicación</th>
                        <th style="width: 18%;">Descripción</th> <!-- Esta columna tomará el espacio sobrante -->
                        <th style="width: 120px;">Sueldo</th>
                        <th style="width: 18%;">Contacto</th>
                        <th style="width: 18%;">Fecha</th>
                        <th style="width: 100px;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-vacantes-body">
                    <?php if(count($vacantes) > 0): ?>
                        <?php foreach($vacantes as $v): ?>
                            <tr>
                                <td class="align-middle">
                                    <strong style="color:#001B3D; font-size:15px;">
                                        <i class="fas fa-building text-primary mr-1"></i>
                                        <?= htmlspecialchars($v['nombre_empresa']) ?>
                                    </strong>

                            <td class="text-center align-middle">
                                <?php if(!empty($v['rfc'])): ?>
                                    <a href="<?= $v['rfc'] ?>" target="_blank" class="btn btn-sm btn-outline-danger" title="Ver RFC">
                                        <i class="fas fa-file-pdf fa-lg"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="badge badge-secondary">No cargado</span>
                                <?php endif; ?>
                            </td>


                          <td class="align-middle">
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
                                    <?= htmlspecialchars($v['puesto']) ?>
                                </span>
                            </td>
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
                                    <i class="fas fa-map-marker-alt mr-1 text-danger"></i>
                                    <?= htmlspecialchars($v['ubicacion']) ?>
                                </span>
                            </td>
                                <td class="align-middle text-center">
                                <!-- Botón elegante para ver más -->
                                <button type="button" class="btn btn-link btn-sm font-weight-bold" 
                                        style="color: #001B3D; text-decoration: none;"
                                        data-toggle="modal" 
                                        data-target="#modalDescripcion" 
                                        data-puesto="<?= htmlspecialchars($v['puesto']) ?>"
                                        data-desc="<?= htmlspecialchars($v['descripcion']) ?>">
                                    <i class="fas fa-eye"></i> Ver detalles
                                </button>
                            </td>
                           <td class="align-middle text-center">
                                <span class="badge badge-light border px-3 py-2"
                                    style="font-size:14px; color:#198754;">

                                    <i class="fas fa-dollar-sign mr-1"></i>

                                    <?= number_format($v['sueldo'], 2) ?>

                                </span>
                            </td>
                                                        
                               <td class="align-middle small">
                                    <div class="d-flex align-items-center mb-1">
                                        <i class="fas fa-phone-alt text-muted mr-2" style="width: 15px;"></i>
                                        <span><?= $v['telefono'] ?></span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-envelope text-muted mr-2" style="width: 15px;"></i>
                                        <span class="text-break"><?= $v['correo_empresa'] ?></span>
                                    </div>
                                </td>
                               <td class="align-middle text-center">

                                    <span class="badge badge-light border px-3 py-2">

                                        <i class="fas fa-calendar-alt text-primary mr-1"></i>

                                        <?= date("d/m/Y", strtotime($v['fecha_registro'])) ?>

                                    </span>

                                </td>
                                <!-- ALERT-->
                                <td class="align-middle text-center">
                                    <!-- Formulario Aprobar -->
                                    <form method="POST" class="d-inline formAprobar">
                                        <input type="hidden" name="id_vacante_admin" value="<?= $v['id_vacante'] ?>">
                                        <input type="hidden" name="accion" value="aprobar">
                                        <!-- Agregamos la clase btnAprobar -->
                                        <button type="button"
                                        class="btn btn-success btn-sm shadow-sm btn-block mb-1 btnAprobar">

                                            <i class="fas fa-check"></i>
                                            Aprobar

                                        </button>
                                    </form>
                                    <!-- Formulario Rechazar -->
                                    <form method="POST" class="d-inline formRechazar">
                                        <input type="hidden" name="id_vacante_admin" value="<?= $v['id_vacante'] ?>">
                                        <input type="hidden" name="accion" value="rechazar">
                                        <button type="button"
                                                    class="btn btn-danger btn-sm shadow-sm btn-block btnRechazar">

                                                        <i class="fas fa-times"></i>
                                                        Rechazar

                                                    </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-center text-muted">No hay vacantes pendientes por validar</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <!-- Modal Único para Descripciones -->
        <div class="modal fade" id="modalDescripcion" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="border-radius: 15px;">
                    <div class="modal-header" style="background-color: #001B3D; color: white; border-top-left-radius: 15px; border-top-right-radius: 15px;">
                        <h5 class="modal-title" id="modalLabel">
                            <i class="fas fa-briefcase mr-2"></i> <span id="puestoTitulo"></span>
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4" style="font-size: 1rem; color: #333; line-height: 1.6;">
                        <h6 class="font-weight-bold" style="color: #001B3D;">Descripción del puesto:</h6>
                        <hr>
                        <div id="descContenido" style="white-space: pre-line; text-align: justify;">
                            <!-- Aquí se cargará la descripción con JS -->
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 20px;">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Paginación Vacantes -->
        <div id="paginacion-admin-vacantes" class="mt-3">
            <?php if ($totalPaginasVacantes > 1): ?>
                <nav>
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= ($pagActualVac <= 1) ? 'disabled' : '' ?>">
                            <a class="page-link" href="index.php?action=dashboard_admin&pv=<?= $pagActualVac - 1 ?>">Anterior</a>
                        </li>
                        <?php for ($i = 1; $i <= $totalPaginasVacantes; $i++): ?>
                            <li class="page-item <?= ($i == $pagActualVac) ? 'active' : '' ?>">
                                <a class="page-link" href="index.php?action=dashboard_admin&pv=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= ($pagActualVac >= $totalPaginasVacantes) ? 'disabled' : '' ?>">
                            <a class="page-link" href="index.php?action=dashboard_admin&pv=<?= $pagActualVac + 1 ?>">Siguiente</a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- SECCIÓN 2: CONTROL DE RENDIMIENTO POR EMPRESA -->
<div class="tab-pane fade" id="empresas">
    <h3 style="color: #B1893F; font-weight: bold; margin-top: 30px;">
        <i class="fas fa-chart-line"></i> Rendimiento por Empresa
    </h3>
    <div class="table-responsive shadow-sm mb-4">   
            <!-- BUSCADOR -->
        <div class="row mb-3">
            <div class="col-md-5">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-dark text-white">
                            <i class="fas fa-search"></i>
                        </span>
                    </div>

                    <input type="text"
                        id="buscadorEmpresas"
                        class="form-control"
                        placeholder="Buscar empresa....">
                </div>
            </div>
        </div>
        <table class="table table-hover bg-white mb-0">
            <thead style="background-color: #001B3D; color: white;">
                <tr>
                    <th class="align-middle">Empresa</th>
                    <th class="align-middle text-center">Vacantes</th>
                    <th class="align-middle text-center">Postulados Totales</th>
                    <th class="align-middle text-center">Estado</th>
                    <th class="align-middle text-center">Acción</th>
                </tr>
            </thead>
            <tbody id="tabla-empresas-body">
                <?php
                foreach ($listaEmpresas as $empresa): ?>
                    <tr>
                        <td class="align-middle">
                            <strong class="text-uppercase" style="color: #001B3D;">
                                <?php echo $empresa["nombre_empresa"]; ?>
                            </strong>
                        </td>
                        <td class="align-middle text-center">
                            <span class="badge badge-pill bg-primary text-white" style="font-size: 0.95rem; padding: 5px 12px;">
                                <i class="fas fa-file-invoice mr-1"></i>
                                <?php echo $empresa["total_vacantes"]; ?>
                            </span>
                        </td>
                        <td class="align-middle text-center">
                            <span class="badge badge-pill badge-light border" style="font-size: 0.95rem; padding: 5px 12px;">
                                <i class="fas fa-users text-info mr-1"></i>
                                <?php echo $empresa["total_postulados"]; ?>
                            </span>
                        </td>
                        <td class="align-middle text-center">
                        <?php if($empresa["estado_empresa"] == 1): ?>
                            <span style="display: inline-block; padding: 2px 12px; font-size: 12px; font-weight: 700; border-radius: 2px; text-align: center; min-width: 95px; background-color: #5cb85c; color: white; box-shadow: 0 1px 3px rgba(0,0,0,0.2); text-transform: uppercase;">
                                Activa
                            </span>

                        <?php elseif($empresa["estado_empresa"] == 2): ?>
                            <span style="display: inline-block; padding: 2px 12px; font-size: 12px; font-weight: 700; border-radius: 2px; text-align: center; min-width: 95px; background-color: #d9534f; color: white; box-shadow: 0 1px 3px rgba(0,0,0,0.2); text-transform: uppercase;">
                                Rechazada
                            </span>

                        <?php else: ?>
                            <span style="display: inline-block; padding: 2px 12px; font-size: 12px; font-weight: 700; border-radius: 2px; text-align: center; min-width: 95px; background-color: #999999; color: white; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-transform: uppercase;">
                                Pendiente
                            </span>
                        <?php endif; ?>
                    </td>
                        <td class="align-middle text-center">
                        <button class="btn btn-sm btn-outline-dark btnVerDetalles" 
                                    idEmpresa="<?= $empresa['id_empresa'] ?>"
                                    nombreEmpresa="<?= $empresa['nombre_empresa'] ?>"
                                    totalVacantes="<?= $empresa['total_vacantes'] ?>"
                                    totalPostulados="<?= $empresa['total_postulados'] ?>"
                                    data-toggle="modal" 
                                    data-target="#modalDetallesEmpresa"> <!-- AQUÍ: Debe ser el ID del Modal -->
                                <i class="fas fa-search-plus"></i> Ver Datos
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="modal fade" id="modalDetallesEmpresa" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document"> <!-- 'modal-lg' para que no se amontone -->
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header" style="background-color: #001B3D; color: white;">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-building mr-2"></i> Detalle Corporativo</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-0" id="contenidoDetalleEmpresa">
                    <!-- El JavaScript inyectará todo el diseño aquí -->
                </div>
            </div>
        </div>
    </div>
        <!-- PAGINACIÓN EMPRESAS -->
    <div id="paginacion-empresas" class="mt-3">
        <?php if($totalPaginasEmpresa > 1): ?>
            <nav>
                <ul class="pagination justify-content-center">
                        <li class="page-item <?= ($paginaEmpresa <= 1) ? 'disabled' : '' ?>">
                            <a class="page-link"
                            href="index.php?action=dashboard_admin&pe=<?= $paginaEmpresa - 1 ?>">
                            Anterior
                            </a>
                        </li>
                    <?php for($i=1; $i <= $totalPaginasEmpresa; $i++): ?>
                        <li class="page-item <?= ($i == $paginaEmpresa) ? 'active' : '' ?>">
                            <a class="page-link"
                            href="index.php?action=dashboard_admin&pe=<?= $i ?>">
                            <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= ($paginaEmpresa >= $totalPaginasEmpresa) ? 'disabled' : '' ?>">
                        <a class="page-link"
                        href="index.php?action=dashboard_admin&pe=<?= $paginaEmpresa + 1 ?>">
                        Siguiente
                        </a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

    <!-- --- SECCIÓN 3: TABLA1  ALUMNOS POSTULADOS --- -->
<div class="tab-pane fade" id="alumnos">     
    <div class="table-responsive shadow-sm">
  
    <!-- BUSCADOR -->
<div class="row mb-3">
    <div class="col-md-5">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-dark text-white">
                    <i class="fas fa-search"></i>
                </span>
            </div>

            <input type="text"
                   id="buscadorEgresados"
                   class="form-control"
                   placeholder="Buscar alumno, carrera, plantel...">
        </div>
    </div>
</div>

        <h3 class="mb-4" style="color: #B1893F;"><i class="fas fa-user-graduate"><strong></i> Validacion Alumnos Postulados</h3></strong>
        <table class="table table-hover bg-white">

            <thead style="background-color: #001B3D; color: white;">
                <tr class="text-center">
                    <th>Nombre</th>
                    <th>Plantel</th>
                    <th>Carrera</th>
                    <th>Generacion</th>
                    <th>Contactos</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-validacion-body">
                <?php if(count($egresadosPendientes) > 0): ?>
                    <?php foreach($egresadosPendientes as $e): ?>
                    <tr>
                        <td class="align-middle">
                            <strong style="color:#001B3D; font-size:15px;">
                                <?= htmlspecialchars($e['nombre']) ?>
                            </strong>
                        </td>
                        <td class="align-middle text-center">
                            <span class="badge badge-info px-3 py-2" style="font-weight: 500;">
                                <i class="fas fa-school mr-1"></i>
                                <?= htmlspecialchars($e['plantel']) ?>
                            </span>
                        </td>
                        <td class="align-middle">
                            <span style="display:inline-block; padding:6px 14px; background:#f5f5f5; color:#001B3D; border-radius:20px; font-size:13px; font-weight:600;">
                                <i class="fas fa-graduation-cap mr-1"></i>
                                <?= htmlspecialchars($e['carrera']) ?>
                            </span>
                        </td>
                        <td class="align-middle text-center">
                            <span class="badge badge-light border px-3 py-2">
                                <i class="fas fa-users text-muted mr-1"></i>
                                <?= htmlspecialchars($e['generacion']) ?>
                            </span>
                        </td>
  
                        <td class="align-middle small">
                            <div class="mb-2">
                                <i class="fas fa-envelope text-primary mr-2"></i>
                                <span class="text-break"><?= htmlspecialchars($e['correo']) ?></span>
                            </div>
                            <div>
                                <i class="fas fa-phone-alt text-success mr-2"></i>
                                <span><?= htmlspecialchars($e['telefono']) ?></span>
                            </div>
                        </td>
                        <td class="align-middle text-center">
                            <form class="formProcesarAlumno">
                                <input type="hidden" name="id_egresado_admin" value="<?= $e['id_egresado'] ?>">
                                
                                <div class="d-flex flex-column align-items-center">
                                    <button type="button" class="btn btn-sm btn-success btnAprobarAlumno mb-2" title="Aprobar">
                                        <i class="fas fa-check mr-1"></i> Aprobar
                                    </button>
                                    
                                    <button type="button" class="btn btn-sm btn-danger btnRechazarAlumno" title="Rechazar">
                                        <i class="fas fa-times mr-1"></i> Rechazar
                                    </button>
                                </div>
                            </form>
                        </td>
                    </tr>

                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="fas fa-user-clock fa-3x mb-3 d-block"></i>
                            <p class="mb-0">No hay alumnos pendientes de validar en este momento.</p>
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>

<!-- PAGINACIÓN EGRESADOS -->
<div id="paginacion-egresados" class="mt-3">
<?php if($totalPaginasEgresados > 1): ?>
<nav>
    <ul class="pagination justify-content-center">
        <li class="page-item <?= ($paginaEgresados <= 1) ? 'disabled' : '' ?>">
            <a class="page-link"
               href="index.php?action=dashboard_admin&pg=<?= $paginaEgresados - 1 ?>">
               Anterior
            </a>
        </li>
        <?php for($i = 1; $i <= $totalPaginasEgresados; $i++): ?>
        <li class="page-item <?= ($i == $paginaEgresados) ? 'active' : '' ?>">

            <a class="page-link"
               href="index.php?action=dashboard_admin&pg=<?= $i ?>">
               <?= $i ?>
            </a>
        </li>
        <?php endfor; ?>

        <li class="page-item <?= ($paginaEgresados >= $totalPaginasEgresados) ? 'disabled' : '' ?>">
            <a class="page-link"
               href="index.php?action=dashboard_admin&pg=<?= $paginaEgresados + 1 ?>">
               Siguiente
            </a>
        </li>
    </ul>
</nav>
<?php endif; ?>
</div>


<!-- --- SECCIÓN 3: TABLA 2 SEGUIMIENTO ALUMNOS POSTULADOS --- -->
    <div class="table-responsive shadow-sm">
        <div class="row mb-3">
    <div class="col-md-5">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-dark text-white">
                    <i class="fas fa-search"></i>
                </span>
            </div>

            <input type="text"
                   id="buscadorPostulados"
                   class="form-control"
                    placeholder="Buscar alumno, empresa, carrera, puesto...">
        </div>
    </div>
</div>
        <h3 class="mb-4" style="color: #001B3D;"><i class="fas fa-user-graduate"></i> Seguimiento de Alumnos Postulados</h3>
        <table class="table table-hover bg-white">

            <thead style="background-color: #001B3D; color: white;">
                <tr class="text-center">
                    <th>Fecha</th>
                    <th>Alumno</th>
                    <th>Carrera</th>
                    <th>Empresa y Puesto</th>
                    <th>Currículum</th>
                    <th>Contacto</th>
                </tr>
            </thead>
            <tbody id="tabla-pendientes-body">
                <?php if(count($postulaciones) > 0): ?>
                    <?php foreach($postulaciones as $p): ?>
                    <tr>
                        <!-- FECHA -->
                        <td class="align-middle text-center">
                            <span class="badge badge-light border px-3 py-2">
                                <i class="fas fa-calendar-alt text-primary mr-1"></i>
                                <?= date("d/m/Y", strtotime($p['fecha_postulacion'])) ?>
                            </span>
                        </td>
                        <!-- ALUMNO -->
                        <td class="align-middle">
                            <strong style="color:#001B3D; font-size:15px;">
                                <?= htmlspecialchars($p['nombre_alumno']) ?>
                            </strong>
                        </td>
                        <!-- CARRERA -->
                        <td class="align-middle">
                            <span style="display:inline-block;padding:6px 14px; background:#f5f5f5; color:#001B3D; border-radius:20px; font-size:13px; font-weight:600;">
                                <i class="fas fa-graduation-cap mr-1"></i>
                                <?= htmlspecialchars($p['carrera_alumno']) ?>
                            </span>
                        </td>
                        <!-- EMPRESA Y PUESTO -->
                        <td class="align-middle">
                            <small class="text-muted d-block mb-1">
                                <i class="fas fa-building mr-1"></i>
                                <strong><?= htmlspecialchars($p['nombre_empresa']) ?></strong>
                            </small>
                            <span style="display:inline-block; padding:6px 14px; background:#f3f4f6; color:#7a5a1d; border-radius:20px; font-size:13px; font-weight:600;">
                                <i class="fas fa-briefcase mr-1"></i>
                                <?= htmlspecialchars($p['puesto']) ?>
                            </span>
                        </td>
                        <!--CV -->
                        <td class="align-middle text-center">
                            <a href="<?= $p['cv_ruta'] ?>"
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
                                    <?= $p['correo_alumno'] ?? $p['correo_egresado'] ?? 'Sin correo' ?>
                                </span>
                            </div>
                            <div>
                                <i class="fas fa-phone-alt text-success mr-2"></i>
                                <span>
                                    <?= $p['telefono_alumno'] ?? $p['telefono_egresado'] ?? $p['telefono'] ?? 'Sin teléfono' ?>
                                </span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="fas fa-info-circle mr-2"></i>
                            Aún no hay alumnos postulados a vacantes
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación Alumnos -->
    <div id="paginacion-admin-pendientes" class="mt-3">
                <?php if ($totalPaginas > 1): ?>
                    <nav>
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?= ($paginaActual <= 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="index.php?action=dashboard_admin&p=<?= $paginaActual - 1 ?>">Anterior</a>
                            </li>
                            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                                <li class="page-item <?= ($i == $paginaActual) ? 'active' : '' ?>">
                                    <a class="page-link" href="index.php?action=dashboard_admin&p=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?= ($paginaActual >= $totalPaginas) ? 'disabled' : '' ?>">
                                <a class="page-link" href="index.php?action=dashboard_admin&p=<?= $paginaActual + 1 ?>">Siguiente</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div> 
</div> 

<!-- --- SCRIPTS --- -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {

    /*=============================================
    FUNCIONES GLOBALES (Se declaran primero)
    =============================================*/

    // Función unificada para procesar (Aprobar o Rechazar)
    function procesarVacanteAjax(id, accion, formulario) {
        $.ajax({
            url: "ajax/procesar-vacante.php",
            method: "POST",
            data: { 
                "id_vacante_admin": id, 
                "accion": accion 
            },
            success: function(respuesta) {
                if(respuesta.trim() === "success") { 
                    Swal.fire({
                        title: '¡Listo!',
                        text: 'La vacante ha sido actualizada.',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    // RECARGA INTELIGENTE
                    
                    $("#paginacion-admin-vacantes .active a")
                    
                    actualizarTablaVacantes(paginaActual, function(filas) {
                        if(filas.trim() === "" && paginaActual > 1) {
                            actualizarTablaVacantes(paginaActual - 1);
                        }
                    }); 
                } else {
                    Swal.fire('Error', 'No se pudo actualizar la vacante.', 'error');
                }
            }
        });
    }

    function actualizarTablaVacantes(pagina) {
        $.ajax({
            url: "ajax/paginacion-logica-vacantes.php",
            method: "POST",
            data: { partida: pagina },
            success: function(respuesta) {
                $("#tabla-vacantes-body").html(respuesta);
                // Si la tabla quedó vacía (excepto mensaje)
                let filas = $("#tabla-vacantes-body tr").length;
                if (filas <= 1) {
                    if (pagina > 1) {
                        paginaActualVacantes = pagina - 1;
                        actualizarTablaVacantes(paginaActualVacantes);
                    }
                }
            }
        });
    }

    function actualizarEstadoPaginacion(contenedor, pagina) {
        pagina = parseInt(pagina);
        // ACTUALIZAR ACTIVE
        $(contenedor + " .page-item").removeClass("active");
        $(contenedor + " .page-link").each(function () {
            let texto = $(this).text().trim();
            if (parseInt(texto) === pagina) {
                $(this).parent().addClass("active");
            }
        });

        // TOTAL DE PÁGINAS
        let totalPaginas = $(contenedor + " .page-item")
            .not(":first")
            .not(":last")
            .length;

        // DEFINIR PARÁMETRO
        let parametro = "pv";
        if(contenedor === "#paginacion-admin-pendientes"){
            parametro = "p";
        }
        if(contenedor === "#paginacion-empresas"){
            parametro = "pe";
        }
        /* NUEVO */
    if(contenedor === "#paginacion-egresados"){
        parametro = "pg";
    }

        // BOTÓN ANTERIOR
        let prev = pagina - 1;
        if(prev < 1){
            prev = 1;
            $(contenedor + " .page-item:first").addClass("disabled");
        } else {
            $(contenedor + " .page-item:first").removeClass("disabled");
        }

        $(contenedor + " .page-item:first a").attr(
            "href",
            "index.php?action=dashboard_admin&" + parametro + "=" + prev
        );

        // BOTÓN SIGUIENTE
        let next = pagina + 1;
        if(next > totalPaginas){
            next = totalPaginas;
            $(contenedor + " .page-item:last").addClass("disabled");
        } else {
            $(contenedor + " .page-item:last").removeClass("disabled");
        }

        $(contenedor + " .page-item:last a").attr(
            "href",
            "index.php?action=dashboard_admin&" + parametro + "=" + next
        );
    }

    /*=============================================
    EVENTOS DE CLIC (BOTONES Y TABLAS)
    =============================================*/

    // Evento para APROBAR
    $(".table").on("click", ".btnAprobar", function(e) {
        e.preventDefault();
        let id = $(this).closest("form").find("input[name='id_vacante_admin']").val();
        Swal.fire({
            title: '¿Aprobar?',
            text: "Se publicará inmediatamente.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, aprobar'
        }).then((result) => {
            if (result.isConfirmed) {
                procesarVacanteAjax(id, "aprobar");
            }
        });
    });

    // Evento para RECHAZAR
    $(".table").on("click", ".btnRechazar", function(e) {
        e.preventDefault();
        let id = $(this).closest("form").find("input[name='id_vacante_admin']").val();
        Swal.fire({
            title: '¿Rechazar?',
            text: "No será visible para los alumnos.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Sí, rechazar'
        }).then((result) => {
            if (result.isConfirmed) {
                procesarVacanteAjax(id, "rechazar");
            }
        });
    });

    // Modal de Descripción
    $(document).on("click", "[data-target='#modalDescripcion']", function() {
        var puesto = $(this).data('puesto');
        var descripcion = $(this).data('desc');
        $("#puestoTitulo").text(puesto);
        $("#descContenido").text(descripcion);
    });

    // Detalles de Empresa
    $(document).on("click", ".btnVerDetalles", function(){
        var nombre = $(this).attr("nombreEmpresa");
        var vacantes = $(this).attr("totalVacantes");
        var postulados = $(this).attr("totalPostulados");
        var idEmpresa = $(this).attr("idEmpresa");

        $("#contenidoDetalleEmpresa").html(`
            <div class="p-3 mb-3 text-center border-bottom" style="background-color: #fdfaf3;">
                <p class="mb-0" style="font-size: 1.15rem; color: #001B3D;">
                    La empresa <span style="color: #B1893F; font-weight: bold;">${nombre}</span> 
                    tiene <span class="badge badge-pill badge-primary">${vacantes}</span> vacantes registradas
                    y <span class="badge badge-pill badge-info">${postulados}</span> alumnos interesados.
                </p>
            </div>
            <div class="text-center my-4" id="loadingDetalle">
                <i class="fas fa-circle-notch fa-spin fa-2x" style="color: #001B3D;"></i>
                <p class="text-muted mt-2">Cargando datos de contacto...</p>
            </div>
        `);

        var datos = new FormData();
        datos.append("idEmpresa", idEmpresa);

        $.ajax({
            url: "ajax/empresas.php",
            method: "POST",
            data: datos,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function(respuesta){
                $("#loadingDetalle").remove();
                var htmlContacto = `
                    <div class="container-fluid">
                        <div class="row text-left">
                            <div class="col-md-6 mb-3">
                                <h6 class="text-uppercase font-weight-bold small" style="color: #B1893F;">Contacto Directo</h6>
                                <div class="pl-2 border-left" style="border-left: 3px solid #001B3D !important;">
                                    <p class="mb-1"><strong><i class="fas fa-envelope mr-2"></i></strong> ${respuesta["correo_empresa"]}</p>
                                    <p class="mb-1"><strong><i class="fas fa-phone mr-2"></i></strong> ${respuesta["telefono"]}</p>
                                    <p class="mb-0"><strong><i class="fas fa-file-invoice mr-2"></i></strong> RFC: 
                                        <a href="${respuesta["rfc"]}" target="_blank" class="badge badge-warning text-dark"> Ver Documento </a>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6 class="text-uppercase font-weight-bold small" style="color: #B1893F;">Sobre la Empresa</h6>
                                <p class="small text-muted" style="line-height: 1.4;">${respuesta["acerca_empresa"] || "No hay descripción disponible."}</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light mt-3">
                        <button type="button" class="btn btn-secondary shadow-sm" data-dismiss="modal">Cerrar</button>
                    </div>
                `;                    
                $("#contenidoDetalleEmpresa").append(htmlContacto);
            }
        });
    });

    /*=============================================
    PAGINACIONES AJAX
    =============================================*/

    // 1. Paginación AJAX Vacantes
    $("#paginacion-admin-vacantes").on("click", ".page-link", function(e) {
        e.preventDefault();
        var url = $(this).attr("href");
        if (!url || url === "#" || $(this).parent().hasClass("disabled")) return;
        var urlObj = new URL(url, window.location.origin);
        var pagina = urlObj.searchParams.get("pv");
        $.ajax({
            url: "ajax/paginacion-logica-vacantes.php",
            method: "POST",
            data: { "partida": pagina },
            beforeSend: function() { $("#tabla-vacantes-body").css("opacity", "0.5"); },
            success: function(respuesta) {
                $("#tabla-vacantes-body").html(respuesta).css("opacity", "1");
                window.history.pushState({}, '', url);
                actualizarEstadoPaginacion("#paginacion-admin-vacantes", pagina);
            }
        });
    });

    // 2. Paginación AJAX Alumnos
    $("#paginacion-admin-pendientes").on("click", ".page-link", function(e) {
        e.preventDefault();
        var url = $(this).attr("href");
        if (!url || url === "#" || $(this).parent().hasClass("disabled")) return;
        var urlObj = new URL(url, window.location.origin);  
        var pagina = parseInt(urlObj.searchParams.get("p")) || 1;
        $.ajax({
            url: "ajax/postulaciones.php",
            method: "POST",
            data: { "partida": pagina },
            beforeSend: function() { $("#tabla-pendientes-body").css("opacity", "0.5"); },
            success: function(respuesta) {
                $("#tabla-pendientes-body").html(respuesta).css("opacity", "1");
                window.history.pushState({}, '', url);
                actualizarEstadoPaginacion("#paginacion-admin-pendientes", pagina);
            }
        });
    });    

    // 3. Paginación AJAX Empresas
    $("#paginacion-empresas").on("click", ".page-link", function(e){
        e.preventDefault();
        var url = $(this).attr("href");
        if(!url || url === "#" || $(this).parent().hasClass("disabled")) return;
        var urlObj = new URL(url, window.location.origin);
        var pagina = parseInt(urlObj.searchParams.get("pe")) || 1;
        $.ajax({
            url: "ajax/paginacion-empresas.php",
            method: "POST",
            data: { partida: pagina },
            beforeSend: function(){ $("#tabla-empresas-body").css("opacity","0.5"); },
            success: function(respuesta){
                $("#tabla-empresas-body").html(respuesta).css("opacity","1");
                actualizarEstadoPaginacion("#paginacion-empresas", pagina);
            }
        });
    });

/*=============================================
PAGINACIÓN AJAX EGRESADOS
=============================================*/
    $("#paginacion-egresados").on("click", ".page-link", function(e){
        e.preventDefault();
        var url = $(this).attr("href");
        if(!url || url === "#" || $(this).parent().hasClass("disabled")){
            return;
        }
        var urlObj = new URL(url, window.location.origin);
        var pagina = parseInt(urlObj.searchParams.get("pg")) || 1;
        $.ajax({
            url: "ajax/paginacion-egresados.php",
            method: "POST",
            data: { partida: pagina },
            beforeSend: function(){
                $("#tabla-validacion-body").css("opacity", "0.5");
            },
            success: function(respuesta){
                $("#tabla-validacion-body").html(respuesta).css("opacity", "1");
                actualizarEstadoPaginacion("#paginacion-egresados",pagina);
            }
        });
    });
});    
/*=============================================
APROBAR ALUMNO
=============================================*/
$(document).on("click", ".btnAprobarAlumno", function(){
    let idAlumno = $(this)
        .closest("form")
        .find('input[name="id_egresado_admin"]')
        .val();
    Swal.fire({
        title: '¿Aprobar alumno?',
        text: 'Se enviarán credenciales al correo.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, aprobar'
    }).then((result)=>{
        if(result.isConfirmed){
            let datos = new FormData();
            datos.append("idAlumno", idAlumno);
            datos.append("accion", "aprobar");
            $.ajax({

                url: "ajax/alumnos.php",
                method: "POST",
                data: datos,
                cache: false,
                contentType: false,
                processData: false,

                success:function(respuesta){
                    console.log(respuesta);
                    if(respuesta.trim() == "success"){
                        Swal.fire({
                            icon:'success',
                            title:'Alumno aprobado',
                            timer:1500,
                            showConfirmButton:false
                        });
                        setTimeout(()=>{
                            location.reload();
                        },1500);
                    }else{
                        Swal.fire(
                            'Error',
                            respuesta,
                            'error'
                        );
                    }
                }
            });
        }
    });
});

/*=============================================
RECHAZAR ALUMNO
=============================================*/
$(document).on("click", ".btnRechazarAlumno", function(){
    let idAlumno = $(this)
        .closest("form")
        .find('input[name="id_egresado_admin"]')
        .val();
    Swal.fire({
        title: '¿Rechazar alumno?',
        text: 'El alumno será rechazado',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, rechazar'
    }).then((result)=>{
        if(result.isConfirmed){
            let datos = new FormData();
            datos.append("idAlumno", idAlumno);
            datos.append("accion", "rechazar");
            $.ajax({

                url: "ajax/alumnos.php",
                method: "POST",
                data: datos,
                cache: false,
                contentType: false,
                processData: false,
                success:function(respuesta){
                    console.log(respuesta);
                    if(respuesta.trim() == "success"){
                        Swal.fire({
                            icon:'success',
                            title:'Alumno rechazado',
                            timer:1500,
                            showConfirmButton:false
                        });
                        setTimeout(()=>{
                            location.reload();
                        },1500);
                    }else{

                        Swal.fire(
                            'Error',
                            respuesta,
                            'error'
                        );
                    }
                }
            });
        }
    });
});
/*=============================================
BUSCADOR EGRESADOS
=============================================*/
$("#buscadorEgresados").on("keyup", function() {

    let valor = $(this).val().toLowerCase();

    $("#tabla-validacion-body tr").filter(function() {

        $(this).toggle(
            $(this).text().toLowerCase().indexOf(valor) > -1
        );

    });

});
/*=============================================
BUSCADOR POSTULADOS
=============================================*/
$("#buscadorPostulados").on("keyup", function () {

    let valor = $(this).val().toLowerCase();

    $("#tabla-pendientes-body tr").filter(function () {

        $(this).toggle(
            $(this).text().toLowerCase().indexOf(valor) > -1
        );

    });

});
/*=============================================
BUSCADOR VACANTES
=============================================*/
$("#buscadorVacantes").on("keyup", function () {

    let valor = $(this).val().toLowerCase();

    $("#tabla-vacantes-body tr").filter(function () {

        $(this).toggle(
            $(this).text().toLowerCase().indexOf(valor) > -1
        );

    });

});
/*=============================================
BUSCADOR EMPRESAS
=============================================*/
$("#buscadorEmpresas").on("keyup", function () {

    let valor = $(this).val().toLowerCase();

    $("#tabla-empresas-body tr").filter(function () {

        $(this).toggle(
            $(this).text().toLowerCase().indexOf(valor) > -1
        );

    });

});
</script>