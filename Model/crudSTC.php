<?php
require_once "conexionSTC.php"; 
class DatosSTC extends ConexionSTC{

	static public function buscaCorreoExtension($datosModel){
		    $stmt = ConexionSTC::conectarSTC()->prepare("SELECT * FROM user_extension WHERE plantel = :plantel");
		    $stmt->bindParam(":plantel", $datosModel["plantel"], PDO::PARAM_INT);
		    $stmt->execute();
		    return $stmt->fetch();
		    $stmt->close(); 
	}



}