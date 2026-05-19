<?php

require_once "conexion.php"; 

class Datos extends Conexion{

  /*public function registrarmensajeModel($datosModel){

    $stmt = Conexion::conectar()->prepare("INSERT INTO comentarios (idalumnos, nombre, email, telefono, plantel, licenciatura, comentario, mensaje_de_respuesta, fecha, notificacion, notificacion_alumno, fechares) VALUES(:idalumnos, :nombre, :email, :telefono, :plantel, :licenciatura, :mensaje, :msnres, :fecha, :notificacion, :notificacion_alumno, :fechares)");
    $stmt->bindParam(":nombre", $datosModel["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":idalumnos", $datosModel["idalumnos"], PDO::PARAM_STR);
    $stmt->bindParam(":email", $datosModel["email"], PDO::PARAM_STR);
    $stmt->bindParam(":telefono", $datosModel["telefono"], PDO::PARAM_INT);
    $stmt->bindParam(":plantel", $datosModel["plantel"], PDO::PARAM_INT);
    $stmt->bindParam(":licenciatura", $datosModel["licenciatura"], PDO::PARAM_STR);
    $stmt->bindParam(":mensaje", $datosModel["mensaje"], PDO::PARAM_STR);
    $stmt->bindParam(":msnres", $datosModel["msnres"], PDO::PARAM_STR);
    $stmt->bindParam(":fecha", $datosModel["fecha"], PDO::PARAM_STR);
    $stmt->bindParam(":notificacion", $datosModel["notificacion"], PDO::PARAM_STR);
    $stmt->bindParam(":notificacion_alumno", $datosModel["notificacion_alumno"], PDO::PARAM_STR);
    $stmt->bindParam(":fechares", $datosModel["fechares"], PDO::PARAM_STR);
    if ($stmt->execute()) {
      return "success";
      }
    else {
      return "error";
    }
    $stmt->close();
  }*/
  
  static public function registrarmensajeModel($datosModel){

    $stmt = Conexion::conectar()->prepare("INSERT INTO comentarios (idalumnos, nombre, apellidos, email, telefono, plantel, licenciatura, comentario, mensaje_de_respuesta, fechares) VALUES(:idalumnos, :nombre, :ape, :email, :telefono, :plantel, :licenciatura, :mensaje, :msnres, :msnres)");
    $stmt->bindParam(":nombre", $datosModel["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":idalumnos", $datosModel["idalumnos"], PDO::PARAM_STR);
    $stmt->bindParam(":email", $datosModel["email"], PDO::PARAM_STR);
    $stmt->bindParam(":telefono", $datosModel["telefono"], PDO::PARAM_INT);
    $stmt->bindParam(":plantel", $datosModel["plantel"], PDO::PARAM_STR);
    $stmt->bindParam(":licenciatura", $datosModel["licenciatura"], PDO::PARAM_STR);
    $stmt->bindParam(":mensaje", $datosModel["mensaje"], PDO::PARAM_STR);
    $stmt->bindParam(":msnres", $datosModel["msnres"], PDO::PARAM_STR);
    $stmt->bindParam(":ape", $datosModel["ape"], PDO::PARAM_STR);
    if ($stmt->execute()) {
      return "success";
      }
    else {
      return "error";
    }
    $stmt->close();
  }
  
  static public function registrarmensajeBachilleratoModel($datosModel){

    $stmt = Conexion::conectar()->prepare("INSERT INTO contactobachillerato (id, nombre, correo, telefono, asunto, mensaje,fecha ,mensajeres ,fechasres ) VALUES(:id, :nombre, :email, :telefono, :asunto, :mensaje, :msnres, :fecha, :fechares)");
    $stmt->bindParam(":nombre", $datosModel["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":id", $datosModel["id"], PDO::PARAM_STR);
    $stmt->bindParam(":email", $datosModel["email"], PDO::PARAM_STR);
    $stmt->bindParam(":telefono", $datosModel["telefono"], PDO::PARAM_STR);
    $stmt->bindParam(":asunto", $datosModel["asunto"], PDO::PARAM_STR);
   // $stmt->bindParam(":licenciatura", $datosModel["licenciatura"], PDO::PARAM_STR);
    $stmt->bindParam(":mensaje", $datosModel["mensaje"], PDO::PARAM_STR);
    $stmt->bindParam(":msnres", $datosModel["msnres"], PDO::PARAM_STR);
    $stmt->bindParam(":fecha", $datosModel["fecha"], PDO::PARAM_STR);
  //  $stmt->bindParam(":notificacion", $datosModel["notificacion"], PDO::PARAM_STR);
   // $stmt->bindParam(":notificacion_alumno", $datosModel["notificacion_alumno"], PDO::PARAM_STR);
    $stmt->bindParam(":fechares", $datosModel["fechares"], PDO::PARAM_STR);
    if ($stmt->execute()) {
      return "success";
      }
    else {
      return "error";
    }
    $stmt->close();
  }

  public function registroVacantesModel($datosModel){

    $stmt = Conexion::conectar()->prepare("INSERT INTO vacantes (nombre, correo, telefono, residencia, archivo) VALUES(:nombre, :email, :telefono, :residencia, :nombre_archivo)");
    $stmt->bindParam(":nombre", $datosModel["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":residencia", $datosModel["residencia"], PDO::PARAM_STR);
    $stmt->bindParam(":email", $datosModel["email"], PDO::PARAM_STR);
    $stmt->bindParam(":telefono", $datosModel["telefono"], PDO::PARAM_STR);
    $stmt->bindParam(":nombre_archivo", $datosModel["nombre_archivo"], PDO::PARAM_STR);
   
    if ($stmt->execute()) {
      return "success";
      }
    else {
      return "error";
    }
    $stmt->close();
  }

  /*public function registrasuscripcionModel($datosModel){

    $stmt = Conexion::conectar()->prepare("INSERT INTO boletin (correo) VALUES(:email)");
    $stmt->bindParam(":email", $datosModel["email"], PDO::PARAM_STR);
    if ($stmt->execute()) {
      return "success";
      }
    else {
      return "error";
    }
    $stmt->close();
  } */
  
  static public function registrasuscripcionModel($datosModel){

    $stmt = Conexion::conectar()->prepare("INSERT INTO boletin (nombre, correo) VALUES(:nombre, :email)");
    $stmt->bindParam(":email", $datosModel["email"], PDO::PARAM_STR);
    $stmt->bindParam(":nombre", $datosModel["nombre"], PDO::PARAM_STR);
    if ($stmt->execute()) {
      return "success";
      }
    else {
      return "error";
    }
    $stmt->close();
  }
  
  static public function registroAdmisionesmodel($datosModel){

    $stmt = Conexion::conectar()->prepare("INSERT INTO aspirantes (folio, nombre, apellidos, fnacimiento, sexo, correo, telefono, plantel, licenciatura, direccion, estado, municipio, colonia, fuente, estatus) VALUES(:folio, :nombre, :ape, :nacimiento, :sexo, :email, :telefono, :plantel, :licenciatura, :direccion, :estado, :municipio, :colonia, :fuente, :estatus)");

    $stmt->bindParam(":folio", $datosModel["folio"], PDO::PARAM_STR);
    $stmt->bindParam(":nombre", $datosModel["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":nacimiento", $datosModel["nacimiento"], PDO::PARAM_STR);
    $stmt->bindParam(":email", $datosModel["email"], PDO::PARAM_STR);
    $stmt->bindParam(":telefono", $datosModel["telefono"], PDO::PARAM_INT);
    $stmt->bindParam(":plantel", $datosModel["plantel"], PDO::PARAM_INT);
    $stmt->bindParam(":licenciatura", $datosModel["licenciatura"], PDO::PARAM_INT);
    $stmt->bindParam(":sexo", $datosModel["sexo"], PDO::PARAM_STR);
    $stmt->bindParam(":direccion", $datosModel["direccion"], PDO::PARAM_STR);
    $stmt->bindParam(":estado", $datosModel["estado"], PDO::PARAM_STR);
    $stmt->bindParam(":municipio", $datosModel["municipio"], PDO::PARAM_STR);
    $stmt->bindParam(":colonia", $datosModel["colonia"], PDO::PARAM_STR);
    $stmt->bindParam(":fuente", $datosModel["fuente"], PDO::PARAM_STR);
    $stmt->bindParam(":estatus", $datosModel["estatus"], PDO::PARAM_STR);
    $stmt->bindParam(":ape", $datosModel["ape"], PDO::PARAM_STR);
    if ($stmt->execute()) {
      return "success";
      }
    else {
      return "error";
    }
    $stmt->close();
  }

  static public function consultanombreplantel($dato){
    $stmt = Conexion::conectar()->prepare("SELECT * FROM plantel  WHERE idplantel = :plantel");      
    $stmt->bindParam(":plantel", $dato["plantel"], PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetch();
    $stmt->close();
  }

  static public function ConsultaCorreoModel($dato){
    $stmt = Conexion::conectar()->prepare("SELECT * FROM boletin WHERE correo = :correo");      
    $stmt->bindParam(":correo", $dato["email"], PDO::PARAM_STR);
    $stmt->execute();
    return $fila = $stmt->rowCount();
    $stmt->close();
  }
 

  public function registraradmisionesModel($datosModel){

    $stmt = Conexion::conectar()->prepare("INSERT INTO registro_alumno_admisiones (folio, nombre, direccion, telefono, escuela, correo, plantel, licenciatura) VALUES(:id, :nombre, :direccion, :telefono, :escuela,:correo, :plantel, :licenciatura)");
    $stmt->bindParam(":id", $datosModel["folio"], PDO::PARAM_INT);
    $stmt->bindParam(":nombre", $datosModel["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":direccion", $datosModel["direccion"], PDO::PARAM_STR);
    $stmt->bindParam(":telefono", $datosModel["telefono"], PDO::PARAM_STR);
    $stmt->bindParam(":escuela", $datosModel["escuela"], PDO::PARAM_STR);
    $stmt->bindParam(":correo", $datosModel["email"], PDO::PARAM_STR);
    $stmt->bindParam(":plantel", $datosModel["plantel"], PDO::PARAM_INT);
    $stmt->bindParam(":licenciatura", $datosModel["licenciatura"], PDO::PARAM_STR);
    if ($stmt->execute()) {
      return "success";
      }
    else {
      return "error";
    }
    $stmt->close();

  }

static public function resultadoTest($datosModel){

    $stmt = Conexion::conectar()->prepare("INSERT INTO test 
    (nombre, correo, telefono, procedencia, totalArea1, totalArea2, totalArea3, totalArea4) 
    VALUES (:nombre, :correo, :telefono, :procedencia, :area1, :area2, :area3, :area4)");

    $stmt->bindParam(":nombre", $datosModel["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":correo", $datosModel["correo"], PDO::PARAM_STR);
    $stmt->bindParam(":telefono", $datosModel["telefono"], PDO::PARAM_STR);
    $stmt->bindParam(":procedencia", $datosModel["procedencia"], PDO::PARAM_STR);
    $stmt->bindParam(":area1", $datosModel["cantidadArea1"], PDO::PARAM_INT);
    $stmt->bindParam(":area2", $datosModel["cantidadArea2"], PDO::PARAM_INT);
    $stmt->bindParam(":area3", $datosModel["cantidadArea3"], PDO::PARAM_INT);
    $stmt->bindParam(":area4", $datosModel["cantidadArea4"], PDO::PARAM_INT);

    if(!$stmt->execute()){
    print_r($stmt->errorInfo());
    exit();
}else{
    return "success";
}
    
    

}
  
  public function datosAlumno($dato){
    $stmt = Conexion::conectar()->prepare("SELECT * FROM inscritos  WHERE noControl = :control");      
    //$stmt->bindParam(":plantel", $dato["plantel"], PDO::PARAM_INT);
    $stmt->bindParam(":control", $dato["control"], PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch();
    $stmt->close();
  }
////////////////////////////////////////
  public function complementoAlumno($dato){
    $stmt = Conexion::conectar()->prepare("SELECT * FROM tutoralumnos  WHERE noControl = :control ");      
   // $stmt->bindParam(":plantel", $dato["plantel"], PDO::PARAM_INT);
    $stmt->bindParam(":control", $dato["control"], PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch();
    $stmt->close();
  }
/////////////////////////////////////
  public function TutorAlumno($datosModel){

    $stmt = Conexion::conectar()->prepare("INSERT INTO datos_tutor_alumno (noControl, nombre, parentesco, ocupacion, domicilio, correo, tel_cel, tel_casa, te_trab, localidad, estado) VALUES(:noControl, :nombre, :parentesco, :ocupacion, :domicilio, :correo, :tel_cel, :tel_casa, :te_trab, :localidad, :estado)");

    $stmt->bindParam(":noControl", $datosModel["noControl"], PDO::PARAM_INT);
    $stmt->bindParam(":nombre", $datosModel["tutor"], PDO::PARAM_STR);
    $stmt->bindParam(":parentesco", $datosModel["parentesco"], PDO::PARAM_STR);
    $stmt->bindParam(":ocupacion", $datosModel["ocupacion"], PDO::PARAM_STR);
     $stmt->bindParam(":domicilio", $datosModel["domiciliotutor"], PDO::PARAM_STR);
      $stmt->bindParam(":correo", $datosModel["Correo"], PDO::PARAM_STR);
       $stmt->bindParam(":tel_cel", $datosModel["telcel"], PDO::PARAM_STR);
        $stmt->bindParam(":tel_casa", $datosModel["tel_casa"], PDO::PARAM_STR);
         $stmt->bindParam(":te_trab", $datosModel["tel_trab"], PDO::PARAM_STR);
          $stmt->bindParam(":localidad", $datosModel["localidadTutor"], PDO::PARAM_STR);
           $stmt->bindParam(":estado", $datosModel["Estadotutor"], PDO::PARAM_STR);
         //   $stmt->bindParam(":tel_casa", $datosModel["tel_casa"], PDO::PARAM_STR);


    if ($stmt->execute()) {
      return "success";
      }
    else {
      return "error";
    }
    $stmt->close();
  }

/////////////////////////////////////////////////////////////////////
   public function registrodatosAlumno($datosModel){

    $stmt = Conexion::conectar()->prepare("INSERT INTO datos_completo_alumnos (noControl, f_nacimiento, edad, Sexo, nacionalidad, estado_civil, domicilio, telefono, localidad , estado, cp, semestre_ingreso, Sistema, lugar_nacimiento) VALUES(:noControl, :f_nacimiento, :edad, :Sexo, :nacionalidad, :estado_civil, :domicilio, :telefono, :localidad, :estado, :cp, :semestre_ingreso, :Sistema, :lugar_nacimiento)");

    $stmt->bindParam(":noControl", $datosModel["noControl"], PDO::PARAM_INT);
    $stmt->bindParam(":telefono", $datosModel["telefono"], PDO::PARAM_STR);
    $stmt->bindParam(":f_nacimiento", $datosModel["f_nacimiento"], PDO::PARAM_STR);
    $stmt->bindParam(":edad", $datosModel["edad"], PDO::PARAM_STR);
    $stmt->bindParam(":Sexo", $datosModel["Sexo"], PDO::PARAM_STR);
    $stmt->bindParam(":nacionalidad", $datosModel["nacionalidad"], PDO::PARAM_STR);
    $stmt->bindParam(":estado_civil", $datosModel["estado_civil"], PDO::PARAM_STR);
    $stmt->bindParam(":domicilio", $datosModel["domicilio"], PDO::PARAM_STR);
    $stmt->bindParam(":localidad", $datosModel["localidad"], PDO::PARAM_STR);
    $stmt->bindParam(":estado", $datosModel["estado"], PDO::PARAM_STR);
    $stmt->bindParam(":cp", $datosModel["cp"], PDO::PARAM_STR);
    $stmt->bindParam(":semestre_ingreso", $datosModel["semestre_ingreso"], PDO::PARAM_STR);
    $stmt->bindParam(":Sistema", $datosModel["Sistema"], PDO::PARAM_STR);
    $stmt->bindParam(":lugar_nacimiento", $datosModel["lugar_nacimiento"], PDO::PARAM_STR);
   // $stmt->bindParam(":tel_casa", $datosModel["tel_casa"], PDO::PARAM_STR);

    if ($stmt->execute()) {
      return "success";
      }
    else {
      return "error";
    }
    $stmt->close();
  }
  
  static public function consultanombrelic($datos){
    $stmt = Conexion::conectar()->prepare("SELECT * FROM licenciatura   WHERE id = :licenciatura");      
    $stmt->bindParam(":licenciatura", $datos["licenciatura"], PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetch();
    $stmt->close();
  }

/*=============================================
REGISTRO DE VACANTE (Versión Híbrida)
=============================================*/
static public function registroNuevaVacanteModel($datos, $tabla) {
    $db = Conexion::conectar();
    try {
        $db->beginTransaction();

        // 1. LIMPIEZA DEL SUELDO (Ponerlo aquí para que sirva para ambos casos)
        $sueldoLimpio = str_replace(['$', ',', ' '], '', $datos["sueldo"]);

        // 2. MANEJO DE LA EMPRESA
        if (!isset($datos["id_empresa"]) || empty($datos["id_empresa"])) {
            $stmt1 = $db->prepare("INSERT INTO bt_empresas (nombre_empresa, correo_empresa, password, rfc, telefono, acerca_empresa) VALUES (:nom, :corr, :pass, :rfc, :tel, :ace)");
            $passHash = password_hash("Unireu2024", PASSWORD_DEFAULT);
            $stmt1->execute([
                ":nom" => $datos["nombre_empresa"],
                ":corr" => $datos["correo_empresa"],
                ":pass" => $passHash,
                ":rfc" => $datos["rfc"],
                ":tel" => $datos["telefono"],
                ":ace" => $datos["acerca_empresa"]
            ]);
            $idEmpresa = $db->lastInsertId();
        } else {
            $idEmpresa = $datos["id_empresa"];
        }

        // 3. INSERTAR LA VACANTE
        $stmt2 = $db->prepare("INSERT INTO vacante_empleo (id_empresa, puesto, descripcion, ubicacion, sueldo, estado, tipo_empleo) VALUES (:id, :pue, :des, :ubi, :sue, 0, :tip)");
        
        $stmt2->execute([
            ":id" => $idEmpresa,
            ":pue" => $datos["puesto"],
            ":des" => $datos["descripcion"],
            ":ubi" => $datos["ubicacion"],
            ":sue" => $sueldoLimpio, // Ahora sí, siempre tendrá valor
            ":tip" => $datos["tipo_empleo"]
        ]);

        $db->commit();
        return "success";

    } catch (Exception $e) {
        $db->rollBack();
        return "error";
    }
}


static public function mdlActualizarPassword($datos, $tabla){
    // Actualizamos el password Y cambiamos bienvenida_leida a 1
    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET password = :password, bienvenida_leida = 1 WHERE id_empresa = :id");
    
    $stmt->bindParam(":password", $datos["password"], PDO::PARAM_STR);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if($stmt->execute()){
        return "success";
    } else {
        return "error";
    }
}
/*=============================================
VISTA DE VACANTES APROBADAS
=============================================*/
static public function vistaVacantesAprobadasModel($tabla){
    $stmt = Conexion::conectar()->prepare("SELECT v.*, e.nombre_empresa, e.acerca_empresa, e.rfc, e.telefono, e.correo_empresa 
        FROM $tabla v 
        INNER JOIN bt_empresas e ON v.id_empresa = e.id_empresa 
        WHERE v.estado = 1 
        ORDER BY v.id_vacante DESC");
        
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

  // 3. Traer vacantes pendientes
 static public function vistaVacantesPendientesModel($tabla){
    // pedir e.telefono y e.correo_empresa 
    // para que la tabla del administrador los pueda mostrar
    $stmt = Conexion::conectar()->prepare("SELECT v.*, e.nombre_empresa, e.correo_empresa, e.telefono, e.rfc 
        FROM $tabla v 
        INNER JOIN bt_empresas e ON v.id_empresa = e.id_empresa 
        WHERE v.estado = 0 
        ORDER BY v.id_vacante DESC");

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

  // 4. Aprobar vacante
  static public function aprobarVacanteModel($id, $tabla){
    // Cambié id_empleo por id_vacante que es tu nuevo nombre
    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 1 WHERE id_vacante = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    return ($stmt->execute()) ? "success" : "error";
  }

  // 5. Rechazar vacante
  static public function rechazarVacanteModel($id, $tabla){
    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 2 WHERE id_vacante = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    return ($stmt->execute()) ? "success" : "error";
  }

 static public function registroPostulacionModel($datosModel){
    $db = Conexion::conectar();
    $idEgresado = null; 

    try {
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->beginTransaction();

        // 1. BUSCAR O INSERTAR EGRESADO
        $stmtEgresado = $db->prepare("SELECT id_egresado FROM egresados_bt WHERE correo = :correo");
        $stmtEgresado->execute([":correo" => trim($datosModel["correo_alumno"])]);
        $egresadoExistente = $stmtEgresado->fetch(PDO::FETCH_ASSOC);

        if($egresadoExistente){
            $idEgresado = $egresadoExistente["id_egresado"];
        } else {
            $stmtInsEgr = $db->prepare("INSERT INTO egresados_bt(nombre, correo, password, telefono, carrera, generacion, plantel)
            VALUES(:nombre, :correo, :pass, :tel, :carrera, :gen, :plantel)");
            
            $stmtInsEgr->execute([
                ":nombre"  => $datosModel["nombre_alumno"],
                ":correo"  => trim($datosModel["correo_alumno"]),
                ":pass"    => $datosModel["password"],
                ":tel"     => $datosModel["telefono_alumno"],
                ":carrera" => $datosModel["carrera_alumno"],
                ":gen"     => $datosModel["generacion_alumno"],
                ":plantel" => $datosModel["plantel_alumno"]
            ]);
            
            $idEgresado = $db->lastInsertId();
        }

        // 2. VALIDACIÓN DE DUPLICADO (Opcional pero recomendado)
        // Evita que el alumno se postule 2 veces a la misma vacante
        $stmtCheck = $db->prepare("SELECT id_postulacion FROM bt_postulaciones WHERE id_vacante = :id_v AND id_egresado = :id_e");
        $stmtCheck->execute([
            ":id_v" => $datosModel["id_vacante"],
            ":id_e" => $idEgresado
        ]);

        if($stmtCheck->fetch()){
             // Si ya existe, lanzamos excepción para ir al catch y retornar error
             throw new Exception("Ya existe una postulación para esta vacante.");
        }

        // 3. INSERTAR POSTULACIÓN
        $stmtPost = $db->prepare("INSERT INTO bt_postulaciones(id_vacante, id_egresado, cv_ruta)
        VALUES(:id_v, :id_e, :cv)");
        
        $stmtPost->execute([
            ":id_v" => $datosModel["id_vacante"],
            ":id_e" => $idEgresado,
            ":cv"   => $datosModel["cv_ruta"]
        ]);

        $db->commit();
        return "success";

    } catch (Exception $e) {
        $db->rollBack();
        // Puedes imprimir el error para debuggear en desarrollo
        // return $e->getMessage(); 
        return "error";
    }
}
/*=============================================
REESTRUCTURACIÓN DE MODELOS (PASOS 7 AL 16)
=============================================*/

// 7. Obtener por ID (CON JOIN PARA CORREO Y NOMBRE)
static public function obtenerVacantePorIdModel($id, $tabla){
    $stmt = Conexion::conectar()->prepare("
        SELECT v.*, e.nombre_empresa, e.correo_empresa, e.rfc 
        FROM $tabla v
        INNER JOIN bt_empresas e ON v.id_empresa = e.id_empresa
        WHERE v.id_vacante = :id
    ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC); // Usamos FETCH_ASSOC para mayor seguridad
}

// 8. Traer vacantes pendientes (Ajustado con campos de contacto de la empresa)
static public function mdlMostrarVacantesPendientes() {
    $stmt = Conexion::conectar()->prepare("
        SELECT 
            v.*, 
            e.nombre_empresa, 
            e.rfc, 
            e.telefono, 
            e.correo_empresa 
        FROM vacante_empleo v 
        INNER JOIN bt_empresas e ON v.id_empresa = e.id_empresa 
        WHERE v.estado = 0 
        ORDER BY v.id_vacante DESC
    ");
    
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 
static public function mdlActualizarEstadoVacante($datos) {
    $stmt = Conexion::conectar()->prepare("UPDATE vacante_empleo SET estado = :est WHERE id_vacante = :id");
    
    $stmt->bindParam(":est", $datos["estado"], PDO::PARAM_INT);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if ($stmt->execute()) {
        return "success";
    } else {
        return "error";
    }
}
// 9. Contar total de postulaciones para la paginación
static public function mdlContarTotalPostulaciones() {
    $db = Conexion::conectar();
    $stmt = $db->query("SELECT COUNT(*) FROM bt_postulaciones"); // Cambiado a tu nueva tabla
    return $stmt->fetchColumn();
}

// 10. Traer alumnos postulados (CON 3 JOINS PARA TRAER EMPRESA)
static public function mdlMostrarPostulacionesPaginadas($limit, $offset) {
    $stmt = Conexion::conectar()->prepare("
        SELECT 
            p.*, 
            p.fecha as fecha_postulacion, 
            v.puesto, 
            v.estado as estado_vacante, 
            eg.nombre as nombre_alumno, 
            eg.correo as correo_alumno,
            eg.carrera as carrera_alumno,
            eg.telefono as telefono_alumno,
            emp.nombre_empresa,
            emp.correo_empresa  -- <---  BOTÓN DE ENVÍO
        FROM bt_postulaciones p 
        INNER JOIN vacante_empleo v ON p.id_vacante = v.id_vacante 
        INNER JOIN egresados_bt eg ON p.id_egresado = eg.id_egresado
        INNER JOIN bt_empresas emp ON v.id_empresa = emp.id_empresa -- <--- UNIÓN CON EMPRESAS
        ORDER BY p.id_postulacion DESC 
        LIMIT :limit OFFSET :offset");

    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 11. Detalle de postulación para envío de correo
static public function obtenerDetallePostulacionModel($id, $tabla){
    $stmt = Conexion::conectar()->prepare("SELECT p.*, eg.nombre as nombre_alumno, eg.correo as correo_alumno, v.puesto, e.nombre_empresa, e.correo_empresa 
        FROM $tabla p 
        INNER JOIN egresados_bt eg ON p.id_egresado = eg.id_egresado
        INNER JOIN vacante_empleo v ON p.id_vacante = v.id_vacante
        INNER JOIN bt_empresas e ON v.id_empresa = e.id_empresa
        WHERE p.id_postulacion = :id");

    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// 12. Finalizar vacante (Estado 3: Contratado)
static public function finalizarVacanteModel($id, $tabla){
    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 3 WHERE id_vacante = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    return ($stmt->execute()) ? "success" : "error";
}

// 13. Mostrar solo vacantes que están "al aire" (Estado 1)
static public function mdlMostrarVacantesActivas() {
    // Agregamos e.correo_empresa a la consulta
    $stmt = Conexion::conectar()->prepare("SELECT v.*, e.nombre_empresa, e.correo_empresa 
                                           FROM vacante_empleo v 
                                           INNER JOIN bt_empresas e ON v.id_empresa = e.id_empresa 
                                           WHERE v.estado = 1 
                                           ORDER BY v.id_vacante DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// funcion del administrador del sistemaa
static public function mdlAprobarConPasswordFijo($datos){
    $db = Conexion::conectar();
    
    try {
        $db->beginTransaction(); // Usamos transacción para que se actualicen ambos o ninguno

        // 1. Actualizar el estado de la vacante a 1 (Aprobada)
        $stmt1 = $db->prepare("UPDATE vacante_empleo SET estado = :estado WHERE id_vacante = :id");
        $stmt1->bindParam(":id", $datos["id"], PDO::PARAM_INT);
        $stmt1->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
        $stmt1->execute();

        // 2. Actualizar el password de la empresa ligada a esa vacante
        $stmt2 = $db->prepare("UPDATE usuarios_empresa ue
                               INNER JOIN vacante_empleo v ON ue.id = v.id_empresa
                               SET ue.password = :pass
                               WHERE v.id_vacante = :id");
        
        $stmt2->bindParam(":pass", $datos["password"], PDO::PARAM_STR);
        $stmt2->bindParam(":id", $datos["id"], PDO::PARAM_INT);
        $stmt2->execute();

        $db->commit();
        return "success";

    } catch (Exception $e) {
        $db->rollBack();
        return "error: " . $e->getMessage();
    }
}

// 14. Crear acceso para la empresa 
// Pero si lo usas por separado, ahora apunta a bt_empresas
static public function mdlCrearAccesoEmpresa($datos){
    $db = Conexion::conectar();
    $stmt = $db->prepare("SELECT id_empresa FROM bt_empresas WHERE correo_empresa = :email");
    $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
    $stmt->execute();

    if($stmt->rowCount() > 0){
        return "existente";
    } else {
        $stmt = $db->prepare("INSERT INTO bt_empresas (nombre_empresa, correo_empresa, password, rfc) VALUES (:nombre, :email, :pass, :rfc)");
        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
        $stmt->bindParam(":pass", $datos["password"], PDO::PARAM_STR);
        $stmt->bindParam(":rfc", $datos["rfc"], PDO::PARAM_STR);
        return ($stmt->execute()) ? "ok" : "error";
    }
}

static public function mdlMostrarPostulacionesPorEmpresa($idEmpresa, $busqueda = null) {
    $sql = "SELECT 
                p.*, 
                e.nombre AS nombre_egresado, 
                e.correo AS correo_egresado, 
                e.telefono AS telefono_egresado, 
                v.puesto 
            FROM bt_postulaciones p
            INNER JOIN egresados_bt e ON p.id_egresado = e.id_egresado
            INNER JOIN vacante_empleo v ON p.id_vacante = v.id_vacante
            WHERE v.id_empresa = :idEmpresa";

    // Si hay una búsqueda, agregamos la condición al SQL
    if($busqueda != null && $busqueda != ""){
        $sql .= " AND e.nombre LIKE :busqueda";
    }

    $sql .= " ORDER BY p.fecha DESC";

    $stmt = Conexion::conectar()->prepare($sql);
    $stmt->bindParam(":idEmpresa", $idEmpresa, PDO::PARAM_INT);

    if($busqueda != null && $busqueda != ""){
        $termino = "%".$busqueda."%";
        $stmt->bindParam(":busqueda", $termino, PDO::PARAM_STR);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// 16. Traer vacantes de una empresa específica
static public function mdlMostrarVacantesPorEmpresaYEstado($idEmpresa, $estado) {
    $stmt = Conexion::conectar()->prepare("SELECT * FROM vacante_empleo WHERE id_empresa = :idEmpresa AND estado = :estado ORDER BY id_vacante DESC");
    $stmt->bindParam(":idEmpresa", $idEmpresa, PDO::PARAM_INT);
    $stmt->bindParam(":estado", $estado, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// Función 17 corregida con ALIAS para que coincida con tu vista
static public function mdlMostrarTodasPostulaciones() {
    $stmt = Conexion::conectar()->prepare("
        SELECT 
            p.id_postulacion, 
            p.fecha AS fecha_postulacion, 
            p.cv_ruta,
            eg.nombre AS nombre_egresado, 
            eg.carrera AS carrera_alumno,
            eg.correo AS correo_alumno,    -- <--- Cambiado de correo_egresado a correo_alumno
            eg.telefono AS telefono,       -- <--- Cambiado de telefono_egresado a telefono
            emp.nombre_empresa,
            emp.correo_empresa 
        FROM bt_postulaciones p 
        INNER JOIN egresados_bt eg ON p.id_egresado = eg.id_egresado
        INNER JOIN vacante_empleo v ON p.id_vacante = v.id_vacante
        INNER JOIN bt_empresas emp ON v.id_empresa = emp.id_empresa
        ORDER BY p.id_postulacion DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
/*=============================================
INGRESO EGRESADO MODELO
=============================================*/
static public function ingresoEgresadoModel($datosModel, $tabla){

    $stmt = Conexion::conectar()->prepare("SELECT id_egresado, nombre, correo, password FROM $tabla WHERE correo = :correo");

    $stmt->bindParam(":correo", $datosModel["correo"], PDO::PARAM_STR);
    $stmt->execute();

    return $stmt->fetch(); // Retorna el array con los datos del alumno encontrado

    $stmt->close();
    $stmt = null;
}

static public function mdlMostrarPostulacionesPorEmpresaFiltrado($idEmpresa, $idVacante, $inicio, $limite, $busqueda){

    $sql = "SELECT p.*, e.nombre, e.correo, e.telefono, v.puesto 
            FROM bt_postulaciones p
            INNER JOIN egresados_bt e ON p.id_egresado = e.id_egresado
            INNER JOIN vacante_empleo v ON p.id_vacante = v.id_vacante
            WHERE v.id_empresa = :idEmpresa"; // Usamos v.id_empresa porque p.id_empresa no existe

    if($idVacante != ""){
        $sql .= " AND p.id_vacante = :idVacante";
    }

    if($busqueda != ""){
        $sql .= " AND (e.nombre LIKE :busqueda OR v.puesto LIKE :busqueda)";
    }

    $sql .= " ORDER BY p.fecha DESC LIMIT :inicio, :limite";

    $stmt = Conexion::conectar()->prepare($sql);

    $stmt->bindParam(":idEmpresa", $idEmpresa, PDO::PARAM_INT);
    $stmt->bindParam(":inicio", $inicio, PDO::PARAM_INT);
    $stmt->bindParam(":limite", $limite, PDO::PARAM_INT);

    if($idVacante != ""){
        $stmt->bindParam(":idVacante", $idVacante, PDO::PARAM_INT);
    }

    if($busqueda != ""){
        $busquedaParam = "%$busqueda%";
        $stmt->bindParam(":busqueda", $busquedaParam, PDO::PARAM_STR);
    }

    $stmt->execute();
    return $stmt->fetchAll();
}
static public function mdlMostrarPostulacionesPorEgresado($idEgresado, $inicio, $limite){

    $sql = "SELECT p.id_postulacion, p.fecha, p.cv_ruta, p.estado, v.puesto, v.ubicacion, e.nombre_empresa 
        FROM bt_postulaciones p
        INNER JOIN vacante_empleo v ON p.id_vacante = v.id_vacante
        INNER JOIN bt_empresas e ON v.id_empresa = e.id_empresa
        WHERE p.id_egresado = :idEgresado
        ORDER BY p.fecha DESC LIMIT :inicio, :limite";

    $stmt = Conexion::conectar()->prepare($sql);
    $stmt->bindValue(":idEgresado", $idEgresado, PDO::PARAM_INT);
    $stmt->bindValue(":inicio", (int)$inicio, PDO::PARAM_INT);
    $stmt->bindValue(":limite", (int)$limite, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}
static public function mdlContarMisPostulaciones($idEgresado){
    // Contamos cuántas filas hay en bt_postulaciones para este alumno
    $stmt = Conexion::conectar()->prepare("SELECT COUNT(*) as total FROM bt_postulaciones WHERE id_egresado = :id");
    $stmt->bindParam(":id", $idEgresado, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch();
}
static public function mdlActualizarEstadoPostulacion($id, $estado){
    // Cambié id_postulaciones por id_postulacion
    $stmt = Conexion::conectar()->prepare("UPDATE bt_postulaciones SET estado = :estado WHERE id_postulacion = :id");
    
    $stmt->bindParam(":estado", $estado, PDO::PARAM_INT);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    if($stmt->execute()){
        return "ok";
    } else {
        return "error";
    }
}
static public function mdlContarPostulacionesPorEstado($id, $estado){
    $stmt = Conexion::conectar()->prepare("SELECT COUNT(*) as total FROM bt_postulaciones WHERE id_egresado = :id AND estado = :estado");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->bindParam(":estado", $estado, PDO::PARAM_INT);
    $stmt->execute();
    $res = $stmt->fetch();
    return $res["total"];
}

static public function mdlContarPostuladosPorVacante($idVacante) {
    $stmt = Conexion::conectar()->prepare("SELECT COUNT(*) as total FROM bt_postulaciones WHERE id_vacante = :id");
    $stmt->bindParam(":id", $idVacante, PDO::PARAM_INT);
    $stmt->execute();
    $resultado = $stmt->fetch();
    return $resultado["total"];
}


static public function mdlContarVacantesPendientes(){
    // Esta consulta cuenta cuántas vacantes tienen el estado 0 (Pendientes)
    $stmt = Conexion::conectar()->prepare("SELECT COUNT(*) FROM vacante_empleo WHERE estado = 0");
    $stmt->execute();
    
    // fetchColumn() devuelve el número directamente
    return $stmt->fetchColumn();
}
static public function mdlMostrarVacantesPendientesPaginadas($limite, $offset) {
    // Agregamos e.rfc, e.telefono y e.correo_empresa a la consulta
    $sql = "SELECT v.*, e.nombre_empresa, e.rfc, e.telefono, e.correo_empresa 
            FROM vacante_empleo v 
            INNER JOIN bt_empresas e ON v.id_empresa = e.id_empresa 
            WHERE v.estado = 0 
            ORDER BY v.id_vacante DESC 
            LIMIT :limite OFFSET :offset";

    $stmt = Conexion::conectar()->prepare($sql);

    $stmt->bindParam(":limite", $limite, PDO::PARAM_INT);
    $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);

    $stmt->execute();
    return $stmt->fetchAll();
}
// Contar cuántas postulaciones totales hay en el sistema
static public function mdlContarTotalPostulacionesGeneral() {
    $stmt = Conexion::conectar()->prepare("SELECT COUNT(*) FROM bt_postulaciones");
    $stmt->execute();
    return $stmt->fetchColumn();
}
static public function mdlContarTotalEmpresas() {
    // Esta función cuenta todas las empresas registradas en tu tabla bt_empresas
    $stmt = Conexion::conectar()->prepare("SELECT COUNT(*) FROM bt_empresas");
    $stmt->execute();
    return $stmt->fetchColumn();
}
/*=============================================
CONTAR TOTAL DE EGRESADOS
=============================================*/
static public function mdlContarTotalEgresados(){

    $stmt = Conexion::conectar()->prepare("
        SELECT COUNT(*) as total 
        FROM egresados_bt
    ");

    $stmt->execute();

    return $stmt->fetch()["total"];
}
static public function mdlContarEmpresasPorEstado($estado){
    // Ajusta los nombres de tabla y columnas según tu DB de REUS
    $stmt = Conexion::conectar()->prepare("SELECT COUNT(*) as total FROM vacante_empleo WHERE estado = :estado");
    $stmt->bindParam(":estado", $estado, PDO::PARAM_INT);
    $stmt->execute();
    $resultado = $stmt->fetch();
    return $resultado["total"];
}

static public function mdlCargarControlEmpresas() {
    $stmt = Conexion::conectar()->prepare("
        SELECT 
            e.id_empresa,
            e.nombre_empresa,
            e.rfc,
            e.estado_empresa, -- Nombre real verificado en tu captura
            (SELECT COUNT(*) FROM vacante_empleo v WHERE v.id_empresa = e.id_empresa) as total_vacantes,
            (SELECT COUNT(p.id_postulacion) 
             FROM bt_postulaciones p 
             JOIN vacante_empleo v ON p.id_vacante = v.id_vacante 
             WHERE v.id_empresa = e.id_empresa) as total_postulados
        FROM bt_empresas e
        GROUP BY e.id_empresa
    ");

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    
static public function mdlMostrarEmpresasIndividual($item, $valor) {
    $stmt = Conexion::conectar()->prepare("SELECT * FROM bt_empresas WHERE $item = :$item");
    $stmt->bindParam(":".$item, $valor, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(); // Traemos solo una fila
}
// 1. Función para saber de quién es la vacante
static public function mdlObtenerIdEmpresaPorVacante($idVacante){
    $stmt = Conexion::conectar()->prepare("SELECT id_empresa FROM vacante_empleo WHERE id_vacante = :id");
    $stmt->bindParam(":id", $idVacante, PDO::PARAM_INT);
    $stmt->execute();
    $resultado = $stmt->fetch();
    return $resultado["id_empresa"];
}

// 2. Función para activar a la empresa a nivel institucional
static public function mdlActualizarEstadoEmpresa($idEmpresa, $estado){
    $stmt = Conexion::conectar()->prepare("UPDATE bt_empresas SET estado_empresa = :estado WHERE id_empresa = :id");
    $stmt->bindParam(":estado", $estado, PDO::PARAM_INT);
    $stmt->bindParam(":id", $idEmpresa, PDO::PARAM_INT);
    return $stmt->execute() ? "success" : "error";
}
static public function mdlContarEmpresasActivas($tabla) {
    $stmt = Conexion::conectar()->prepare("SELECT COUNT(*) FROM $tabla WHERE estado_empresa = 1");
    $stmt->execute();
    return $stmt->fetchColumn(); // Retorna directamente el número (ej. 5, 10, 15)
}
//paginacion de la tabla de RENDIMIENTO POR EMPRESA
// CONTAR EMPRESAS PARA PAGINACIÓN
static public function mdlContarEmpresasTabla(){

    $stmt = Conexion::conectar()->prepare("
        SELECT COUNT(*) as total
        FROM bt_empresas
    ");

    $stmt->execute();

    return $stmt->fetch()["total"];
}
// EMPRESAS PAGINADAS
static public function mdlCargarControlEmpresasPaginadas($limit, $offset){
    $stmt = Conexion::conectar()->prepare("
        SELECT 
            e.id_empresa,
            e.nombre_empresa,
            e.estado_empresa,
            COUNT(DISTINCT v.id_vacante) as total_vacantes,
            COUNT(p.id_postulacion) as total_postulados
        FROM bt_empresas e
        LEFT JOIN vacante_empleo v
        ON e.id_empresa = v.id_empresa
        LEFT JOIN bt_postulaciones p
        ON v.id_vacante = p.id_vacante
        GROUP BY e.id_empresa
        ORDER BY e.id_empresa DESC
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(":limit", (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(":offset", (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


static public function mdlObtenerEmpresaPorId($idEmpresa){

    $stmt = Conexion::conectar()->prepare("
        SELECT *
        FROM bt_empresas
        WHERE id_empresa = :id
    ");

    $stmt->bindParam(":id", $idEmpresa, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
/*=============================================
    ACTUALIZAR CONTRASEÑA PROVISIONAL (DINÁMICO)
    =============================================*/
    static public function mdlActualizarPasswordProvisional($correo, $passwordHash, $tabla, $nombreColumna){

        $db = Conexion::conectar();
        $stmt = $db->prepare("UPDATE $tabla SET password = :password WHERE $nombreColumna = :correo");

        $stmt->bindParam(":password", $passwordHash, PDO::PARAM_STR);
        $stmt->bindParam(":correo", $correo, PDO::PARAM_STR);

        if($stmt->execute()){
            // En lugar de rowCount, confiaremos en que la ejecución fue exitosa
            // Pero primero verifiquemos si el usuario realmente existe
            $check = $db->prepare("SELECT $nombreColumna FROM $tabla WHERE $nombreColumna = :correo");
            $check->bindParam(":correo", $correo, PDO::PARAM_STR);
            $check->execute();

            if($check->fetch()){
                return "success"; // El usuario existe y la sentencia UPDATE se corrió
            } else {
                return "not_found"; // El usuario realmente no existe
            }

        } else {
            return "error";
        }
    }
   static public function mdlMostrarEgresadosPendientes() {

    $stmt = Conexion::conectar()->prepare("

        SELECT
            eg.id_egresado,
            eg.nombre,
            eg.plantel,
            eg.carrera,
            eg.generacion,
            eg.correo,
            eg.telefono,

            MAX(p.cv_ruta) AS cv_ruta

        FROM egresados_bt eg

        LEFT JOIN bt_postulaciones p
        ON eg.id_egresado = p.id_egresado

        WHERE eg.estado_egresado = 0

        GROUP BY eg.id_egresado

        ORDER BY eg.id_egresado DESC

    ");

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);

}
/*=============================================
APROBAR EGRESADO
=============================================*/
static public function mdlActualizarEstadoEgresado($datos){

    $stmt = Conexion::conectar()->prepare("
        UPDATE egresados_bt
        SET estado_egresado = :estado
        WHERE id_egresado = :id
    ");

    $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if($stmt->execute()){

        return "success";

    }else{

        return "error";

    }

}
/*=============================================
OBTENER EGRESADO POR ID
=============================================*/
static public function mdlObtenerEgresadoPorId($id){

    $stmt = Conexion::conectar()->prepare("
        SELECT *
        FROM egresados_bt
        WHERE id_egresado = :id
    ");

    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);

}
/*=============================================
APROBAR EGRESADO
=============================================*/
static public function mdlAprobarEgresado($datos){

    $stmt = Conexion::conectar()->prepare("
        UPDATE egresados_bt 
        SET estado_egresado = :estado,
            password = :password
        WHERE id_egresado = :id
    ");

    $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
    $stmt->bindParam(":password", $datos["password"], PDO::PARAM_STR);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if($stmt->execute()){
        return "success";
    }else{
        return "error";
    }

}
/*=============================================
RECHAZAR EGRESADO
=============================================*/
static public function mdlRechazarEgresado($datos){

    $stmt = Conexion::conectar()->prepare("
        UPDATE egresados_bt 
        SET estado_egresado = :estado
        WHERE id_egresado = :id
    ");

    $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if($stmt->execute()){
        return "success";
    }else{
        return "error";
    }

}
/*=============================================
CONTAR EGRESADOS PENDIENTES
=============================================*/
static public function mdlContarEgresadosPendientes(){

    $stmt = Conexion::conectar()->prepare("
        SELECT COUNT(*) as total
        FROM egresados_bt
        WHERE estado_egresado = 0
    ");

    $stmt->execute();

    return $stmt->fetch()["total"];
}
/*=============================================
MOSTRAR EGRESADOS PENDIENTES PAGINADOS
=============================================*/
static public function mdlMostrarEgresadosPendientesPaginados($limite, $offset){

    $stmt = Conexion::conectar()->prepare("
        SELECT *
        FROM egresados_bt
        WHERE estado_egresado = 0
        ORDER BY id_egresado DESC
        LIMIT :limite OFFSET :offset
    ");

    $stmt->bindParam(":limite", $limite, PDO::PARAM_INT);
    $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll();
}
public static function mdlCerrarVacante($idVacante){

    $stmt = Conexion::conectar()->prepare("
    UPDATE vacante_empleo
    SET estado = 3
    WHERE id_vacante = :idVacante
    ");

    $stmt->bindParam(":idVacante", $idVacante, PDO::PARAM_INT);

    if($stmt->execute()){

        return "success";

    }else{

        return "error";
    }
}
public static function mdlMostrarVacantesConEstado($idEgresado){

    $stmt = Conexion::conectar()->prepare("
        SELECT 
            v.*,
            e.nombre_empresa,
            CASE 
                WHEN p.id_postulacion IS NOT NULL THEN 1
                ELSE 0
            END AS ya_postulado
        FROM vacante_empleo v
        INNER JOIN bt_empresas e 
            ON v.id_empresa = e.id_empresa
        LEFT JOIN bt_postulaciones p 
            ON p.id_vacante = v.id_vacante 
            AND p.id_egresado = :id_egresado
        WHERE v.estado = 1
        ORDER BY v.id_vacante DESC
    ");

    $stmt->bindParam(":id_egresado", $idEgresado, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}
static public function mdlRegistrarPostulacion($idVacante, $idEgresado) {
    $db = Conexion::conectar();

    try {
        // 1. BUSCAR EL CV MÁS RECIENTE DE ESTE ALUMNO
        $stmtBusqueda = $db->prepare("SELECT cv_ruta FROM bt_postulaciones 
                                      WHERE id_egresado = :id 
                                      AND cv_ruta != 'vistas/cv_alumnos/archivo_temporal.pdf' 
                                      ORDER BY id_postulacion DESC LIMIT 1");
        $stmtBusqueda->bindParam(":id", $idEgresado, PDO::PARAM_INT);
        $stmtBusqueda->execute();
        $resultado = $stmtBusqueda->fetch();

        // 2. DEFINIR QUÉ RUTA USAR
        // Si encontró una postulación anterior con CV real, la usa. 
        // Si es la primera vez, puedes dejarlo vacío o manejar un error.
        if($resultado){
            $rutaCV = $resultado["cv_ruta"];
        } else {
            $rutaCV = "vistas/cv_alumnos/archivo_por_defecto.pdf"; 
        }

        // 3. INSERTAR LA NUEVA POSTULACIÓN CON EL CV HEREDADO
        $stmt = $db->prepare("INSERT INTO bt_postulaciones (id_vacante, id_egresado, cv_ruta, fecha, estado) 
                              VALUES (:idV, :idE, :cv, NOW(), 0)");

        $stmt->bindParam(":idV", $idVacante, PDO::PARAM_INT);
        $stmt->bindParam(":idE", $idEgresado, PDO::PARAM_INT);
        $stmt->bindParam(":cv", $rutaCV, PDO::PARAM_STR);

        if($stmt->execute()){
            return "ok";
        } else {
            return "error";
        }

    } catch (PDOException $e) {
        return "Error: " . $e->getMessage();
    }
}
static public function mdlValidarPostulacionUnica($datos, $tabla){
    $stmt = Conexion::conectar()->prepare("SELECT id_postulacion FROM $tabla 
                                          WHERE id_vacante = :idV 
                                          AND id_egresado = :idE");

    $stmt->bindParam(":idV", $datos["id_vacante"], PDO::PARAM_INT);
    $stmt->bindParam(":idE", $datos["id_egresado"], PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch();
}
} // <--- ESTA CIERRA LA CLASE DATOS
