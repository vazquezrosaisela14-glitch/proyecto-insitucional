<?php
session_start();
require_once "Model/conexion.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $db = Conexion::conectar();

    /*=============================================
    1. INTENTO COMO ADMIN 
    =============================================*/
    $stmtAdmin = $db->prepare("SELECT * FROM usuarios_admin WHERE email = :email");
    $stmtAdmin->bindParam(":email", $email, PDO::PARAM_STR);
    $stmtAdmin->execute();
    $admin = $stmtAdmin->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        // El admin usa comparación directa (o puedes usar password_verify si lo encriptas luego)
        if ($password == trim($admin['password'])) {
            $_SESSION['validarSesion'] = "ok";
            $_SESSION['id'] = $admin['id']; 
            $_SESSION['nombre'] = $admin['nombre'];
            $_SESSION['rol'] = "admin";
            
            echo '<script>
                alert("¡Bienvenido Admin! Entrando al sistema...");
                window.location.href = "index.php?action=dashboard_admin";
            </script>';
            exit();
        }
    }

/*=============================================
2. INTENTO COMO EMPRESA (SOPORTE TODO TIPO DE PASS)
=============================================*/
$stmtEmpresa = $db->prepare("SELECT * FROM bt_empresas WHERE correo_empresa = :email");
$stmtEmpresa->bindParam(":email", $email, PDO::PARAM_STR);
$stmtEmpresa->execute();
$empresa = $stmtEmpresa->fetch(PDO::FETCH_ASSOC);

if ($empresa) {
    
    // CASO A: La contraseña coincide en texto plano (Usuarios antiguos o primer login)
    // CASO B: La contraseña coincide usando el hash (Usuarios nuevos o que ya actualizaron)
    if ($password == $empresa['password'] || password_verify($password, $empresa['password'])) {
        
        $_SESSION['validarSesion'] = "ok";
        $_SESSION['id'] = $empresa['id_empresa'];
        $_SESSION['nombre'] = $empresa['nombre_empresa'];
        $_SESSION['rol'] = "empresa";

        // Verificamos si debe cambiar contraseña
        if ($empresa['bienvenida_leida'] == 0) {
            header("Location: index.php?action=cambiar_password_empresa");
        } else {
            header("Location: index.php?action=dashboard_empresa");
        }
        exit;
        
    } 
}

/*=============================================
3. INTENTO COMO ALUMNO
=============================================*/
$stmtAlumno = $db->prepare("
    SELECT * 
    FROM egresados_bt 
    WHERE TRIM(correo) = TRIM(:email)
");

$stmtAlumno->bindParam(":email", $email, PDO::PARAM_STR);
$stmtAlumno->execute();

$alumno = $stmtAlumno->fetch(PDO::FETCH_ASSOC);

if (
    $alumno &&
    (
        trim($password) == trim($alumno['password']) ||
        password_verify(trim($password), $alumno['password'])
    )
) {

    $_SESSION['validarSesion'] = "ok";
    $_SESSION['id'] = $alumno['id_egresado'];
    $_SESSION['id_egresado'] = $alumno['id_egresado'];
    $_SESSION['nombre'] = $alumno['nombre'];
    $_SESSION['rol'] = "alumno";

    /*=============================================
    VALIDAR PRIMER INGRESO
    =============================================*/
    if ($alumno['bienvenida_leida'] == 0) {

        header("Location: index.php?action=cambiar_password_egresado");

    } else {

        header("Location: index.php?action=dashboard_postulante");

    }

    exit;
}
    /*=============================================
    4. ERROR SI NADA COINCIDIÓ
    =============================================*/
    echo '<script>
        alert("Credenciales incorrectas. Por favor, verifica tu correo y contraseña.");
        window.location = "index.php?action=login"; 
    </script>';
    exit;
}