<?php

class EnlacesPaginas{

	static public function enlacesPaginasModel($enlacesModel){ 

		if($enlacesModel == "inicio" ||
		   $enlacesModel == "identidad" ||
           $enlacesModel == "admisiones" ||
           $enlacesModel == "registro_admisiones" ||
		   $enlacesModel == "bolsa_trabajo" ||       	//Nuevo vista
		   $enlacesModel == "dashboard_admin" ||     	//Nueva vista
		   $enlacesModel == "procesar_vacante" ||		//Nueva vista
		   $enlacesModel == "cambiar_password_empresa" ||  //Nueva vista
		   $enlacesModel == "cambiar_password_egresado" ||  //Nueva vista
		   $enlacesModel == "dashboard_empresa" ||
		   $enlacesModel == "dashboard_postulante" ||
           $enlacesModel == "plantelesII" ||
           $enlacesModel == "oferta_academicaII" ||
           $enlacesModel == "Licenciatura_Administracion" ||
           $enlacesModel == "vida_estudiantil" ||
           $enlacesModel == "pochutla" ||
           $enlacesModel == "puerto_escondido" ||
           $enlacesModel == "pinotepa_nacional" ||
           $enlacesModel == "huatulco" ||
           $enlacesModel == "miahuatlan" ||
           $enlacesModel == "tlaxiaco" ||
           $enlacesModel == "oaxaca" ||
           $enlacesModel == "loma_bonita" ||
           $enlacesModel == "testVocacionalUnireu" ||
           $enlacesModel == "Licenciatura_Arquitectura" ||
           $enlacesModel == "Licenciatura_Derecho" ||
           $enlacesModel == "Licenciatura_Pedagogia" ||
           $enlacesModel == "Licenciatura_Comunicacion" ||
           $enlacesModel == "Licenciatura_Criminologia_Criminalistica" || 
           $enlacesModel == "Licenciatura_Seguridad_Publica" ||
           $enlacesModel == "Licenciatura_Psicologia" ||
           $enlacesModel == "Licenciatura_Lengua_Inglesa" ||
           $enlacesModel == "Licenciatura_Diseno_Grafico" ||
           $enlacesModel == "Licenciatura_Cultura_Fisica_Deportes" ||
           $enlacesModel == "Licenciatura_Contaduria" ||
           $enlacesModel == "Licenciatura_Ing_Sistemas_Computacionales" ||
           $enlacesModel == "Licenciatura_Gastronomia" ||
           $enlacesModel == "Licenciatura_Informatica" || 
           $enlacesModel == "Maestria_Defensa_Fiscal" ||
           $enlacesModel == "servicios_academicos" ||
           $enlacesModel == "sistema_becas" ||
           $enlacesModel == "Frecuencia_Unireu" ||
           $enlacesModel == "formRegistro" ||
           $enlacesModel == "opcion_ofertaAcademica" ||
           $enlacesModel == "carouselAdministracion" ||
           $enlacesModel == "carouselArquitectura" ||
           $enlacesModel == "carouselComunicacion" ||
           $enlacesModel == "carouselContabilidad" ||
           $enlacesModel == "carouselCrimi" ||
           $enlacesModel == "carouselGastro" ||
           $enlacesModel == "carouselSeguridad" ||
           $enlacesModel == "carouselSistemas" ||
           $enlacesModel == "carouselCultura" ||
           $enlacesModel == "carouselDisenio" ||
           $enlacesModel == "carouselDefensa" ||
           $enlacesModel == "carouselLenguaInglesa" ||
           $enlacesModel == "regVacantes" ||
           $enlacesModel == "totalPlantel" ||
           $enlacesModel == "aviso_de_privacidad" ||
           $enlacesModel == "resultadotest" ||
	       $enlacesModel == "admisiones"){

		$module = "View/modules/".$enlacesModel.".php";
		}
		else if($enlacesModel == "index" ){
			$module = "View/modules/inicio.php";
		}
		else if($enlacesModel == "OkMensaje" ){
			$module = "View/modules/contacto.php";
		}
		else if($enlacesModel == "ErrorMensaje" ){
			$module = "View/modules/contacto.php";
		}
		else if($enlacesModel == "OkVacante" ){
			$module = "View/modules/vacantes.php";
		}
		else if($enlacesModel == "ErrorVacante" ){
			$module = "View/modules/vacantes.php";
		}
	    else if($enlacesModel == "OkAdmisiones" ){
	      $module = "View/modules/inicio.php";
	    }
	    else if($enlacesModel == "ErroreAdmisiones" ){
	      $module = "View/modules/registro_de_admisiones.php";
	    }
	    else if($enlacesModel == "Oksuscripcion" ){
	      $module = "View/modules/inicio.php";
	    }
	    else if($enlacesModel == "CorreoUp" ){
	      $module = "View/modules/inicio.php";
	    }
	    else if($enlacesModel == "Errorsuscripcion" ){
	      $module = "View/modules/inicio.php";
	    }
	    else if($enlacesModel == "errorTest" ){
	      $module = "View/modules/test.php";
	    }    

	    else if($enlacesModel == "errorAdmin" ){
	      $module = "View/modules/inicio.php";
	    }

	    else if($enlacesModel == "errorControlAdmin" ){
	      $module = "View/modules/inicio.php";
	    }

	    else if($enlacesModel == "errorNumeroControl" ){
	      $module = "View/modules/inicio.php";
	    }
	    else if($enlacesModel == "ErrorEmail" ){
	      $module = "View/modules/inicio.php";
	    }
	    else if($enlacesModel == "ErrorNombre" ){
	      $module = "View/modules/inicio.php";
	    }
	    else if($enlacesModel == "ErrorApellidos" ){
	      $module = "View/modules/inicio.php";
	    }
	    else if($enlacesModel == "ErrorTelefono" ){
	      $module = "View/modules/inicio.php";
	    }
	    else if($enlacesModel == "ErrorNacimiento" ){
	      $module = "View/modules/inicio.php";
	    }
	    else if($enlacesModel == "ErrorNombreEscuela" ){
	      $module = "View/modules/inicio.php";
	    }
		// ruta de bolsa de trabajo
        else if($enlacesModel == "OkVacante" ){
            $module = "View/modules/bolsa_trabajo.php"; 
        }
        else if($enlacesModel == "ErrorVacante" ){
            $module = "View/modules/bolsa_trabajo.php"; 
        }
		
           else{

			$module = "View/modules/inicio.php";

		}


		return $module;

	}

}


?>
