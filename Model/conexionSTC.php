<?php

class ConexionSTC{

	public static function conectarSTC(){
	//	$link = new PDO("mysql:host=localhost;dbname=reuradio_web","root","");
		$link = new PDO("mysql:host=localhost;dbname=reuradio_sistema_calificaciones","root","");
		return $link;

	}

}
