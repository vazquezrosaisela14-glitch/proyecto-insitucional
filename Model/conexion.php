<?php

class Conexion{

	public static function conectar(){

		$link = new PDO("mysql:host=localhost;dbname=reuradio_web","root","");
		return $link;

	}

}