<?php
$ingreso = new OficialReu();
$oficial = new OficialReu();
$registro = new OficialReu();
//$postulacion -> ctrRegistroPostulacion();
?>
<div class="site-section" style="min-height: 80vh;">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-12">
                <div class="p-4 p-md-5 bg-white shadow-sm" style="border-radius: 15px; border: 1px solid #eee;">
                    <h2 class="section-title-underline mb-5">
                        <span>BOLSA DE TRABAJO - EGRESADOS</span>
                    </h2>
                    <p style="text-align: justify; font-size: 18px; color: #444; line-height: 1.6;">
                         La Universidad UNIREU busca mantener un vínculo constante con sus egresados y las empresas, con el objetivo de fomentar la inserción laboral y generar oportunidades de empleo de calidad.
                    </p>
                    <p style="text-align: justify; font-size: 18px; color: #000;"><strong>Requisitos para Egresados:</strong></p>
                    <ul class="ul-check primary list-unstyled" style="text-align: justify; font-size: 18px; color: #444;">
                        <li class="mb-2">Ser egresado de cualquier licenciatura de la UNIREU.</li>
                        <li class="mb-2">Contar con un Currículum Vitae (CV) actualizado en formato PDF.</li>
                        <li class="mb-2">Estar pendiente de las vacantes publicadas en este portal.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="p-4 p-md-5 bg-white shadow-sm mb-5" style="border-radius: 15px; border: 1px solid #eee;">
                    <div class="row">
                        <div class="col-lg-4 col-md-5 mb-4">
                            <div class="course-1-item mb-4" style="border: 1px solid #e1e1e1; border-radius: 8px; overflow: hidden; background: #fff;">
                                <div style="background-color: #001B3D; padding: 15px; text-align: center;">
                                    <h2 style="color: #fff; margin: 0; font-size: 22px;">¿Eres Empresa?</h2>
                                </div>
                                <div class="course-1-content pb-4 text-center" style="padding: 20px; display: flex; flex-direction: column; align-items: center;">
                                    <p class="desc mb-2" style="font-size: 16px; color: #333; line-height: 1.4;">
                                        Las empresas interesadas en publicar sus vacantes pueden enviar el perfil completo del puesto al siguiente correo electrónico:<br>
                                        
                                        <a href="mailto:bolsa.de.trabajo@reus.edu.mx" style="color: #B1893F; font-weight: bold; text-decoration: none;">
                                            bolsa.de.trabajo@reus.edu.mx
                                        </a>
                                        
                                        <br><br>
                                        <span style="display: block; margin-bottom: 15px;">¡Publica tus vacantes con nosotros y conecta con talento calificado!</span>
                                    </p>

                                    <div style="width: 100%;">
                                        <button type="button" class="btn btn-primary px-4" data-toggle="modal" data-target="#modalEmpresa" style="background-color: #f5a425; border: none; width: 80%; font-weight: bold;">
                                            Registrar Vacantes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        

                       <?php $vacantes_activas = $oficial->ctrMostrarVacantesAprobadas(); ?>
                        <div class="col-lg-8 col-md-7">
                            <h3 class="text-black mb-4" style="border-bottom: 2px solid #f5a425; display: inline-block;">Vacantes Disponibles</h3>
                            <div style="max-height: 600px; overflow-y: auto; overflow-x: hidden; padding-right: 15px;">
                                
                                <?php if(!empty($vacantes_activas) && is_array($vacantes_activas) && count($vacantes_activas) > 0): ?>

                                    <?php foreach($vacantes_activas as $v): ?>
                                       <div class="p-4 mb-4 bg-white border shadow-sm" style="border-radius: 10px;">
                                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
                                                <h5 class="text-dark mb-2 mb-md-0" style="font-weight: bold;">
                                                    <?= htmlspecialchars($v['puesto']) ?>
                                                </h5>
                                                <span class="badge badge-primary px-3 py-2" style="background-color: #B1893F; white-space: normal; text-align: left; max-width: fit-content;">
                                                    <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($v['ubicacion']) ?>
                                                </span>
                                            </div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 flex-column"><strong>Empresa:</strong> <?= htmlspecialchars($v['nombre_empresa']) ?></div>
                                                <div class="col-6 col-md-6 text-md-right text-success"><strong>Sueldo Mensual:</strong> $<?= htmlspecialchars($v['sueldo']) ?></div>
                                            </div>
                                            <div class="d-flex justify-content-between justify-content-md-start mt-3">
                                                <button type="button" class="btn btn-link p-0 mr-3" style="color: #B1893F; font-weight: bold;" data-toggle="modal" data-target="#modalVacante<?= $v['id_vacante'] ?>">Leer más</button>                                              
                                                <button type="button" class="btn btn-primary px-4" style="background-color: #001B3D; border: none;" data-toggle="modal" data-target="#modalPostulacion<?= $v['id_vacante'] ?>">Postularme</button>
                                            </div>
                                        </div>

                                        <div class="modal fade" id="modalVacante<?= $v['id_vacante'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content" style="border-radius: 15px;">
                                                    <div class="modal-header" style="background-color: #001B3D; color: white;">
                                                        <h5 class="modal-title"><?= htmlspecialchars($v['puesto']) ?></h5>
                                                        <button type="button" class="close" data-dismiss="modal" style="color: white;">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p><strong>Tipo:</strong> <?= htmlspecialchars($v['tipo_empleo']) ?></p>
                                                        <p><strong>Sueldo:</strong> $<?= htmlspecialchars($v['sueldo']) ?></p>
                                                        <p><strong>Ubicación:</strong> <?= htmlspecialchars($v['ubicacion']) ?></p>
                                                        <hr>
                                                        <div class="descripcion-empresa">
                                                            <p><strong>Acerca de la empresa:</strong></p>
                                                            <p><?= htmlspecialchars($v['acerca_empresa'] ?? "") ?></p>
                                                        </div>
                                                        <hr>
                                                        <p><strong>Descripción:</strong></p> <?= nl2br(htmlspecialchars($v['descripcion'])) ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal fade" id="modalPostulacion<?= $v['id_vacante'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content" style="border-radius: 15px;">
                                                    
                                                    <div class="modal-header" style="background-color: #B1893F; color: white;">
                                                        <h5 class="modal-title">Postulación: <?= htmlspecialchars($v['puesto']) ?></h5>
                                                        <button type="button" class="close" data-dismiss="modal" style="color: white;">&times;</button>
                                                    </div>

                                                    <?php if(isset($_SESSION["validarSesion"]) && $_SESSION["validarSesion"] == "ok"): ?>
                                                        
                                                        <form action="index.php?action=bolsa_trabajo" method="POST">
                                                            <div class="modal-body p-4 text-center">
                                                                <input type="hidden" name="id_vacante" value="<?= $v['id_vacante'] ?>">
                                                                <div style="font-size: 50px; color: #B1893F; margin-bottom: 15px;">
                                                                    <i class="fas fa-briefcase"></i>
                                                                </div>
                                                                <h4 style="color: #001B3D; font-weight: bold; margin-bottom: 10px;">¿Deseas postularte?</h4>
                                                                <p class="text-muted" style="font-size: 14px;">
                                                                    Hola <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong>, se enviará tu perfil y el CV que ya tienes registrado en la REU.
                                                                </p>
                                                                <div style="background-color: #fcf8f2; padding: 12px; border-radius: 8px; border: 1px solid #B1893F; margin-top: 20px;">
                                                                    <strong style="color: #001B3D;"><?= htmlspecialchars($v['puesto']) ?></strong>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer" style="border-top: none; padding: 0 24px 24px 24px;">
                                                                <div class="row w-100 m-0">
                                                                    <div class="col-6 p-1"><button type="button" class="btn btn-light" data-dismiss="modal" style="width: 100%;">CANCELAR</button></div>
                                                                    <div class="col-6 p-1"><button type="submit" class="btn btn-primary" style="background-color: #001B3D; border: none; width: 100%;">SÍ, POSTULARME</button></div>
                                                                </div>
                                                            </div>
                                                        </form>

                                                    <?php else: ?>

                                                        <form action="index.php?action=bolsa_trabajo" method="POST" enctype="multipart/form-data">
                                                            <div class="modal-body p-4">
                                                                <input type="hidden" name="id_vacante" value="<?= $v['id_vacante'] ?>">

                                                                <div style="background-color: #fcf8f2; padding: 12px; border-radius: 8px; border: 1px solid #B1893F; margin-bottom: 20px; text-align: center;">
                                                                    <label style="margin-bottom: 0;"><strong>¡Registra tus datos por primera vez!</strong></label>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label><strong>Nombre completo</strong></label>
                                                                    <input type="text" name="nombre_alumno" class="form-control" placeholder="Ingresa tu nombre y apellidos" required>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label><strong>Plantel de egreso</strong></label>
                                                                    <select name="plantel_alumno" class="form-control">
                                                                        <option value="EXTERNO" selected>Selecciona tu plantel...</option>
                                                                        <option value="PINOTEPA NACIONAL">PINOTEPA NACIONAL</option>
                                                                        <option value="PUERTO ESCONDIDO">PUERTO ESCONDIDO</option>
                                                                        <option value="POCHUTLA">POCHUTLA</option>
                                                                        <option value="LOMA BONITA">LOMA BONITA</option>
                                                                        <option value="HUATULCO">HUATULCO</option>
                                                                        <option value="MIAHUATLÁN">MIAHUATLÁN</option>
                                                                        <option value="TLAXIACO">TLAXIACO</option>
                                                                        <option value="OAXACA DE JUÁREZ">OAXACA DE JUÁREZ</option>
                                                                    </select>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label><strong>Carrera</strong></label>
                                                                    <select name="carrera_alumno" class="form-control" required>
                                                                        <option value="" disabled selected>Selecciona carrera...</option>
                                                                        <option value="ADMINISTRACIÓN">ADMINISTRACIÓN</option>
                                                                        <option value="ARQUITECTURA">ARQUITECTURA</option>
                                                                        <option value="CIENCIAS DE LA COMUNICACIÓN">CIENCIAS DE LA COMUNICACIÓN</option>
                                                                        <option value="CONTADURIA">CONTADURIA</option>
                                                                        <option value="CRIMINOLOGÍA Y CRIMINALÍSTICA">CRIMINOLOGÍA Y CRIMINALÍSTICA</option>
                                                                        <option value="CULTURA FISICA Y DEPORTES">CULTURA FISICA Y DEPORTES</option>
                                                                        <option value="DERECHO">DERECHO</option>
                                                                        <option value="DISEÑO GRAFICO">DISEÑO GRAFICO</option>
                                                                        <option value="GASTRONOMÍA">GASTRONOMÍA</option>
                                                                        <option value="INGENIERIA EN SISTEMAS COMPUTACIONALES">INGENIERIA EN SISTEMAS COMPUTACIONALES</option>
                                                                        <option value="LENGUAJE INGLESA">LENGUAJE INGLESA</option>
                                                                        <option value="PEDAGOGÍA">PEDAGOGÍA</option>
                                                                        <option value="PSICOLOGÍA">PSICOLOGÍA</option>
                                                                        <option value="SEGURIDAD PUBLICA">SEGURIDAD PUBLICA</option>
                                                                    </select>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-md-6 col-12 form-group">
                                                                        <label><strong>Generación</strong></label>
                                                                        <input type="text" name="generacion_alumno" class="form-control" placeholder="Ej. 2021-2024">
                                                                    </div>
                                                                    <div class="col-md-6 col-12 form-group">
                                                                        <label><strong>Teléfono</strong></label>
                                                                        <input type="tel" name="telefono_alumno" class="form-control" placeholder="10 dígitos" required>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label><strong>Correo electrónico</strong></label>
                                                                    <input type="email" name="correo_alumno" class="form-control" placeholder="ejemplo@correo.com" required>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label><strong>Adjuntar CV (Formato PDF)</strong></label>
                                                                    <input type="file" name="cv_egresado" class="form-control-file" accept="application/pdf" required>
                                                                </div>
                                                            </div>

                                                            <div class="modal-footer" style="border-top: none;">
                                                                <button type="submit" class="btn btn-primary" style="background-color: #001B3D; border: none; width: 100%; height: 50px; font-weight: bold; border-radius: 10px;">
                                                                    ENVIAR MI PERFIL POR PRIMERA VEZ
                                                                </button>
                                                            </div>
                                                        </form>

                                                    <?php endif; ?>

                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                <?php else: ?>
                                    <div class="alert alert-info">No hay vacantes disponibles en este momento.</div>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEmpresa" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" style="border-radius: 10px; overflow: hidden;">
      <div class="modal-header" style="background-color: #07092b; color: #fff;">
        <h5 class="modal-title">Publicar Nueva Empresa</h5>
        <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
      </div>

      <form action="index.php?action=bolsa_trabajo" method="POST" enctype="multipart/form-data">
        <div class="modal-body p-4">
          <div class="row">
            <div class="col-12 col-md-6 form-group">
              <label><strong>Nombre de la empresa</strong></label>
              <input type="text" name="nombre_empresa" class="form-control" required>
            </div>

            <div class="col-12 col-md-6 form-group">
                <label><strong>Constancia de RFC (Archivo PDF)</strong></label>
                <input type="file" name="rfc" class="form-control" accept=".pdf" required>
                <small class="text-muted">Formatos permitidos: PDF.</small>
            </div>

            <div class="col-12 col-md-6 form-group">
              <label><strong>Puesto</strong></label>
              <input type="text" name="puesto" class="form-control" required>
            </div>

            <div class="col-12 col-md-6 form-group">
              <label><strong>Sueldo Mensual</strong></label>
              <input type="text" name="sueldo" class="form-control" placeholder="$ 0.00" required>
            </div>

            <div class="col-12 col-md-6 form-group">
              <label><strong>Ubicación Exacta</strong></label>
              <input type="text" name="ubicacion" class="form-control" placeholder="Calle, Número, Col., CP, Ciudad" required>
            </div>

            <div class="col-12 col-md-6 form-group">
              <label><strong>Tipo de Empleo</strong></label>
              <select name="tipo_empleo" class="form-control">
                <option value="Tiempo Completo">Tiempo Completo</option>
                <option value="Medio Tiempo">Medio Tiempo</option>
              </select>
            </div>

            <div class="col-12 col-md-6 form-group">
              <label><strong>Teléfono Fijo / Oficina</strong></label>
              <input type="tel" name="telefono" class="form-control" placeholder="(Lada) Número de oficina" required>
            </div>

            <div class="col-12 col-md-6 form-group">
              <label><strong>Correo Empresarial</strong></label>
              <input type="email" name="correo_empresa" class="form-control" placeholder="empresa.reclutadora@gmail.com" required>
            </div>

            <div class="col-12 form-group">
              <label><strong>Acerca de la empresa</strong></label>
              <input type="text" name="acerca_empresa" class="form-control" required>
            </div>

            <div class="col-12 form-group">
              <label><strong>Descripción/Requerimientos</strong></label>
              <textarea name="descripcion" cols="30" rows="5" class="form-control" required></textarea>
            </div>

            <div class="col-12 col-md-6 form-group">
              <label><strong>Verificación: ¿Cuánto es 5 + 4?</strong></label>
              <input type="number" name="captcha_manual" class="form-control" placeholder="Resultado" required>
            </div>

            <div class="col-12 col-md-6 d-flex align-items-center mb-3">
              <div class="form-check mt-md-4">
                <input class="form-check-input" type="checkbox" id="confirmo" required>
                <label class="form-check-label" for="confirmo">
                  <small>Confirmo que esta vacante es real y no solicita pagos.</small>
                </label>
              </div>
            </div>
          </div>
          <div style="display:none;">
            <input type="text" name="robot_check" value="">
          </div>
        </div>

        <div class="modal-footer" style="background-color: #f8f9fa;">
          <button type="submit" class="btn btn-primary btn-block d-md-inline-block w-md-auto" style="background-color: #001B3D; border-color: #001B3D; padding: 10px 30px;">
            REGISTRAR VACANTE
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
                                                            
<?php
/*=============================================
1. REGISTRO DE NUEVA VACANTE (EMPRESA)
=============================================*/
if (isset($_POST["puesto"]) && !isset($_POST["nombre_alumno"])) {
    $registro -> ctrRegistroNuevaVacante(); 
}

/*=============================================
2. REGISTRO DE POSTULACIÓN (ALUMNO)
=============================================*/
if (isset($_POST["id_vacante"]) && (isset($_POST["correo_alumno"]) || isset($_SESSION["validarSesion"]))) {
    $oficial -> ctrRegistroPostulacion();
}
?>