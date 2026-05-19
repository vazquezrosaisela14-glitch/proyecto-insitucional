<?php

require_once __DIR__ . "/PHPMailer5/PHPMailerAutoload.php";
class OficialReu {
    // ... resto de tu código
    // Aquí sigue tu código...

  #LLAMADA A LA PLANTILLA
  #----------------------------------------------

    public function plantilla(){

      #include() Se utiliza para invocar el archivo que contiene código html.
      include "View/template.php";
    }
    #INTERACCIÓN DEL USUARIO
    #----------------------------------------------
    public function enlacesPaginasReu(){

      if(isset($_GET["action"])){

      $enlacesController = $_GET["action"];
      }
      else{
      $enlacesController = "index";
      }
      $respuesta = EnlacesPaginas::enlacesPaginasModel($enlacesController); 
      include $respuesta;
    }

    public function registroAdmisiones(){
      if(isset($_POST["guardarAdmisiones"])){    
        $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {           
          if (preg_match("/^(?=.{3,25}$)[a-zñA-ZÑ](\s?[a-zñA-ZÑ])*$/", $_POST["nombre"])) {
            if (preg_match("/^(?=.{10,50}$)[a-zñA-ZÑ](\s?[a-zñA-ZÑ])*$/", $_POST["ape"])) {
               if (preg_match("/^[0-9]{10}$/", $_POST["telefono"])) {
                   $valores = explode('-', $_POST["nacimiento"]);
                   if (count($valores) == 3 & checkdate($valores[1], $valores[2], $valores[0])) {
                        $estatus = "REGISTRO INICIAL";
                        $complemento = "COMPLEMENTARIO";
                        $folio = rand(10, 999999);       
                        $datos=array("nombre"=>$_POST["nombre"],
                                     "nacimiento"=>$_POST["nacimiento"],
                                     "folio"=>$folio,
                                     "estatus"=>$estatus,
                                     "email"=>$_POST["email"],
                                     "telefono"=>$_POST["telefono"],
                                     "ape"=>$_POST["ape"],
                                     "plantel"=>$_POST["plantel"],
                                     "licenciatura"=>$_POST["licenciatura"],
                                     "sexo"=>$_POST["sexo"],
                                     "direccion"=>$complemento,
                                     "estado"=>$complemento,
                                     "municipio"=>$complemento,
                                     "fuente"=>$_POST["fuente"],
                                     "colonia"=>$complemento);
                           // var_dump($datos);
                         $licenciatura=Datos::consultanombrelic($datos);
                         $plantel=Datos::consultanombreplantel($datos);
                         $info = DatosSTC::buscaCorreoExtension($datos);
                         $respuesta=Datos::registroAdmisionesmodel($datos);
                          $mail = new PHPMailer(true);
                          $mail->CharSet = 'UTF-8';
                          $mail->SMTPDebug = 0;
                          $mail ->isSMTP();
                          $mail ->Host='mail.reus.edu.mx';
                          $mail ->Port=465;
                          $mail ->SMTPAuth=true;
                          $mail ->SMTPSecure='ssl';
                          $mail ->Username='sistemas.unireu@reus.edu.mx';
                          $mail ->Password='Xi@,6}%u=Idg';

                          $mail ->setFrom('sistemas.unireu@reus.edu.mx');
                          $mail ->addAddress($info["correo"]);
                          $mail ->addReplyTo('extension.difusion.rectoria@gmail.com');
                          $mail->addCC('sistemas.unireu@reus.edu.mx');
                          $mail->addBCC('extension.difusion.rectoria@gmail.com');
                            
                          $mail ->isHTML(true);
                          $mail ->Subject='Enviado desde la página de Univerdad UNIREU www.reus.edu.mx';
                          $mail ->Body='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
                 

                          <html xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:v="urn:schemas-microsoft-com:vml" lang="es">
                          <head>
                          <!--[if gte mso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
                          <meta content="text/html; charset=utf-8" http-equiv="Content-Type"/>
                          <meta content="width=device-width" name="viewport"/>
                          <!--[if !mso]><!-->
                          <meta content="IE=edge" http-equiv="X-UA-Compatible"/>
                          <!--<![endif]-->
                          <title></title>
                          <!--[if !mso]><!-->
                          <link href="https://fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet" type="text/css"/>
                          <link href="https://fonts.googleapis.com/css?family=Lato" rel="stylesheet" type="text/css"/>
                          <link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet" type="text/css"/>
                          <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro" rel="stylesheet" type="text/css"/>
                          <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet" type="text/css"/>
                          <link href="https://fonts.googleapis.com/css?family=Bitter" rel="stylesheet" type="text/css"/>
                          <link href="https://fonts.googleapis.com/css?family=Ubuntu" rel="stylesheet" type="text/css"/>
                          <!--<![endif]-->
                          <style type="text/css">
                              body {
                                margin: 0;
                                padding: 0;
                              }

                              table,
                              td,
                              tr {
                                vertical-align: top;
                                border-collapse: collapse;
                              }

                              * {
                                line-height: inherit;
                              }

                              a[x-apple-data-detectors=true] {
                                color: inherit !important;
                                text-decoration: none !important;
                              }
                            </style>
                          <style id="media-query" type="text/css">
                              @media (max-width: 660px) {

                                .block-grid,
                                .col {
                                  min-width: 320px !important;
                                  max-width: 100% !important;
                                  display: block !important;
                                }

                                .block-grid {
                                  width: 100% !important;
                                }

                                .col {
                                  width: 100% !important;
                                }

                                .col>div {
                                  margin: 0 auto;
                                }

                                img.fullwidth,
                                img.fullwidthOnMobile {
                                  max-width: 100% !important;
                                }

                                .no-stack .col {
                                  min-width: 0 !important;
                                  display: table-cell !important;
                                }

                                .no-stack.two-up .col {
                                  width: 50% !important;
                                }

                                .no-stack .col.num2 {
                                  width: 16.6% !important;
                                }

                                .no-stack .col.num3 {
                                  width: 25% !important;
                                }

                                .no-stack .col.num4 {
                                  width: 33% !important;
                                }

                                .no-stack .col.num5 {
                                  width: 41.6% !important;
                                }

                                .no-stack .col.num6 {
                                  width: 50% !important;
                                }

                                .no-stack .col.num7 {
                                  width: 58.3% !important;
                                }

                                .no-stack .col.num8 {
                                  width: 66.6% !important;
                                }

                                .no-stack .col.num9 {
                                  width: 75% !important;
                                }

                                .no-stack .col.num10 {
                                  width: 83.3% !important;
                                }

                                .video-block {
                                  max-width: none !important;
                                }

                                .mobile_hide {
                                  min-height: 0px;
                                  max-height: 0px;
                                  max-width: 0px;
                                  display: none;
                                  overflow: hidden;
                                  font-size: 0px;
                                }

                                .desktop_hide {
                                  display: block !important;
                                  max-height: none !important;
                                }
                              }
                            </style>
                          </head>
                          <body class="clean-body" style="margin: 0; padding: 0; -webkit-text-size-adjust: 100%; background-color: #eceff4;">
                          <!--[if IE]><div class="ie-browser"><![endif]-->
                          <table bgcolor="#eceff4" cellpadding="0" cellspacing="0" class="nl-container" role="presentation" style="table-layout: fixed; vertical-align: top; min-width: 320px; border-spacing: 0; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background-color: #eceff4; width: 100%;" valign="top" width="100%">
                          <tbody>
                          <tr style="vertical-align: top;" valign="top">
                          <td style="word-break: break-word; vertical-align: top;" valign="top">
                          <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td align="center" style="background-color:#eceff4"><![endif]-->
                          <div style="background-color:transparent;overflow:hidden">
                          <div class="block-grid" style="min-width: 320px; max-width: 640px; overflow-wrap: break-word; word-wrap: break-word; word-break: break-word; Margin: 0 auto; width: 100%; background-color: transparent;">
                          <div style="border-collapse: collapse;display: table;width: 100%;background-color:transparent;">
                          <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:transparent;"><tr><td align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:640px"><tr class="layout-full-width" style="background-color:transparent"><![endif]-->
                          <!--[if (mso)|(IE)]><td align="center" width="640" style="background-color:transparent;width:640px; border-top: 0px solid transparent; border-left: 0px solid transparent; border-bottom: 0px solid transparent; border-right: 0px solid transparent;" valign="top"><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 0px; padding-left: 0px; padding-top:5px; padding-bottom:5px;"><![endif]-->
                          <div class="col num12" style="min-width: 320px; max-width: 640px; display: table-cell; vertical-align: top; width: 640px;">
                          <div style="width:100% !important;">
                          <!--[if (!mso)&(!IE)]><!-->
                          <div style="border-top:0px solid transparent; border-left:0px solid transparent; border-bottom:0px solid transparent; border-right:0px solid transparent; padding-top:5px; padding-bottom:5px; padding-right: 0px; padding-left: 0px;">
                          <!--<![endif]-->
                          <div></div>
                          <!--[if (!mso)&(!IE)]><!-->
                          </div>
                          <!--<![endif]-->
                          </div>
                          </div>
                          <!--[if (mso)|(IE)]></td></tr></table><![endif]-->
                          <!--[if (mso)|(IE)]></td></tr></table></td></tr></table><![endif]-->
                          </div>
                          </div>
                          </div>
                          <div style="background-color:transparent;overflow:hidden">
                          <div class="block-grid" style="min-width: 320px; max-width: 640px; overflow-wrap: break-word; word-wrap: break-word; word-break: break-word; Margin: 0 auto; width: 100%; background-color: transparent;">
                          <div style="border-collapse: collapse;display: table;width: 100%;background-color:transparent;">
                          <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:transparent;"><tr><td align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:640px"><tr class="layout-full-width" style="background-color:transparent"><![endif]-->
                          <!--[if (mso)|(IE)]><td align="center" width="640" style="background-color:transparent;width:640px; border-top: 0px solid transparent; border-left: 0px solid transparent; border-bottom: 0px solid transparent; border-right: 0px solid transparent;" valign="top"><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 0px; padding-left: 0px; padding-top:0px; padding-bottom:0px;"><![endif]-->
                          <div class="col num12" style="min-width: 320px; max-width: 640px; display: table-cell; vertical-align: top; width: 640px;">
                          <div style="width:100% !important;">
                          <!--[if (!mso)&(!IE)]><!-->
                          <div style="border-top:0px solid transparent; border-left:0px solid transparent; border-bottom:0px solid transparent; border-right:0px solid transparent; padding-top:0px; padding-bottom:0px; padding-right: 0px; padding-left: 0px;">
                          <!--<![endif]-->
                          <div align="center" class="img-container center fixedwidth" style="padding-right: 0px;padding-left: 0px;">
                          <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr style="line-height:0px"><td style="padding-right: 0px;padding-left: 0px;" align="center"><![endif]--><img align="center" alt="Alternate text" border="0" class="center fixedwidth" src="https://reus.edu.mx/View/images/
                          // " style="text-decoration: none; -ms-interpolation-mode: bicubic; height: auto; border: 0; width: 100%; max-width: 192px; display: block;" title="Alternate text" width="192"/>
                          <!--[if mso]></td></tr></table><![endif]-->
                          </div>
                          <!--[if (!mso)&(!IE)]><!-->
                          </div>
                          <!--<![endif]-->
                          </div>
                          </div>
                          <!--[if (mso)|(IE)]></td></tr></table><![endif]-->
                          <!--[if (mso)|(IE)]></td></tr></table></td></tr></table><![endif]-->
                          </div>
                          </div>
                          </div>
                          <div style="background-color:transparent;overflow:hidden">
                          <div class="block-grid" style="min-width: 320px; max-width: 640px; overflow-wrap: break-word; word-wrap: break-word; word-break: break-word; Margin: 0 auto; width: 100%; background-color: #ffffff;">
                          <div style="border-collapse: collapse;display: table;width: 100%;background-color:#ffffff;">
                          <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:transparent;"><tr><td align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:640px"><tr class="layout-full-width" style="background-color:#ffffff"><![endif]-->
                          <!--[if (mso)|(IE)]><td align="center" width="640" style="background-color:#ffffff;width:640px; border-top: 0px solid transparent; border-left: 0px solid transparent; border-bottom: 0px solid transparent; border-right: 0px solid transparent;" valign="top"><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 0px; padding-left: 0px; padding-top:0px; padding-bottom:0px;"><![endif]-->
                          <div class="col num12" style="min-width: 320px; max-width: 640px; display: table-cell; vertical-align: top; width: 640px;">
                          <div style="width:100% !important;">
                          <!--[if (!mso)&(!IE)]><!-->
                          <div style="border-top:0px solid transparent; border-left:0px solid transparent; border-bottom:0px solid transparent; border-right:0px solid transparent; padding-top:0px; padding-bottom:0px; padding-right: 0px; padding-left: 0px;">
                          <!--<![endif]-->
                          <table border="0" cellpadding="0" cellspacing="0" class="divider" role="presentation" style="table-layout: fixed; vertical-align: top; border-spacing: 0; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;" valign="top" width="100%">
                          <tbody>
                          <tr style="vertical-align: top;" valign="top">
                          <td class="divider_inner" style="word-break: break-word; vertical-align: top; min-width: 100%; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; padding-top: 0px; padding-right: 0px; padding-bottom: 0px; padding-left: 0px;" valign="top">
                          <table align="center" border="0" cellpadding="0" cellspacing="0" class="divider_content" height="40" role="presentation" style="table-layout: fixed; vertical-align: top; border-spacing: 0; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-top: 0px solid transparent; height: 40px; width: 100%;" valign="top" width="100%">
                          <tbody>
                          <tr style="vertical-align: top;" valign="top">
                          <td height="40" style="word-break: break-word; vertical-align: top; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;" valign="top"><span></span></td>
                          </tr>
                          </tbody>
                          </table>
                          </td>
                          </tr>
                          </tbody>
                          </table>
                          <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 25px; padding-left: 25px; padding-top: 0px; padding-bottom: 0px; font-family: Tahoma, Verdana, sans-serif"><![endif]-->
                          <div style="color:#555555;font-family:Tahoma, Verdana, Segoe, sans-serif;line-height:1.2;padding-top:0px;padding-right:25px;padding-bottom:0px;padding-left:25px;">
                          <div style="line-height: 1.2; font-size: 12px; font-family:Tahoma, Verdana, Segoe, sans-serif; color: #555555; mso-line-height-alt: 14px;">
                          <p style="font-size: 22px; line-height: 1.2; word-break: break-word; text-align: center; font-family: Tahoma, Verdana, Segoe, sans-serif; mso-line-height-alt: 26px; margin: 0;"><span style="font-size: 22px;"><strong>SE HA REGISTRADO UN NUEVO ASPIRANTE CON EL FOLIO '.$folio.' DESDE LA PÁGINA   </strong>wwww.reus.edu.mx</span></p>
                          </div>
                          </div>
                          <!--[if mso]></td></tr></table><![endif]-->
                          <table border="0" cellpadding="0" cellspacing="0" class="divider" role="presentation" style="table-layout: fixed; vertical-align: top; border-spacing: 0; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;" valign="top" width="100%">
                          <tbody>
                          <tr style="vertical-align: top;" valign="top">
                          <td class="divider_inner" style="word-break: break-word; vertical-align: top; min-width: 100%; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; padding-top: 0px; padding-right: 0px; padding-bottom: 0px; padding-left: 0px;" valign="top">
                          <table align="center" border="0" cellpadding="0" cellspacing="0" class="divider_content" height="20" role="presentation" style="table-layout: fixed; vertical-align: top; border-spacing: 0; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-top: 0px solid transparent; height: 20px; width: 100%;" valign="top" width="100%">
                          <tbody>
                          <tr style="vertical-align: top;" valign="top">
                          <td height="20" style="word-break: break-word; vertical-align: top; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;" valign="top"><span></span></td>
                          </tr>
                          </tbody>
                          </table>
                          </td>
                          </tr>
                          </tbody>
                          </table>
                          <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 25px; padding-left: 25px; padding-top: 5px; padding-bottom: 0px; font-family:Tahoma, sans-serif"><![endif]-->
                          <div style="color:#555555;font-family:Tahoma, sans-serif;line-height:1.2;padding-top:5px;padding-right:25px;padding-bottom:0px;padding-left:25px;">
                          <div style="line-height: 1.2; font-size: 12px; font-family:Tahoma, sans-serif; color: #555555; mso-line-height-alt: 14px;">
                          <p style="font-size: 16px; line-height: 1.2; word-break: break-word; text-align: justify; font-family:Tahoma, sans-serif; mso-line-height-alt: 19px; margin: 0;"><span style="font-size: 16px;">Se registró un nuevo aspirante para su seguimiento con los siguientes datos:</span></p>
                          </div>
                          </div>
                          <!--[if mso]></td></tr></table><![endif]-->
                          <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 25px; padding-left: 25px; padding-top: 5px; padding-bottom: 0px; font-family: Tahoma, sans-serif"><![endif]-->
                          <div style="color:#555555;font-family: Tahoma, sans-serif;line-height:1.2;padding-top:5px;padding-right:25px;padding-bottom:0px;padding-left:25px;">
                          <div style="line-height: 1.2; font-size: 12px; font-family:Tahoma, sans-serif; color: #555555; mso-line-height-alt: 14px;">
                          <p style="font-size: 16px; line-height: 1.2; word-break: break-word; text-align: center; font-family: Tahoma, sans-serif; mso-line-height-alt: 19px; margin: 0;"><span style="font-size: 16px;"></span></p>
                          </div>
                          </div>
                          <!--[if mso]></td></tr></table><![endif]-->
                          <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 25px; padding-left: 25px; padding-top: 5px; padding-bottom: 5px; font-family: Arial, sans-serif"><![endif]-->
                          <div style="color:#555555;font-family:Helvetica, Arial, sans-serif;line-height:1.2;padding-top:5px;padding-right:25px;padding-bottom:5px;padding-left:25px;">
                          <div style="line-height: 1.2; font-size: 12px; font-family:Helvetica, Arial, sans-serif; color: #555555; mso-line-height-alt: 14px;">
                          <p style="font-size: 22px; line-height: 1.2; word-break: break-word; text-align: center; font-family: Helvetica, Arial, sans-serif; mso-line-height-alt: 26px; margin: 0;"><span style="font-size: 22px;"> <strong>'.$_POST["nombre"].'</strong></span></p>
                          </div>
                          </div>
                          <!--[if mso]></td></tr></table><![endif]-->
                          <table border="0" cellpadding="0" cellspacing="0" class="divider" role="presentation" style="table-layout: fixed; vertical-align: top; border-spacing: 0; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;" valign="top" width="100%">
                          <tbody>
                          <tr style="vertical-align: top;" valign="top">
                          <td class="divider_inner" style="word-break: break-word; vertical-align: top; min-width: 100%; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; padding-top: 0px; padding-right: 0px; padding-bottom: 0px; padding-left: 0px;" valign="top">
                          <table align="center" border="0" cellpadding="0" cellspacing="0" class="divider_content" height="35" role="presentation" style="table-layout: fixed; vertical-align: top; border-spacing: 0; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-top: 0px solid transparent; height: 35px; width: 100%;" valign="top" width="100%">
                          <tbody>
                          <tr style="vertical-align: top;" valign="top">
                          <td height="35" style="word-break: break-word; vertical-align: top; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;" valign="top"><span></span></td>
                          </tr>
                          </tbody>
                          </table>
                          </td>
                          </tr>
                          </tbody>
                          </table>
                          <!--[if (!mso)&(!IE)]><!-->
                          </div>
                          <!--<![endif]-->
                          </div>
                          </div>
                          <!--[if (mso)|(IE)]></td></tr></table><![endif]-->
                          <!--[if (mso)|(IE)]></td></tr></table></td></tr></table><![endif]-->
                          </div>
                          </div>
                          </div>
                          <div style="background-color:transparent;overflow:hidden">
                          <div class="block-grid two-up no-stack" style="min-width: 320px; max-width: 640px; overflow-wrap: break-word; word-wrap: break-word; word-break: break-word; Margin: 0 auto; width: 100%; background-color: #ffffff;">
                          <div style="border-collapse: collapse;display: table;width: 100%;background-color:#ffffff;">
                          <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:transparent;"><tr><td align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:640px"><tr class="layout-full-width" style="background-color:#ffffff"><![endif]-->
                          <!--[if (mso)|(IE)]><td align="center" width="320" style="background-color:#ffffff;width:320px; border-top: 0px solid transparent; border-left: 0px solid transparent; border-bottom: 0px solid transparent; border-right: 0px solid transparent;" valign="top"><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 0px; padding-left: 0px; padding-top:0px; padding-bottom:0px;"><![endif]-->
                          <div class="col num6" style="display: table-cell; vertical-align: top; max-width: 320px; min-width: 318px; width: 320px;">
                          <div style="width:100% !important;">
                          <!--[if (!mso)&(!IE)]><!-->
                          <div style="border-top:0px solid transparent; border-left:0px solid transparent; border-bottom:0px solid transparent; border-right:0px solid transparent; padding-top:0px; padding-bottom:0px; padding-right: 0px; padding-left: 0px;">
                          <!--<![endif]-->
                          <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 10px; padding-left: 10px; padding-top: 5px; padding-bottom: 5px; font-family: Arial, sans-serif"><![endif]-->
                          <div style="color:#555555;font-family:Arial, Helvetica Neue, Helvetica, sans-serif;line-height:1.2;padding-top:5px;padding-right:10px;padding-bottom:5px;padding-left:10px;">
                          <div style="line-height: 1.2; font-size: 12px; color: #555555; font-family: Arial, Helvetica Neue, Helvetica, sans-serif; mso-line-height-alt: 14px;">
                          <p style="font-size: 15px; line-height: 1.2; word-break: break-word; text-align: right; mso-line-height-alt: 18px; margin: 0;"><span style="font-size: 15px;">Correo:</span></p>
                          </div>
                          </div>
                          <!--[if mso]></td></tr></table><![endif]-->
                          <!--[if (!mso)&(!IE)]><!-->
                          </div>
                          <!--<![endif]-->
                          </div>
                          </div>
                          <!--[if (mso)|(IE)]></td></tr></table><![endif]-->
                          <!--[if (mso)|(IE)]></td><td align="center" width="320" style="background-color:#ffffff;width:320px; border-top: 0px solid transparent; border-left: 0px solid transparent; border-bottom: 0px solid transparent; border-right: 0px solid transparent;" valign="top"><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 0px; padding-left: 0px; padding-top:0px; padding-bottom:0px;"><![endif]-->
                          <div class="col num6" style="display: table-cell; vertical-align: top; max-width: 320px; min-width: 318px; width: 320px;">
                          <div style="width:100% !important;">
                          <!--[if (!mso)&(!IE)]><!-->
                          <div style="border-top:0px solid transparent; border-left:0px solid transparent; border-bottom:0px solid transparent; border-right:0px solid transparent; padding-top:0px; padding-bottom:0px; padding-right: 0px; padding-left: 0px;">
                          <!--<![endif]-->
                          <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 10px; padding-left: 10px; padding-top: 5px; padding-bottom: 5px; font-family: Arial, sans-serif"><![endif]-->
                          <div style="color:#555555;font-family:Arial, Helvetica Neue, Helvetica, sans-serif;line-height:1.2;padding-top:5px;padding-right:10px;padding-bottom:5px;padding-left:10px;">
                          <div style="line-height: 1.2; font-size: 12px; color: #555555; font-family: Arial, Helvetica Neue, Helvetica, sans-serif; mso-line-height-alt: 14px;">
                          <p style="font-size: 14px; line-height: 1.2; word-break: break-word; text-align: left; mso-line-height-alt: 17px; margin: 0;"><strong><span style="font-size: 15px;">'.$_POST["email"].'</span></strong></p>
                          </div>
                          </div>
                          <!--[if mso]></td></tr></table><![endif]-->
                          <!--[if (!mso)&(!IE)]><!-->
                          </div>
                          <!--<![endif]-->
                          </div>
                          </div>
                          <!--[if (mso)|(IE)]></td></tr></table><![endif]-->
                          <!--[if (mso)|(IE)]></td></tr></table></td></tr></table><![endif]-->
                          </div>
                          </div>
                          </div>
                          <div style="background-color:transparent;overflow:hidden">
                          <div class="block-grid two-up no-stack" style="min-width: 320px; max-width: 640px; overflow-wrap: break-word; word-wrap: break-word; word-break: break-word; Margin: 0 auto; width: 100%; background-color: #ffffff;">
                          <div style="border-collapse: collapse;display: table;width: 100%;background-color:#ffffff;">
                          <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:transparent;"><tr><td align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:640px"><tr class="layout-full-width" style="background-color:#ffffff"><![endif]-->
                          <!--[if (mso)|(IE)]><td align="center" width="320" style="background-color:#ffffff;width:320px; border-top: 0px solid transparent; border-left: 0px solid transparent; border-bottom: 0px solid transparent; border-right: 0px solid transparent;" valign="top"><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 0px; padding-left: 0px; padding-top:0px; padding-bottom:0px;"><![endif]-->
                          <div class="col num6" style="display: table-cell; vertical-align: top; max-width: 320px; min-width: 318px; width: 320px;">
                          <div style="width:100% !important;">
                          <!--[if (!mso)&(!IE)]><!-->
                          <div style="border-top:0px solid transparent; border-left:0px solid transparent; border-bottom:0px solid transparent; border-right:0px solid transparent; padding-top:0px; padding-bottom:0px; padding-right: 0px; padding-left: 0px;">
                          <!--<![endif]-->
                          <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 10px; padding-left: 10px; padding-top: 5px; padding-bottom: 5px; font-family: Arial, sans-serif"><![endif]-->
                          <div style="color:#555555;font-family:Arial, Helvetica Neue, Helvetica, sans-serif;line-height:1.2;padding-top:5px;padding-right:10px;padding-bottom:5px;padding-left:10px;">
                          <div style="line-height: 1.2; font-size: 12px; color: #555555; font-family: Arial, Helvetica Neue, Helvetica, sans-serif; mso-line-height-alt: 14px;">
                          <p style="font-size: 15px; line-height: 1.2; word-break: break-word; text-align: right; mso-line-height-alt: 18px; margin: 0;"><span style="font-size: 15px;">Teléfono:</span></p>
                          </div>
                          </div>
                          <!--[if mso]></td></tr></table><![endif]-->
                          <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 10px; padding-left: 10px; padding-top: 5px; padding-bottom: 5px; font-family: Arial, sans-serif"><![endif]-->
                          <div style="color:#555555;font-family:Arial, Helvetica Neue, Helvetica, sans-serif;line-height:1.2;padding-top:5px;padding-right:10px;padding-bottom:5px;padding-left:10px;">
                          <div style="line-height: 1.2; font-size: 12px; color: #555555; font-family: Arial, Helvetica Neue, Helvetica, sans-serif; mso-line-height-alt: 14px;">
                          <p style="font-size: 15px; line-height: 1.2; word-break: break-word; text-align: right; mso-line-height-alt: 18px; margin: 0;"><span style="font-size: 15px;">Plantel:</span></p>
                          </div>
                          </div>
                          <!--[if mso]></td></tr></table><![endif]-->
                          <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 10px; padding-left: 10px; padding-top: 5px; padding-bottom: 5px; font-family: Arial, sans-serif"><![endif]-->
                          <div style="color:#555555;font-family:Arial, Helvetica Neue, Helvetica, sans-serif;line-height:1.2;padding-top:5px;padding-right:10px;padding-bottom:5px;padding-left:10px;">
                          <div style="line-height: 1.2; font-size: 12px; color: #555555; font-family: Arial, Helvetica Neue, Helvetica, sans-serif; mso-line-height-alt: 14px;">
                          <p style="font-size: 15px; line-height: 1.2; word-break: break-word; text-align: right; mso-line-height-alt: 18px; margin: 0;"><span style="font-size: 15px;">Licenciatura Interesada:</span></p>
                          </div>
                          </div>
                          <!--[if mso]></td></tr></table><![endif]-->
                          <!--[if (!mso)&(!IE)]><!-->
                          </div>
                          <!--<![endif]-->
                          </div>
                          </div>
                          <!--[if (mso)|(IE)]></td></tr></table><![endif]-->
                          <!--[if (mso)|(IE)]></td><td align="center" width="320" style="background-color:#ffffff;width:320px; border-top: 0px solid transparent; border-left: 0px solid transparent; border-bottom: 0px solid transparent; border-right: 0px solid transparent;" valign="top"><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 0px; padding-left: 0px; padding-top:0px; padding-bottom:0px;"><![endif]-->
                          <div class="col num6" style="display: table-cell; vertical-align: top; max-width: 320px; min-width: 318px; width: 320px;">
                          <div style="width:100% !important;">
                          <!--[if (!mso)&(!IE)]><!-->
                          <div style="border-top:0px solid transparent; border-left:0px solid transparent; border-bottom:0px solid transparent; border-right:0px solid transparent; padding-top:0px; padding-bottom:0px; padding-right: 0px; padding-left: 0px;">
                          <!--<![endif]-->
                          <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 10px; padding-left: 10px; padding-top: 5px; padding-bottom: 5px; font-family: Arial, sans-serif"><![endif]-->
                          <div style="color:#555555;font-family:Arial, Helvetica Neue, Helvetica, sans-serif;line-height:1.2;padding-top:5px;padding-right:10px;padding-bottom:5px;padding-left:10px;">
                          <div style="line-height: 1.2; font-size: 12px; color: #555555; font-family: Arial, Helvetica Neue, Helvetica, sans-serif; mso-line-height-alt: 14px;">
                          <p style="font-size: 14px; line-height: 1.2; word-break: break-word; text-align: left; mso-line-height-alt: 17px; margin: 0;"><strong><span style="font-size: 15px;">'.$_POST["telefono"].'</span></strong></p>
                          </div>
                          </div>
                          <!--[if mso]></td></tr></table><![endif]-->
                          <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 10px; padding-left: 10px; padding-top: 5px; padding-bottom: 5px; font-family: Arial, sans-serif"><![endif]-->
                          <div style="color:#555555;font-family:Arial, Helvetica Neue, Helvetica, sans-serif;line-height:1.2;padding-top:5px;padding-right:10px;padding-bottom:5px;padding-left:10px;">
                          <div style="line-height: 1.2; font-size: 12px; color: #555555; font-family: Arial, Helvetica Neue, Helvetica, sans-serif; mso-line-height-alt: 14px;">
                          <p style="font-size: 14px; line-height: 1.2; word-break: break-word; text-align: left; mso-line-height-alt: 17px; margin: 0;"><strong><span style="font-size: 15px;">'.$plantel["nombre"].'</span></strong></p>
                          </div>
                          </div>
                          <!--[if mso]></td></tr></table><![endif]-->
                          <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 10px; padding-left: 10px; padding-top: 5px; padding-bottom: 5px; font-family: Arial, sans-serif"><![endif]-->
                          <div style="color:#555555;font-family:Arial, Helvetica Neue, Helvetica, sans-serif;line-height:1.2;padding-top:5px;padding-right:10px;padding-bottom:5px;padding-left:10px;">
                          <div style="line-height: 1.2; font-size: 12px; color: #555555; font-family: Arial, Helvetica Neue, Helvetica, sans-serif; mso-line-height-alt: 14px;">
                          <p style="font-size: 14px; line-height: 1.2; word-break: break-word; text-align: left; mso-line-height-alt: 17px; margin: 0;"><strong><span style="font-size: 15px;">'.$licenciatura["licenciatura"].'</span></strong></p>
                          </div>
                          </div>
                          <!--[if mso]></td></tr></table><![endif]-->
                          <!--[if (!mso)&(!IE)]><!-->
                          </div>
                          <!--<![endif]-->
                          </div>
                          </div>
                          <!--[if (mso)|(IE)]></td></tr></table><![endif]-->
                          <!--[if (mso)|(IE)]></td></tr></table></td></tr></table><![endif]-->
                          </div>
                          </div>
                          </div>
                          <div style="background-color:transparent;overflow:hidden">
                          <div class="block-grid" style="min-width: 320px; max-width: 640px; overflow-wrap: break-word; word-wrap: break-word; word-break: break-word; Margin: 0 auto; width: 100%; background-color: #ffffff;">
                          <div style="border-collapse: collapse;display: table;width: 100%;background-color:#ffffff;">
                          <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:transparent;"><tr><td align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:640px"><tr class="layout-full-width" style="background-color:#ffffff"><![endif]-->
                          <!--[if (mso)|(IE)]><td align="center" width="640" style="background-color:#ffffff;width:640px; border-top: 0px solid transparent; border-left: 0px solid transparent; border-bottom: 0px solid transparent; border-right: 0px solid transparent;" valign="top"><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 0px; padding-left: 0px; padding-top:0px; padding-bottom:0px;"><![endif]-->
                          <div class="col num12" style="min-width: 320px; max-width: 640px; display: table-cell; vertical-align: top; width: 640px;">
                          <div style="width:100% !important;">
                          <!--[if (!mso)&(!IE)]><!-->
                          <div style="border-top:0px solid transparent; border-left:0px solid transparent; border-bottom:0px solid transparent; border-right:0px solid transparent; padding-top:0px; padding-bottom:0px; padding-right: 0px; padding-left: 0px;">
                          <!--<![endif]-->
                          <table border="0" cellpadding="0" cellspacing="0" class="divider" role="presentation" style="table-layout: fixed; vertical-align: top; border-spacing: 0; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;" valign="top" width="100%">
                          <tbody>
                          <tr style="vertical-align: top;" valign="top">
                          <td class="divider_inner" style="word-break: break-word; vertical-align: top; min-width: 100%; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; padding-top: 0px; padding-right: 0px; padding-bottom: 0px; padding-left: 0px;" valign="top">
                          <table align="center" border="0" cellpadding="0" cellspacing="0" class="divider_content" height="35" role="presentation" style="table-layout: fixed; vertical-align: top; border-spacing: 0; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-top: 0px solid transparent; height: 35px; width: 100%;" valign="top" width="100%">
                          <tbody>
                          <tr style="vertical-align: top;" valign="top">
                          <td height="35" style="word-break: break-word; vertical-align: top; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;" valign="top"><span></span></td>
                          </tr>
                          </tbody>
                          </table>
                          </td>
                          </tr>
                          </tbody>
                          </table>
                          <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding-right: 25px; padding-left: 25px; padding-top: 5px; padding-bottom: 0px; font-family: Arial, sans-serif"><![endif]-->
                          <div style="color:#555555;font-family: Helvetica, Arial, sans-serif;line-height:1.2;padding-top:5px;padding-right:25px;padding-bottom:0px;padding-left:25px;">
                          <div style="line-height: 1.2; font-size: 12px; font-family: Helvetica, Arial, sans-serif; color: #555555; mso-line-height-alt: 14px;">
                          <p style="font-size: 16px; line-height: 1.2; word-break: break-word; text-align: center; font-family:Helvetica, Arial, sans-serif; mso-line-height-alt: 19px; margin: 0;"><span style="font-size: 16px;"><span style="font-size: 10px;">POR FAVOR INGRESA A LA APLICACIÓN EN EL SIGUIENTE LINK PARA VALIDAR LA SOLICITUD : <a href="https://reus.edu.mx/Admin/" rel="noopener" style="text-decoration: underline; color: #0068A5;" target="_blank" title="SISREU"><strong>AQUÍ</strong></a></span><br/></span></p>
                          </div>
                          </div>
                          <!--[if mso]></td></tr></table><![endif]-->
                          <!--[if (!mso)&(!IE)]><!-->
                          </div>
                          <!--<![endif]-->
                          </div>
                          </div>
                          <!--[if (mso)|(IE)]></td></tr></table><![endif]-->
                          <!--[if (mso)|(IE)]></td></tr></table></td></tr></table><![endif]-->
                          </div>
                          </div>
                          </div>
                          <!--[if (mso)|(IE)]></td></tr></table><![endif]-->
                          </td>
                          </tr>
                          </tbody>
                          </table>
                          <!--[if (IE)]></div><![endif]-->
                          </body>
                          </html>';

                            # C O R R E O  ###########################################################
                           if ($mail->send()) {                
                                echo '<script>window.location="OkAdmisiones";</script>';
                           }
                           else{
                               echo '<script>window.location="ErrorAdmisiones";</script>';
                           } 

                  }
                  else{
                    echo '<script>window.location="ErrorNacimiento";</script>'; 
                  }
                  
               }
               else{
                echo '<script>window.location="ErrorTelefono";</script>';
               }
            }
            else{
              echo '<script>window.location="ErrorApellidos";</script>';
            }
          }
          else{
            echo '<script>window.location="ErrorNombre";</script>';
          }
        }
        else{
          echo '<script>window.location="ErrorEmail";</script>';
        }
      }
     
    }

    

    public function test(){
      if(isset($_POST["guardatest"])){
        $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {           
          if (isset($_POST["nombre"])) {
            if (isset($_POST["procedencia"])) {
                if (preg_match("/^[0-9]{10}$/", $_POST["telefono"])) {

                  $datos=array("test1"=>$_POST["exampleRadios"],
                           "test2"=>$_POST["exampleRadios2"],
                           "test3"=>$_POST["exampleRadios3"],
                           "test4"=>$_POST["exampleRadios4"],
                           "test5"=>$_POST["exampleRadios5"],
                           "test6"=>$_POST["exampleRadios6"],
                           "test7"=>$_POST["exampleRadios7"],
                           "test8"=>$_POST["exampleRadios8"],
                           "test9"=>$_POST["exampleRadios9"], 
                           "test10"=>$_POST["exampleRadios10"],
                           "test11"=>$_POST["exampleRadios11"],
                           "test12"=>$_POST["exampleRadios12"],
                           "test13"=>$_POST["exampleRadios13"],
                           "test14"=>$_POST["exampleRadios14"],
                           "test15"=>$_POST["exampleRadios15"],
                           "test16"=>$_POST["exampleRadios16"], 
                           "test17"=>$_POST["exampleRadios17"],
                           "test18"=>$_POST["exampleRadios18"],
                           "test19"=>$_POST["exampleRadios19"],
                           "test20"=>$_POST["exampleRadios20"],
                           "test21"=>$_POST["exampleRadios21"],
                           "test22"=>$_POST["exampleRadios22"],
                           "test23"=>$_POST["exampleRadios23"],
                           "test24"=>$_POST["exampleRadios24"],
                           "test25"=>$_POST["exampleRadios25"],
                           "test26"=>$_POST["exampleRadios26"],
                           "test28"=>$_POST["exampleRadios28"],
                           "test27"=>$_POST["exampleRadios27"],
                           "test29"=>$_POST["exampleRadios29"],
                           "test30"=>$_POST["exampleRadios30"],
                           "test31"=>$_POST["exampleRadios31"],
                            "test32"=>$_POST["exampleRadios32"],
                             "test33"=>$_POST["exampleRadios33"],
                              "test34"=>$_POST["exampleRadios34"],
                               "test35"=>$_POST["exampleRadios35"],
                                "test36"=>$_POST["exampleRadios36"],
                                 "test37"=>$_POST["exampleRadios37"],
                                  "test38"=>$_POST["exampleRadios38"],
                                   "test39"=>$_POST["exampleRadios39"],
                                    "test40"=>$_POST["exampleRadios40"],
                           "nombre"=>$_POST["nombre"],
                           "correo"=>$_POST["email"],
                           "telefono"=>$_POST["telefono"],
                           "procedencia"=>$_POST["procedencia"]);
                           
                           $p1="1";
                           $p2="2";
                           $p3="3";
                           $p4="4";
                           $p5="5";
                           $p6="6";
                           $p7="7";
                           $p8="8";
                           $p9="9";
                           $p10="10";
                           $p11="11";
                           $p12="12";
                           $p13="13";
                           $p14="14";
                           $p15="15";
                           $p16="16";
                           $p17="17";
                           $p18="18";
                           $p19="19";
                           $p20="20";
                           $p21="21";
                           $p22="22";
                           $p23="23";
                           $p24="24";
                           $p25="25";
                           $p26="26";
                           $p27="27";
                           $p28="28";
                           $p29="29";
                           $p30="30";
                           $p40="40";
                           $p31="31";
                           $p32="32";
                           $p33="33";
                           $p34="34";
                           $p35="35";
                           $p36="36";
                           $p37="37";
                           $p38="38";
                           $p39="39";

                     
             $area1 = array("test1"=>$p4,
                            "test8"=>$p9,
                            "test9"=>$p9,
                            "test16"=>$p9,
                            "test17"=>$p9,
                            "test21"=>$p9,
                            "test28"=>$p12,
                            "test29"=>$p20,
                            "test36"=>$p28,
                            "test37"=>$p31);

             $area2 = array("test2"=>$p6,
                            "test7"=>$p13,
                            "test10"=>$p13,
                            "test15"=>$p13,
                            "test18"=>$p13,
                            "test22"=>$p13,
                            "test27"=>$p23,
                            "test30"=>$p25,
                            "test35"=>$p34,
                            "test38"=>$p37);

             $area3 = array("test3"=>$p3,
                            "test6"=>$p6,
                            "test11"=>$p11,
                            "test14"=>$p14,
                            "test19"=>$p19,
                            "test26"=>$p26,
                            "test31"=>$p31,
                            "test34"=>$p34,
                            "test39"=>$p33,
                            "test23"=>$p23);

             $area4 = array("test4"=>$p4,
                            "test5"=>$p5,
                            "test12"=>$p12,
                            "test13"=>$p13,
                            "test20"=>$p20,
                            "test25"=>$p25,
                            "test32"=>$p32,
                            "test33"=>$p33,
                            "test40"=>$p40,
                            "test24"=>$p24);
                            
                $comparacionArea1 = array_intersect_assoc($datos, $area1);
                $comparacionArea2 = array_intersect_assoc($datos, $area2);
                $comparacionArea3 = array_intersect_assoc($datos, $area3);
                $comparacionArea4 = array_intersect_assoc($datos, $area4);
               

                  $cantidadArea1=count($comparacionArea1); 
                  $cantidadArea2=count($comparacionArea2); 
                  $cantidadArea3=count($comparacionArea3); 
                  $cantidadArea4=count($comparacionArea4); 
                
                  $datos["cantidadArea1"] = $cantidadArea1;
                  $datos["cantidadArea2"] = $cantidadArea2;
                  $datos["cantidadArea3"] = $cantidadArea3;
                  $datos["cantidadArea4"] = $cantidadArea4;

                 $todo = array('uno' => $cantidadArea1, 'dos' => $cantidadArea2, 'tres' => $cantidadArea3, 'cuatro' => $cantidadArea4);
                 $suma = array_sum($todo);

            if(isset($cantidadArea1) AND isset($cantidadArea2) AND isset($cantidadArea3) AND isset($cantidadArea4)){



            if ($cantidadArea1 > $cantidadArea2 AND $cantidadArea1 > $cantidadArea3 AND $cantidadArea1 > $cantidadArea4) {
                 
                  $datostest = array('nombre' => $_POST["nombre"], "correo"=>$_POST["email"], "telefono"=>$_POST["telefono"], "procedencia"=>$_POST["procedencia"], 'cantidadArea1' => $cantidadArea1, 'cantidadArea2' => $cantidadArea2, 'cantidadArea3' => $cantidadArea3, 'cantidadArea4' => $cantidadArea4);

                   $respuesta = Datos::resultadoTest($datostest);
                   if($respuesta == "success"){
                    echo "SE GUARDÓ EN LA BASE DE DATOS";
                    }else{
                        echo "ERROR AL GUARDAR";
                    }
                   $correo = "extension.difusion@reus.edu.mx". ", ";
                   $correo .= $_POST["email"];
                   $asunto = "RESULTADO DE TEST VOCACIONAL";
                   $mensaje = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
      
      <title>RESULTADO DE TEST VOCACIONAL AL ASPIRANTE '.$_POST["nombre"].'</title>
      <style type="text/css">
      body {
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       margin:0 !important;
       width: 100% !important;
       -webkit-text-size-adjust: 100% !important;
       -ms-text-size-adjust: 100% !important;
       -webkit-font-smoothing: antialiased !important;
     }
     .tableContent img {
       border: 0 !important;
       display: block !important;
       outline: none !important;
     }
     a{
      color:#382F2E;
    }

    p, h1{
      color:#382F2E;
      margin:0;
    }
    p{
      text-align:left;
      color:#999999;
      font-size:14px;
      font-weight:normal;
      line-height:19px;
    }

    a.link1{
      color:#382F2E;
    }
    a.link2{
      font-size:16px;
      text-decoration:none;
      color:#ffffff;
    }

    h2{
      text-align:left;
       color:#222222; 
       font-size:19px;
      font-weight:normal;
    }
    div,p,ul,h1{
      margin:0;
    }

    .bgBody{
      background: #ffffff;
    }
    .bgItem{
      background: #ffffff;
    }
  
@media only screen and (max-width:480px)
    
{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
    td[class="left_pad"] 
  {
      padding-left:15px !important;
      padding-right:15px !important;
  }
     
}
  
@media only screen and (max-width:540px) 

{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
  .font {
    font-size:18px !important;
    line-height:22px !important;
    
    }
    .font1 {
    font-size:18px !important;
    line-height:22px !important;
    
    }
}

    </style>

<script type="colorScheme" class="swatch active">
{
    "name":"Default",
    "bgBody":"ffffff",
    "link":"382F2E",
    "color":"999999",
    "bgItem":"ffffff",
    "title":"222222"
}
</script>

  </head>
  <body paddingwidth="0" paddingheight="0"   style="padding-top: 0; padding-bottom: 0; padding-top: 0; padding-bottom: 0; background-repeat: repeat; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased;" offset="0" toppadding="0" leftpadding="0">

<p>&nbsp;</p>
<p>&nbsp;</p>
<!-- [if mso]>
<style type="text/css">
td,span,a{font-family: Arial, sans-serif !important;}
</style>
<![endif]--><!-- [if gte mso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
<table id="mainStructure" style="background-color: #ffffff;" border="0" width="100%" cellspacing="0" cellpadding="0">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-1 (LOGO AND MENU) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content container-->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="middle"><a style="font-size: inherit; text-decoration: none;" ><img style="max-width: 240px; display: block; margin-left: auto; margin-right: auto;" src="https://reus.edu.mx/View/images/logo4" alt="logo" width="100" border="0" hspace="0" vspace="0" /></a><!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="height: 1px; border-spacing: 0px; width: 20px;" border="0" width="20" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td class="h-20" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]--></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content container--> <!-- start space -->
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-1 (LOGO AND MENU) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-2 (LOGO/CONTENT AND BUTTON) --> <!--START LAYOUT-8 (CONTENT / BIG IMAGE) -->
<tbody>
<tr>
<td class="container" style="background-color: #022036; background-size: cover !important; background-position: 50% 0% !important; background-repeat: no-repeat !important;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- start big image -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td class="image-full-width" style="width: 560px;" align="center" valign="top" width="560"><a style="font-size: inherit; text-decoration: none;" ><H1 style="color: #FFFF; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;"> TEST VOCACIONAL REU</H1></a></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-8 (CONTENT / BIG IMAGE) --> <!--END LAYOUT-2 (LOGO/CONTENT AND BUTTON) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-3 (HEADING/CONTENT) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="40">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" >Hola!! <strong>'.$_POST["nombre"].'</strong></a></span></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Email:</span> '.$_POST["email"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Teléfono:</span> '.$_POST["telefono"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Bachillerato:</span> '.$_POST["procedencia"].'</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 17px; line-height: 24px; color: #888888; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Estamos felices de darte el resultado de tu test vocacional. <strong>Siempre estaremos a un mensaje de distancia para ayudarte.</strong></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H6>SEGÚN LAS RESPUESTA PERTENECES AL ÁREA VOCACIONAL 1, INTEGRAN LAS LICENCIATURAS EN:</H6></a></span></td>
</tr>

<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H4>DISEÑO GRÁFICO, COMUNICACIÓN Y CIENCIAS DE LA COMUNICACIÓN</H4></a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content --> <!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-3 (HEADING/CONTENT) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-5 ( 2-COL FEATURE 2 )-->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--END LAYOUT-11 (2-COL IMAGE-LEFT / TEXT-RIGHT / BUTTON ) --></table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center"><!-- start content container-->
<tbody>
<tr>
<td valign="top">
<table class="auto-center-all" dir="rtl" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="50">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table dir="rtl" border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table class="full-width" dir="ltr" style="width: 230px;" border="0" width="230" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td style="width: 210px;" align="center" valign="top" width="210"><a style="font-size: inherit; text-decoration: none;" href="https://www.salesup.com/plantillas-correo.shtml"> <img style="max-width: 210px; display: block !important;" src="#" alt="images/set3-image11" width="210" /> </a></td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="min-width: 30px; height: 1px; border-spacing: 0px; width: 30px;" border="0" width="30" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td class="h-30" style="display: block; font-size: 0px; line-height: 0; border-collapse: collapse; width: 30px;" width="30" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table dir="ltr" style="width: 300px;" border="0" width="300" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="padding-left: 10px; padding-right: 10px;" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="font-size: 26px; line-height: 30px; color: #333333; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #333333; font-weight: bold; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-weight: normal; font-size: inherit; line-height: 26px; text-decoration: none;" href="https://cutt.ly/RhMGi5i">LIC. DIANA CRUZ</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="5">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; color: #52d2a9; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #52d2a9; font-size: inherit; line-height: 24px;">Tu Asesor Asignado</span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Puedes contactarme v&iacute;a <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> para resolver cualquier inquietud.</td>
</tr>
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">( <a href="https://cutt.ly/RhMGi5i">Aqu&iacute;</a> como hacer un link <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> )</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --> <!-- start button border -->
<tr>
<td style="padding-bottom: 10px;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="border-radius: 24px; border: 1px solid #ffffff; background-color: #52d2a9;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 25px; padding-right: 5px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><a class="buttonW-a" style="border: 15px; font-family: sans-serif; font-size: 13px; line-height: 1.1; text-align: center; text-decoration: none; display: block; border-radius: 3px; font-weight: bold;" href="https://api.whatsapp.com/send?phone=529981234455&amp;text=Hola%20quiero%20informes"><img style="max-width: 30px; display: block !important;" src="https://lh3.googleusercontent.com/-_-cgF4CCkaE/W6KY-2QgOVI/AAAAAAAAFBY/GTpnpqOyQdwFG13J5DWUFLZZkdEYlOg2ACL0BGAYYCw/h32/2018-09-19.png" alt="set3-icon2_circle-googleplus" width="20" border="0" hspace="0" vspace="0" /></a></td>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 5px; padding-right: 25px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><span style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px;"> <a style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px; text-decoration: none;" href="https://cutt.ly/RhMGi5i"> Quiero contactarte </a> </span></td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end button border --></tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content container--></tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-13 ( 3-COL ICON / TEXT )  --> <!--END LAYOUT-13 ( 3-COL ICON / TEXT ) --></table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-15 ( SOCIAL ICON )  -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --> <!-- start social icon -->
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table style="margin: 0 auto;" border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.facebook.com/unireu.mx/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-T3QL7b0Hk6Q/W194VPNqqhI/AAAAAAAAEoo/ENlWzMRQOpMw5lvRWSMfs-WMYG7OIWTgACK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-facebook" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://twitter.com/uni_reu"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-yLEUWJXI-Fw/W194XFv-OWI/AAAAAAAAEos/SKzdZfaw4VoSxEID0yRL0ema3OUVWPGEQCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-twitter" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.instagram.com/unireu/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-ZEkSIzJ0Mcg/W194di0K8kI/AAAAAAAAEo8/Lh2WIHShM9cbX7SoELm2vjerNyCTn-cowCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-instagram" width="20" border="0" hspace="0" vspace="0" /> </a></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end social icon -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!-- end space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end social icon -->
<tr>

</tr>
<!-- start space -->
<tr>
<td valign="top" height="15">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-15 ( SOCIAL ICON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-16 ( UNSUBSCRIBE ) -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-16 ( UNSUBSCRIBE ) --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>

   
      </body>
       </html>';
                            $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
                            $cabeceras .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
                           $cabeceras .= 'From: <extension.difusion@reus.edu.mx>' . "\r\n";

                   $envio = mail($correo, $asunto, $mensaje, $cabeceras);

                    if ($respuesta == "success" AND $envio == TRUE ) {                
                    echo '<script> window.location="index.php?action=&area1='.$cantidadArea1.'&area2='.$cantidadArea2.'&area3='.$cantidadArea3.'&area4='.$cantidadArea4.'&nombre='.$_POST["nombre"].'&mayoria=Area1";</script>';  
               }
               else{
                   echo '<script>window.location="errorTest";</script>';
               }

                   
            }
            elseif ($cantidadArea2 > $cantidadArea1 AND $cantidadArea2 > $cantidadArea3 AND $cantidadArea2 > $cantidadArea4) {
                 $datostest = array('nombre' => $_POST["nombre"], "correo"=>$_POST["email"], "telefono"=>$_POST["telefono"], "procedencia"=>$_POST["procedencia"], 'cantidadArea1' => $cantidadArea1, 'cantidadArea2' => $cantidadArea2, 'cantidadArea3' => $cantidadArea3, 'cantidadArea4' => $cantidadArea4);

                   $respuesta = Datos::resultadoTest($datostest);
                                      
                   $correo = "extension.difusion@reus.edu.mx". ", ";
                   $correo .= $_POST["email"];
                       $asunto = "RESULTADO DE TEST VOCACIONAL";
   // $correo .= $_POST["email"];
    $mensaje= 
    '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
      
      <title>RESULTADO DE TEST VOCACIONAL AL ASPIRANTE '.$_POST["nombre"].'</title>
      <style type="text/css">
      body {
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       margin:0 !important;
       width: 100% !important;
       -webkit-text-size-adjust: 100% !important;
       -ms-text-size-adjust: 100% !important;
       -webkit-font-smoothing: antialiased !important;
     }
     .tableContent img {
       border: 0 !important;
       display: block !important;
       outline: none !important;
     }
     a{
      color:#382F2E;
    }

    p, h1{
      color:#382F2E;
      margin:0;
    }
    p{
      text-align:left;
      color:#999999;
      font-size:14px;
      font-weight:normal;
      line-height:19px;
    }

    a.link1{
      color:#382F2E;
    }
    a.link2{
      font-size:16px;
      text-decoration:none;
      color:#ffffff;
    }

    h2{
      text-align:left;
       color:#222222; 
       font-size:19px;
      font-weight:normal;
    }
    div,p,ul,h1{
      margin:0;
    }

    .bgBody{
      background: #ffffff;
    }
    .bgItem{
      background: #ffffff;
    }
  
@media only screen and (max-width:480px)
    
{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
    td[class="left_pad"] 
  {
      padding-left:15px !important;
      padding-right:15px !important;
  }
     
}
  
@media only screen and (max-width:540px) 

{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
  .font {
    font-size:18px !important;
    line-height:22px !important;
    
    }
    .font1 {
    font-size:18px !important;
    line-height:22px !important;
    
    }
}

    </style>

<script type="colorScheme" class="swatch active">
{
    "name":"Default",
    "bgBody":"ffffff",
    "link":"382F2E",
    "color":"999999",
    "bgItem":"ffffff",
    "title":"222222"
}
</script>

  </head>
  <body paddingwidth="0" paddingheight="0"   style="padding-top: 0; padding-bottom: 0; padding-top: 0; padding-bottom: 0; background-repeat: repeat; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased;" offset="0" toppadding="0" leftpadding="0">

<p>&nbsp;</p>
<p>&nbsp;</p>
<!-- [if mso]>
<style type="text/css">
td,span,a{font-family: Arial, sans-serif !important;}
</style>
<![endif]--><!-- [if gte mso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
<table id="mainStructure" style="background-color: #ffffff;" border="0" width="100%" cellspacing="0" cellpadding="0">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-1 (LOGO AND MENU) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content container-->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="middle"><a style="font-size: inherit; text-decoration: none;" ><img style="max-width: 240px; display: block; margin-left: auto; margin-right: auto;" src="https://reus.edu.mx/View/images/logo4" alt="logo" width="100" border="0" hspace="0" vspace="0" /></a><!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="height: 1px; border-spacing: 0px; width: 20px;" border="0" width="20" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td class="h-20" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]--></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content container--> <!-- start space -->
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-1 (LOGO AND MENU) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-2 (LOGO/CONTENT AND BUTTON) --> <!--START LAYOUT-8 (CONTENT / BIG IMAGE) -->
<tbody>
<tr>
<td class="container" style="background-color: #022036; background-size: cover !important; background-position: 50% 0% !important; background-repeat: no-repeat !important;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- start big image -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td class="image-full-width" style="width: 560px;" align="center" valign="top" width="560"><a style="font-size: inherit; text-decoration: none;" ><H1 style="color: #FFFF; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;"> TEST VOCACIONAL REU</H1></a></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-8 (CONTENT / BIG IMAGE) --> <!--END LAYOUT-2 (LOGO/CONTENT AND BUTTON) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-3 (HEADING/CONTENT) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="40">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" >Hola!! <strong>'.$_POST["nombre"].'</strong></a></span></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Email:</span> '.$_POST["email"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Teléfono:</span> '.$_POST["telefono"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Bachillerato:</span> '.$_POST["procedencia"].'</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 17px; line-height: 24px; color: #888888; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Estamos felices de darte el resultado de tu test vocacional. <strong>Siempre estaremos a un mensaje de distancia para ayudarte.</strong></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H6>SEGÚN LAS RESPUESTA PERTENECES AL ÁREA VOCACIONAL 2, INTEGRAN LAS LICENCIATURAS EN:</H6></a></span></td>
</tr>

<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H4>DERECHO, PEDAGOGÍA, PSICOLOGÍA, CRIMINOLOGÍA Y CRIMINALÍSICA, CULTURA FÍSICA Y DEPORTES Y SEGURIDAD PÚBLICA</H4></a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content --> <!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-3 (HEADING/CONTENT) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-5 ( 2-COL FEATURE 2 )-->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--END LAYOUT-11 (2-COL IMAGE-LEFT / TEXT-RIGHT / BUTTON ) --></table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center"><!-- start content container-->
<tbody>
<tr>
<td valign="top">
<table class="auto-center-all" dir="rtl" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="50">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table dir="rtl" border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table class="full-width" dir="ltr" style="width: 230px;" border="0" width="230" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td style="width: 210px;" align="center" valign="top" width="210"><a style="font-size: inherit; text-decoration: none;" href="https://www.salesup.com/plantillas-correo.shtml"> <img style="max-width: 210px; display: block !important;" src="https://reus.edu.mx/View/images/karen.png" alt="images/set3-image11" width="210" /> </a></td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="min-width: 30px; height: 1px; border-spacing: 0px; width: 30px;" border="0" width="30" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td class="h-30" style="display: block; font-size: 0px; line-height: 0; border-collapse: collapse; width: 30px;" width="30" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table dir="ltr" style="width: 300px;" border="0" width="300" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="padding-left: 10px; padding-right: 10px;" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="font-size: 26px; line-height: 30px; color: #333333; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #333333; font-weight: bold; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-weight: normal; font-size: inherit; line-height: 26px; text-decoration: none;" href="https://cutt.ly/RhMGi5i">LIC. DIANA CRUZ </a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="5">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; color: #52d2a9; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #52d2a9; font-size: inherit; line-height: 24px;">Tu Asesor Asignado</span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Puedes contactarme v&iacute;a <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> para resolver cualquier inquietud.</td>
</tr>
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">( <a href="https://cutt.ly/RhMGi5i">Aqu&iacute;</a> como hacer un link <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> )</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --> <!-- start button border -->
<tr>
<td style="padding-bottom: 10px;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="border-radius: 24px; border: 1px solid #ffffff; background-color: #52d2a9;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 25px; padding-right: 5px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><a class="buttonW-a" style="border: 15px; font-family: sans-serif; font-size: 13px; line-height: 1.1; text-align: center; text-decoration: none; display: block; border-radius: 3px; font-weight: bold;" href="https://api.whatsapp.com/send?phone=529981234455&amp;text=Hola%20quiero%20informes"><img style="max-width: 30px; display: block !important;" src="https://lh3.googleusercontent.com/-_-cgF4CCkaE/W6KY-2QgOVI/AAAAAAAAFBY/GTpnpqOyQdwFG13J5DWUFLZZkdEYlOg2ACL0BGAYYCw/h32/2018-09-19.png" alt="set3-icon2_circle-googleplus" width="20" border="0" hspace="0" vspace="0" /></a></td>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 5px; padding-right: 25px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><span style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px;"> <a style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px; text-decoration: none;" href="https://cutt.ly/RhMGi5i"> Quiero contactarte </a> </span></td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end button border --></tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content container--></tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-13 ( 3-COL ICON / TEXT )  --> <!--END LAYOUT-13 ( 3-COL ICON / TEXT ) --></table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-15 ( SOCIAL ICON )  -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --> <!-- start social icon -->
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table style="margin: 0 auto;" border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.facebook.com/unireu.mx/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-T3QL7b0Hk6Q/W194VPNqqhI/AAAAAAAAEoo/ENlWzMRQOpMw5lvRWSMfs-WMYG7OIWTgACK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-facebook" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://twitter.com/uni_reu"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-yLEUWJXI-Fw/W194XFv-OWI/AAAAAAAAEos/SKzdZfaw4VoSxEID0yRL0ema3OUVWPGEQCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-twitter" width="20" border="0" hspace="0" vspace="0" /> </a></td>
  <td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.instagram.com/unireu/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-ZEkSIzJ0Mcg/W194di0K8kI/AAAAAAAAEo8/Lh2WIHShM9cbX7SoELm2vjerNyCTn-cowCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-instagram" width="20" border="0" hspace="0" vspace="0" /> </a></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end social icon -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!-- end space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end social icon -->
<tr>

</tr>
<!-- start space -->
<tr>
<td valign="top" height="15">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-15 ( SOCIAL ICON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-16 ( UNSUBSCRIBE ) -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-16 ( UNSUBSCRIBE ) --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>

   
      </body>
      </html>';
                            $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
                            $cabeceras .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
                $cabeceras .= 'From: <extension.difusion@reus.edu.mx>' . "\r\n";

                   $envio = mail($correo, $asunto, $mensaje, $cabeceras);



                    if ($respuesta == "success" AND $envio == TRUE) {                
                      echo '<script> window.location="index.php?action=&area1='.$cantidadArea1.'&area2='.$cantidadArea2.'&area3='.$cantidadArea3.'&area4='.$cantidadArea4.'&mayoria=Area2&nombre='.$_POST["nombre"].'";</script>';
               }
               else{
                   echo '<script>window.location="errorTest";</script>';
               }    
            }
             elseif ($cantidadArea3 > $cantidadArea1 AND $cantidadArea3 > $cantidadArea2 AND $cantidadArea3 > $cantidadArea4) {
               $datostest = array('nombre' => $_POST["nombre"], "correo"=>$_POST["email"], "telefono"=>$_POST["telefono"], "procedencia"=>$_POST["procedencia"], 'cantidadArea1' => $cantidadArea1, 'cantidadArea2' => $cantidadArea2, 'cantidadArea3' => $cantidadArea3, 'cantidadArea4' => $cantidadArea4);

                   $respuesta = Datos::resultadoTest($datostest);

                                     
                   $correo = "extension.difusion@reus.edu.mx". ", ";
                   $correo .= $_POST["email"];
                       $asunto = "RESULTADO DE TEST VOCACIONAL";
   // $correo .= $_POST["email"];
    $mensaje= 
    '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
      
      <title>RESULTADO DE TEST VOCACIONAL AL ASPIRANTE '.$_POST["nombre"].'</title>
      <style type="text/css">
      body {
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       margin:0 !important;
       width: 100% !important;
       -webkit-text-size-adjust: 100% !important;
       -ms-text-size-adjust: 100% !important;
       -webkit-font-smoothing: antialiased !important;
     }
     .tableContent img {
       border: 0 !important;
       display: block !important;
       outline: none !important;
     }
     a{
      color:#382F2E;
    }

    p, h1{
      color:#382F2E;
      margin:0;
    }
    p{
      text-align:left;
      color:#999999;
      font-size:14px;
      font-weight:normal;
      line-height:19px;
    }

    a.link1{
      color:#382F2E;
    }
    a.link2{
      font-size:16px;
      text-decoration:none;
      color:#ffffff;
    }

    h2{
      text-align:left;
       color:#222222; 
       font-size:19px;
      font-weight:normal;
    }
    div,p,ul,h1{
      margin:0;
    }

    .bgBody{
      background: #ffffff;
    }
    .bgItem{
      background: #ffffff;
    }
  
@media only screen and (max-width:480px)
    
{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
    td[class="left_pad"] 
  {
      padding-left:15px !important;
      padding-right:15px !important;
  }
     
}
  
@media only screen and (max-width:540px) 

{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
  .font {
    font-size:18px !important;
    line-height:22px !important;
    
    }
    .font1 {
    font-size:18px !important;
    line-height:22px !important;
    
    }
}

    </style>

<script type="colorScheme" class="swatch active">
{
    "name":"Default",
    "bgBody":"ffffff",
    "link":"382F2E",
    "color":"999999",
    "bgItem":"ffffff",
    "title":"222222"
}
</script>

  </head>
  <body paddingwidth="0" paddingheight="0"   style="padding-top: 0; padding-bottom: 0; padding-top: 0; padding-bottom: 0; background-repeat: repeat; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased;" offset="0" toppadding="0" leftpadding="0">

<p>&nbsp;</p>
<p>&nbsp;</p>
<!-- [if mso]>
<style type="text/css">
td,span,a{font-family: Arial, sans-serif !important;}
</style>
<![endif]--><!-- [if gte mso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
<table id="mainStructure" style="background-color: #ffffff;" border="0" width="100%" cellspacing="0" cellpadding="0">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-1 (LOGO AND MENU) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content container-->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="middle"><a style="font-size: inherit; text-decoration: none;" ><img style="max-width: 240px; display: block; margin-left: auto; margin-right: auto;" src="https://reus.edu.mx/View/images/logo4" alt="logo" width="100" border="0" hspace="0" vspace="0" /></a><!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="height: 1px; border-spacing: 0px; width: 20px;" border="0" width="20" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td class="h-20" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]--></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content container--> <!-- start space -->
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-1 (LOGO AND MENU) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-2 (LOGO/CONTENT AND BUTTON) --> <!--START LAYOUT-8 (CONTENT / BIG IMAGE) -->
<tbody>
<tr>
<td class="container" style="background-color: #022036; background-size: cover !important; background-position: 50% 0% !important; background-repeat: no-repeat !important;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- start big image -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td class="image-full-width" style="width: 560px;" align="center" valign="top" width="560"><a style="font-size: inherit; text-decoration: none;" ><H1 style="color: #FFFF; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;"> TEST VOCACIONAL REU</H1></a></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-8 (CONTENT / BIG IMAGE) --> <!--END LAYOUT-2 (LOGO/CONTENT AND BUTTON) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-3 (HEADING/CONTENT) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="40">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" >Hola!! <strong>'.$_POST["nombre"].'</strong></a></span></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Email:</span> '.$_POST["email"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Teléfono:</span> '.$_POST["telefono"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Bachillerato:</span> '.$_POST["procedencia"].'</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 17px; line-height: 24px; color: #888888; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Estamos felices de darte el resultado de tu test vocacional. <strong>Siempre estaremos a un mensaje de distancia para ayudarte.</strong></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H6>SEGÚN LAS RESPUESTA PERTENECES AL ÁREA VOCACIONAL 3, INTEGRAN LAS LICENCIATURAS EN:</H6></a></span></td>
</tr>

<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H4>ADMINISTRACIÓN, CONTADURÍA Y GASTRONOMÍA.</H4></a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content --> <!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-3 (HEADING/CONTENT) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-5 ( 2-COL FEATURE 2 )-->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--END LAYOUT-11 (2-COL IMAGE-LEFT / TEXT-RIGHT / BUTTON ) --></table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center"><!-- start content container-->
<tbody>
<tr>
<td valign="top">
<table class="auto-center-all" dir="rtl" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="50">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table dir="rtl" border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table class="full-width" dir="ltr" style="width: 230px;" border="0" width="230" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td style="width: 210px;" align="center" valign="top" width="210"><a style="font-size: inherit; text-decoration: none;" href="https://www.salesup.com/plantillas-correo.shtml"> <img style="max-width: 210px; display: block !important;" src="https://reus.edu.mx/View/images/karen.png" alt="images/set3-image11" width="210" /> </a></td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="min-width: 30px; height: 1px; border-spacing: 0px; width: 30px;" border="0" width="30" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td class="h-30" style="display: block; font-size: 0px; line-height: 0; border-collapse: collapse; width: 30px;" width="30" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table dir="ltr" style="width: 300px;" border="0" width="300" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="padding-left: 10px; padding-right: 10px;" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="font-size: 26px; line-height: 30px; color: #333333; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #333333; font-weight: bold; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-weight: normal; font-size: inherit; line-height: 26px; text-decoration: none;" href="https://cutt.ly/RhMGi5i">LIC. DIANA CRUZ </a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="5">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; color: #52d2a9; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #52d2a9; font-size: inherit; line-height: 24px;">Tu Asesor Asignado</span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Puedes contactarme v&iacute;a <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> para resolver cualquier inquietud.</td>
</tr>
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">( <a href="https://cutt.ly/RhMGi5i">Aqu&iacute;</a> como hacer un link <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> )</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --> <!-- start button border -->
<tr>
<td style="padding-bottom: 10px;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="border-radius: 24px; border: 1px solid #ffffff; background-color: #52d2a9;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 25px; padding-right: 5px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><a class="buttonW-a" style="border: 15px; font-family: sans-serif; font-size: 13px; line-height: 1.1; text-align: center; text-decoration: none; display: block; border-radius: 3px; font-weight: bold;" href="https://api.whatsapp.com/send?phone=529981234455&amp;text=Hola%20quiero%20informes"><img style="max-width: 30px; display: block !important;" src="https://lh3.googleusercontent.com/-_-cgF4CCkaE/W6KY-2QgOVI/AAAAAAAAFBY/GTpnpqOyQdwFG13J5DWUFLZZkdEYlOg2ACL0BGAYYCw/h32/2018-09-19.png" alt="set3-icon2_circle-googleplus" width="20" border="0" hspace="0" vspace="0" /></a></td>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 5px; padding-right: 25px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><span style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px;"> <a style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px; text-decoration: none;" href="https://cutt.ly/RhMGi5i"> Quiero contactarte </a> </span></td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end button border --></tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content container--></tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-13 ( 3-COL ICON / TEXT )  --> <!--END LAYOUT-13 ( 3-COL ICON / TEXT ) --></table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-15 ( SOCIAL ICON )  -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --> <!-- start social icon -->
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table style="margin: 0 auto;" border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.facebook.com/unireu.mx/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-T3QL7b0Hk6Q/W194VPNqqhI/AAAAAAAAEoo/ENlWzMRQOpMw5lvRWSMfs-WMYG7OIWTgACK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-facebook" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://twitter.com/uni_reu"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-yLEUWJXI-Fw/W194XFv-OWI/AAAAAAAAEos/SKzdZfaw4VoSxEID0yRL0ema3OUVWPGEQCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-twitter" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.instagram.com/unireu/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-ZEkSIzJ0Mcg/W194di0K8kI/AAAAAAAAEo8/Lh2WIHShM9cbX7SoELm2vjerNyCTn-cowCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-instagram" width="20" border="0" hspace="0" vspace="0" /> </a></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end social icon -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!-- end space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end social icon -->
<tr>

</tr>
<!-- start space -->
<tr>
<td valign="top" height="15">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-15 ( SOCIAL ICON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-16 ( UNSUBSCRIBE ) -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-16 ( UNSUBSCRIBE ) --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>

   
      </body>
      </html>';
                            $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
                            $cabeceras .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
                            $cabeceras .= 'From: <extension.difusion@reus.edu.mx>' . "\r\n";

                   $envio = mail($correo, $asunto, $mensaje, $cabeceras);
                    if ($respuesta == "success" AND $envio == TRUE) {                
                      echo '<script> window.location="index.php?action=&area1='.$cantidadArea1.'&area2='.$cantidadArea2.'&area3='.$cantidadArea3.'&area4='.$cantidadArea4.'&nombre='.$_POST["nombre"].'&mayoria3=Area3";</script>'; 
               }
               else{
                   echo '<script>window.location="errorTest";</script>';               
            }

}
               
            elseif ($cantidadArea4 > $cantidadArea1 AND $cantidadArea4 > $cantidadArea2 AND $cantidadArea4 > $cantidadArea3) {
               $datostest = array('nombre' => $_POST["nombre"], "correo"=>$_POST["email"], "telefono"=>$_POST["telefono"], "procedencia"=>$_POST["procedencia"], 'cantidadArea1' => $cantidadArea1, 'cantidadArea2' => $cantidadArea2, 'cantidadArea3' => $cantidadArea3, 'cantidadArea4' => $cantidadArea4);

                   $respuesta = Datos::resultadoTest($datostest);

                   $correo = "extension.difusion@reus.edu.mx". ", ";
                   $correo .= $_POST["email"];
                       $asunto = "RESULTADO DE TEST VOCACIONAL";
   // $correo .= $_POST["email"];
    $mensaje= 
    '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
      
      <title>RESULTADO DE TEST VOCACIONAL AL ASPIRANTE '.$_POST["nombre"].'</title>
      <style type="text/css">
      body {
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       margin:0 !important;
       width: 100% !important;
       -webkit-text-size-adjust: 100% !important;
       -ms-text-size-adjust: 100% !important;
       -webkit-font-smoothing: antialiased !important;
     }
     .tableContent img {
       border: 0 !important;
       display: block !important;
       outline: none !important;
     }
     a{
      color:#382F2E;
    }

    p, h1{
      color:#382F2E;
      margin:0;
    }
    p{
      text-align:left;
      color:#999999;
      font-size:14px;
      font-weight:normal;
      line-height:19px;
    }

    a.link1{
      color:#382F2E;
    }
    a.link2{
      font-size:16px;
      text-decoration:none;
      color:#ffffff;
    }

    h2{
      text-align:left;
       color:#222222; 
       font-size:19px;
      font-weight:normal;
    }
    div,p,ul,h1{
      margin:0;
    }

    .bgBody{
      background: #ffffff;
    }
    .bgItem{
      background: #ffffff;
    }
  
@media only screen and (max-width:480px)
    
{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
    td[class="left_pad"] 
  {
      padding-left:15px !important;
      padding-right:15px !important;
  }
     
}
  
@media only screen and (max-width:540px) 

{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
  .font {
    font-size:18px !important;
    line-height:22px !important;
    
    }
    .font1 {
    font-size:18px !important;
    line-height:22px !important;
    
    }
}

    </style>

<script type="colorScheme" class="swatch active">
{
    "name":"Default",
    "bgBody":"ffffff",
    "link":"382F2E",
    "color":"999999",
    "bgItem":"ffffff",
    "title":"222222"
}
</script>

  </head>
  <body paddingwidth="0" paddingheight="0"   style="padding-top: 0; padding-bottom: 0; padding-top: 0; padding-bottom: 0; background-repeat: repeat; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased;" offset="0" toppadding="0" leftpadding="0">

<p>&nbsp;</p>
<p>&nbsp;</p>
<!-- [if mso]>
<style type="text/css">
td,span,a{font-family: Arial, sans-serif !important;}
</style>
<![endif]--><!-- [if gte mso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
<table id="mainStructure" style="background-color: #ffffff;" border="0" width="100%" cellspacing="0" cellpadding="0">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-1 (LOGO AND MENU) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content container-->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="middle"><a style="font-size: inherit; text-decoration: none;" ><img style="max-width: 240px; display: block; margin-left: auto; margin-right: auto;" src="https://reus.edu.mx/View/images/logo4" alt="logo" width="100" border="0" hspace="0" vspace="0" /></a><!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="height: 1px; border-spacing: 0px; width: 20px;" border="0" width="20" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td class="h-20" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]--></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content container--> <!-- start space -->
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-1 (LOGO AND MENU) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-2 (LOGO/CONTENT AND BUTTON) --> <!--START LAYOUT-8 (CONTENT / BIG IMAGE) -->
<tbody>
<tr>
<td class="container" style="background-color: #022036; background-size: cover !important; background-position: 50% 0% !important; background-repeat: no-repeat !important;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- start big image -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td class="image-full-width" style="width: 560px;" align="center" valign="top" width="560"><a style="font-size: inherit; text-decoration: none;" ><H1 style="color: #FFFF; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;"> TEST VOCACIONAL REU</H1></a></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-8 (CONTENT / BIG IMAGE) --> <!--END LAYOUT-2 (LOGO/CONTENT AND BUTTON) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-3 (HEADING/CONTENT) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="40">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" >Hola!! <strong>'.$_POST["nombre"].'</strong></a></span></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Email:</span> '.$_POST["email"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Teléfono:</span> '.$_POST["telefono"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Bachillerato:</span> '.$_POST["procedencia"].'</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 17px; line-height: 24px; color: #888888; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Estamos felices de darte el resultado de tu test vocacional. <strong>Siempre estaremos a un mensaje de distancia para ayudarte.</strong></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H6>SEGÚN LAS RESPUESTA PERTENECES AL ÁREA VOCACIONAL 4, INTEGRAN LAS LICENCIATURAS EN:</H6></a></span></td>
</tr>

<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H4>ARQUITECTURA, INFORMÁTICA E ING. SISTEMAS COMPUTACIONALES.</H4></a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content --> <!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-3 (HEADING/CONTENT) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-5 ( 2-COL FEATURE 2 )-->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--END LAYOUT-11 (2-COL IMAGE-LEFT / TEXT-RIGHT / BUTTON ) --></table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center"><!-- start content container-->
<tbody>
<tr>
<td valign="top">
<table class="auto-center-all" dir="rtl" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="50">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table dir="rtl" border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table class="full-width" dir="ltr" style="width: 230px;" border="0" width="230" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td style="width: 210px;" align="center" valign="top" width="210"><a style="font-size: inherit; text-decoration: none;" href="https://www.salesup.com/plantillas-correo.shtml"> <img style="max-width: 210px; display: block !important;" src="https://reus.edu.mx/View/images/karen.png" alt="images/set3-image11" width="210" /> </a></td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="min-width: 30px; height: 1px; border-spacing: 0px; width: 30px;" border="0" width="30" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td class="h-30" style="display: block; font-size: 0px; line-height: 0; border-collapse: collapse; width: 30px;" width="30" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table dir="ltr" style="width: 300px;" border="0" width="300" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="padding-left: 10px; padding-right: 10px;" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="font-size: 26px; line-height: 30px; color: #333333; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #333333; font-weight: bold; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-weight: normal; font-size: inherit; line-height: 26px; text-decoration: none;" href="https://cutt.ly/RhMGi5i">LIC. DIANA CRUZ</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="5">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; color: #52d2a9; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #52d2a9; font-size: inherit; line-height: 24px;">Tu Asesor Asignado</span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Puedes contactarme v&iacute;a <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> para resolver cualquier inquietud.</td>
</tr>
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">( <a href="https://cutt.ly/RhMGi5i">Aqu&iacute;</a> como hacer un link <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> )</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --> <!-- start button border -->
<tr>
<td style="padding-bottom: 10px;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="border-radius: 24px; border: 1px solid #ffffff; background-color: #52d2a9;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 25px; padding-right: 5px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><a class="buttonW-a" style="border: 15px; font-family: sans-serif; font-size: 13px; line-height: 1.1; text-align: center; text-decoration: none; display: block; border-radius: 3px; font-weight: bold;" href="https://api.whatsapp.com/send?phone=529981234455&amp;text=Hola%20quiero%20informes"><img style="max-width: 30px; display: block !important;" src="https://lh3.googleusercontent.com/-_-cgF4CCkaE/W6KY-2QgOVI/AAAAAAAAFBY/GTpnpqOyQdwFG13J5DWUFLZZkdEYlOg2ACL0BGAYYCw/h32/2018-09-19.png" alt="set3-icon2_circle-googleplus" width="20" border="0" hspace="0" vspace="0" /></a></td>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 5px; padding-right: 25px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><span style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px;"> <a style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px; text-decoration: none;" href="https://cutt.ly/RhMGi5i"> Quiero contactarte </a> </span></td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end button border --></tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content container--></tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-13 ( 3-COL ICON / TEXT )  --> <!--END LAYOUT-13 ( 3-COL ICON / TEXT ) --></table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-15 ( SOCIAL ICON )  -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --> <!-- start social icon -->
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table style="margin: 0 auto;" border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.facebook.com/unireu.mx/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-T3QL7b0Hk6Q/W194VPNqqhI/AAAAAAAAEoo/ENlWzMRQOpMw5lvRWSMfs-WMYG7OIWTgACK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-facebook" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://twitter.com/uni_reu"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-yLEUWJXI-Fw/W194XFv-OWI/AAAAAAAAEos/SKzdZfaw4VoSxEID0yRL0ema3OUVWPGEQCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-twitter" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.instagram.com/unireu/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-ZEkSIzJ0Mcg/W194di0K8kI/AAAAAAAAEo8/Lh2WIHShM9cbX7SoELm2vjerNyCTn-cowCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-instagram" width="20" border="0" hspace="0" vspace="0" /> </a></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end social icon -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!-- end space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end social icon -->
<tr>

</tr>
<!-- start space -->
<tr>
<td valign="top" height="15">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-15 ( SOCIAL ICON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-16 ( UNSUBSCRIBE ) -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-16 ( UNSUBSCRIBE ) --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>

   
      </body>
      </html>';
                            $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
                            $cabeceras .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
                         $cabeceras .= 'From: <extension.difusion@reus.edu.mx>' . "\r\n";

                   $envio = mail($correo, $asunto, $mensaje, $cabeceras);
                    if ($respuesta == "success" AND $envio == TRUE) {                
                     echo '<script> window.location="index.php?action=&area1='.$cantidadArea1.'&area2='.$cantidadArea2.'&area3='.$cantidadArea3.'&area4='.$cantidadArea4.'&mayoria4=Area4&nombre='.$_POST["nombre"].'";</script>'; 
               }
               else{
                   echo '<script>window.location="errorTest";</script>';         
            }
                     
            }
            elseif ($suma == 30) {
               $datostest = array('nombre' => $_POST["nombre"], "correo"=>$_POST["email"], "telefono"=>$_POST["telefono"], "procedencia"=>$_POST["procedencia"], 'cantidadArea1' => $cantidadArea1, 'cantidadArea2' => $cantidadArea2, 'cantidadArea3' => $cantidadArea3, 'cantidadArea4' => $cantidadArea4);

                   $respuesta = Datos::resultadoTest($datostest);
                   $correo = "extension.difusion@reus.edu.mx". ", ";
                   $correo .= $_POST["email"];
                       $asunto = "RESULTADO DE TEST VOCACIONAL";
  //  $correo .= $_POST["email"];
    $mensaje= 
    '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
      
      <title>RESULTADO DE TEST VOCACIONAL AL ASPIRANTE '.$_POST["nombre"].'</title>
      <style type="text/css">
      body {
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       margin:0 !important;
       width: 100% !important;
       -webkit-text-size-adjust: 100% !important;
       -ms-text-size-adjust: 100% !important;
       -webkit-font-smoothing: antialiased !important;
     }
     .tableContent img {
       border: 0 !important;
       display: block !important;
       outline: none !important;
     }
     a{
      color:#382F2E;
    }

    p, h1{
      color:#382F2E;
      margin:0;
    }
    p{
      text-align:left;
      color:#999999;
      font-size:14px;
      font-weight:normal;
      line-height:19px;
    }

    a.link1{
      color:#382F2E;
    }
    a.link2{
      font-size:16px;
      text-decoration:none;
      color:#ffffff;
    }

    h2{
      text-align:left;
       color:#222222; 
       font-size:19px;
      font-weight:normal;
    }
    div,p,ul,h1{
      margin:0;
    }

    .bgBody{
      background: #ffffff;
    }
    .bgItem{
      background: #ffffff;
    }
  
@media only screen and (max-width:480px)
    
{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
    td[class="left_pad"] 
  {
      padding-left:15px !important;
      padding-right:15px !important;
  }
     
}
  
@media only screen and (max-width:540px) 

{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
  .font {
    font-size:18px !important;
    line-height:22px !important;
    
    }
    .font1 {
    font-size:18px !important;
    line-height:22px !important;
    
    }
}

    </style>

<script type="colorScheme" class="swatch active">
{
    "name":"Default",
    "bgBody":"ffffff",
    "link":"382F2E",
    "color":"999999",
    "bgItem":"ffffff",
    "title":"222222"
}
</script>

  </head>
  <body paddingwidth="0" paddingheight="0"   style="padding-top: 0; padding-bottom: 0; padding-top: 0; padding-bottom: 0; background-repeat: repeat; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased;" offset="0" toppadding="0" leftpadding="0">

<p>&nbsp;</p>
<p>&nbsp;</p>
<!-- [if mso]>
<style type="text/css">
td,span,a{font-family: Arial, sans-serif !important;}
</style>
<![endif]--><!-- [if gte mso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
<table id="mainStructure" style="background-color: #ffffff;" border="0" width="100%" cellspacing="0" cellpadding="0">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-1 (LOGO AND MENU) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content container-->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="middle"><a style="font-size: inherit; text-decoration: none;" ><img style="max-width: 240px; display: block; margin-left: auto; margin-right: auto;" src="https://reus.edu.mx/View/images/logo4" alt="logo" width="100" border="0" hspace="0" vspace="0" /></a><!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="height: 1px; border-spacing: 0px; width: 20px;" border="0" width="20" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td class="h-20" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]--></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content container--> <!-- start space -->
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-1 (LOGO AND MENU) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-2 (LOGO/CONTENT AND BUTTON) --> <!--START LAYOUT-8 (CONTENT / BIG IMAGE) -->
<tbody>
<tr>
<td class="container" style="background-color: #022036; background-size: cover !important; background-position: 50% 0% !important; background-repeat: no-repeat !important;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- start big image -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td class="image-full-width" style="width: 560px;" align="center" valign="top" width="560"><a style="font-size: inherit; text-decoration: none;" ><H1 style="color: #FFFF; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;"> TEST VOCACIONAL REU</H1></a></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-8 (CONTENT / BIG IMAGE) --> <!--END LAYOUT-2 (LOGO/CONTENT AND BUTTON) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-3 (HEADING/CONTENT) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="40">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" >Hola!! <strong>'.$_POST["nombre"].'</strong></a></span></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Email:</span> '.$_POST["email"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Teléfono:</span> '.$_POST["telefono"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Bachillerato:</span> '.$_POST["procedencia"].'</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 17px; line-height: 24px; color: #888888; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Estamos felices de darte el resultado de tu test vocacional. <strong>Siempre estaremos a un mensaje de distancia para ayudarte.</strong></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H6>SEGÚN LAS RESPUESTA DEL ASPIRANTE PERTENECE TODAS LAS ÁREAS</H6></a></span></td>
</tr>

<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H4> FAVOR DE REALIZAR LABOR DE CONVENCIMIENTO.</H4></a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content --> <!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-3 (HEADING/CONTENT) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-5 ( 2-COL FEATURE 2 )-->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--END LAYOUT-11 (2-COL IMAGE-LEFT / TEXT-RIGHT / BUTTON ) --></table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center"><!-- start content container-->
<tbody>
<tr>
<td valign="top">
<table class="auto-center-all" dir="rtl" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="50">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table dir="rtl" border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table class="full-width" dir="ltr" style="width: 230px;" border="0" width="230" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td style="width: 210px;" align="center" valign="top" width="210"><a style="font-size: inherit; text-decoration: none;" href="https://www.salesup.com/plantillas-correo.shtml"> <img style="max-width: 210px; display: block !important;" src="https://reus.edu.mx/View/images/karen.png" alt="images/set3-image11" width="210" /> </a></td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="min-width: 30px; height: 1px; border-spacing: 0px; width: 30px;" border="0" width="30" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td class="h-30" style="display: block; font-size: 0px; line-height: 0; border-collapse: collapse; width: 30px;" width="30" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table dir="ltr" style="width: 300px;" border="0" width="300" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="padding-left: 10px; padding-right: 10px;" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="font-size: 26px; line-height: 30px; color: #333333; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #333333; font-weight: bold; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-weight: normal; font-size: inherit; line-height: 26px; text-decoration: none;" href="https://cutt.ly/RhMGi5i">LIC. DIANA CRUZ </a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="5">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; color: #52d2a9; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #52d2a9; font-size: inherit; line-height: 24px;">Tu Asesor Asignado</span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Puedes contactarme v&iacute;a <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> para resolver cualquier inquietud.</td>
</tr>
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">( <a href="https://cutt.ly/RhMGi5i">Aqu&iacute;</a> como hacer un link <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> )</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --> <!-- start button border -->
<tr>
<td style="padding-bottom: 10px;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="border-radius: 24px; border: 1px solid #ffffff; background-color: #52d2a9;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 25px; padding-right: 5px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><a class="buttonW-a" style="border: 15px; font-family: sans-serif; font-size: 13px; line-height: 1.1; text-align: center; text-decoration: none; display: block; border-radius: 3px; font-weight: bold;" href="https://api.whatsapp.com/send?phone=529981234455&amp;text=Hola%20quiero%20informes"><img style="max-width: 30px; display: block !important;" src="https://lh3.googleusercontent.com/-_-cgF4CCkaE/W6KY-2QgOVI/AAAAAAAAFBY/GTpnpqOyQdwFG13J5DWUFLZZkdEYlOg2ACL0BGAYYCw/h32/2018-09-19.png" alt="set3-icon2_circle-googleplus" width="20" border="0" hspace="0" vspace="0" /></a></td>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 5px; padding-right: 25px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><span style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px;"> <a style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px; text-decoration: none;" href="https://cutt.ly/RhMGi5i"> Quiero contactarte </a> </span></td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end button border --></tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content container--></tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-13 ( 3-COL ICON / TEXT )  --> <!--END LAYOUT-13 ( 3-COL ICON / TEXT ) --></table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-15 ( SOCIAL ICON )  -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --> <!-- start social icon -->
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table style="margin: 0 auto;" border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.facebook.com/unireu.mx/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-T3QL7b0Hk6Q/W194VPNqqhI/AAAAAAAAEoo/ENlWzMRQOpMw5lvRWSMfs-WMYG7OIWTgACK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-facebook" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://twitter.com/uni_reu"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-yLEUWJXI-Fw/W194XFv-OWI/AAAAAAAAEos/SKzdZfaw4VoSxEID0yRL0ema3OUVWPGEQCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-twitter" width="20" border="0" hspace="0" vspace="0" /> </a></td>

<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.instagram.com/unireu/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-ZEkSIzJ0Mcg/W194di0K8kI/AAAAAAAAEo8/Lh2WIHShM9cbX7SoELm2vjerNyCTn-cowCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-instagram" width="20" border="0" hspace="0" vspace="0" /> </a></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end social icon -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!-- end space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end social icon -->
<tr>

</tr>
<!-- start space -->
<tr>
<td valign="top" height="15">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-15 ( SOCIAL ICON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-16 ( UNSUBSCRIBE ) -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-16 ( UNSUBSCRIBE ) --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>

   
      </body>
      </html>';
                            $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
                            $cabeceras .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
                    $cabeceras .= 'From: <extension.difusion@reus.edu.mx>' . "\r\n";

                   $envio = mail($correo, $asunto, $mensaje, $cabeceras);
                    if ($respuesta == "success" AND $envio == TRUE) {                
                     echo '<script> window.location="index.php?action=&area1='.$cantidadArea1.'&area2='.$cantidadArea2.'&area3='.$cantidadArea3.'&area4='.$cantidadArea4.'&mayoria=TODAS&nombre='.$_POST["nombre"].'";</script>';
               }
               else{
                   echo '<script>window.location="errorTest";</script>';         
            }           
            }
            elseif ($suma == 0) {
               $datostest = array('nombre' => $_POST["nombre"], "correo"=>$_POST["email"], "telefono"=>$_POST["telefono"], "procedencia"=>$_POST["procedencia"], 'cantidadArea1' => $cantidadArea1, 'cantidadArea2' => $cantidadArea2, 'cantidadArea3' => $cantidadArea3, 'cantidadArea4' => $cantidadArea4);

                   $respuesta = Datos::resultadoTest($datostest);
                   $correo = "extension.difusion@reus.edu.mx". ", ";
                   $correo .= $_POST["email"];
                      $asunto = "RESULTADO DE TEST VOCACIONAL";
   // $correo .= $_POST["email"];
    $mensaje= 
    '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
      
      <title>RESULTADO DE TEST VOCACIONAL AL ASPIRANTE '.$_POST["nombre"].'</title>
      <style type="text/css">
      body {
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       margin:0 !important;
       width: 100% !important;
       -webkit-text-size-adjust: 100% !important;
       -ms-text-size-adjust: 100% !important;
       -webkit-font-smoothing: antialiased !important;
     }
     .tableContent img {
       border: 0 !important;
       display: block !important;
       outline: none !important;
     }
     a{
      color:#382F2E;
    }

    p, h1{
      color:#382F2E;
      margin:0;
    }
    p{
      text-align:left;
      color:#999999;
      font-size:14px;
      font-weight:normal;
      line-height:19px;
    }

    a.link1{
      color:#382F2E;
    }
    a.link2{
      font-size:16px;
      text-decoration:none;
      color:#ffffff;
    }

    h2{
      text-align:left;
       color:#222222; 
       font-size:19px;
      font-weight:normal;
    }
    div,p,ul,h1{
      margin:0;
    }

    .bgBody{
      background: #ffffff;
    }
    .bgItem{
      background: #ffffff;
    }
  
@media only screen and (max-width:480px)
    
{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
    td[class="left_pad"] 
  {
      padding-left:15px !important;
      padding-right:15px !important;
  }
     
}
  
@media only screen and (max-width:540px) 

{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
  .font {
    font-size:18px !important;
    line-height:22px !important;
    
    }
    .font1 {
    font-size:18px !important;
    line-height:22px !important;
    
    }
}

    </style>

<script type="colorScheme" class="swatch active">
{
    "name":"Default",
    "bgBody":"ffffff",
    "link":"382F2E",
    "color":"999999",
    "bgItem":"ffffff",
    "title":"222222"
}
</script>

  </head>
  <body paddingwidth="0" paddingheight="0"   style="padding-top: 0; padding-bottom: 0; padding-top: 0; padding-bottom: 0; background-repeat: repeat; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased;" offset="0" toppadding="0" leftpadding="0">

<p>&nbsp;</p>
<p>&nbsp;</p>
<!-- [if mso]>
<style type="text/css">
td,span,a{font-family: Arial, sans-serif !important;}
</style>
<![endif]--><!-- [if gte mso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
<table id="mainStructure" style="background-color: #ffffff;" border="0" width="100%" cellspacing="0" cellpadding="0">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-1 (LOGO AND MENU) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content container-->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="middle"><a style="font-size: inherit; text-decoration: none;" ><img style="max-width: 240px; display: block; margin-left: auto; margin-right: auto;" src="https://reus.edu.mx/View/images/logo02.png" alt="logo" width="100" border="0" hspace="0" vspace="0" /></a><!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="height: 1px; border-spacing: 0px; width: 20px;" border="0" width="20" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td class="h-20" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]--></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content container--> <!-- start space -->
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-1 (LOGO AND MENU) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-2 (LOGO/CONTENT AND BUTTON) --> <!--START LAYOUT-8 (CONTENT / BIG IMAGE) -->
<tbody>
<tr>
<td class="container" style="background-color: #022036; background-size: cover !important; background-position: 50% 0% !important; background-repeat: no-repeat !important;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- start big image -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td class="image-full-width" style="width: 560px;" align="center" valign="top" width="560"><a style="font-size: inherit; text-decoration: none;" ><H1 style="color: #FFFF; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;"> TEST VOCACIONAL REU</H1></a></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-8 (CONTENT / BIG IMAGE) --> <!--END LAYOUT-2 (LOGO/CONTENT AND BUTTON) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-3 (HEADING/CONTENT) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="40">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" >Hola!! <strong>'.$_POST["nombre"].'</strong></a></span></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Email:</span> '.$_POST["email"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Teléfono:</span> '.$_POST["telefono"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Bachillerato:</span> '.$_POST["procedencia"].'</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 17px; line-height: 24px; color: #888888; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Estamos felices de darte el resultado de tu test vocacional. <strong>Siempre estaremos a un mensaje de distancia para ayudarte.</strong></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H6>SEGÚN LAS RESPUESTA DEL ASPIRANTE NO PERTENECE NINGUNA DE LAS ÁREAS.</H6></a></span></td>
</tr>

<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H4>FAVOR DE REALIZAR LABOR DE CONVENCIMIENTO.</H4></a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content --> <!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-3 (HEADING/CONTENT) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-5 ( 2-COL FEATURE 2 )-->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--END LAYOUT-11 (2-COL IMAGE-LEFT / TEXT-RIGHT / BUTTON ) --></table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center"><!-- start content container-->
<tbody>
<tr>
<td valign="top">
<table class="auto-center-all" dir="rtl" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="50">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table dir="rtl" border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table class="full-width" dir="ltr" style="width: 230px;" border="0" width="230" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td style="width: 210px;" align="center" valign="top" width="210"><a style="font-size: inherit; text-decoration: none;" href="https://www.salesup.com/plantillas-correo.shtml"> <img style="max-width: 210px; display: block !important;" src="https://reus.edu.mx/View/images/karen.png" alt="images/set3-image11" width="210" /> </a></td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="min-width: 30px; height: 1px; border-spacing: 0px; width: 30px;" border="0" width="30" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td class="h-30" style="display: block; font-size: 0px; line-height: 0; border-collapse: collapse; width: 30px;" width="30" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table dir="ltr" style="width: 300px;" border="0" width="300" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="padding-left: 10px; padding-right: 10px;" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="font-size: 26px; line-height: 30px; color: #333333; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #333333; font-weight: bold; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-weight: normal; font-size: inherit; line-height: 26px; text-decoration: none;" href="https://cutt.ly/RhMGi5i">LIC. DIANA CRUZ</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="5">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; color: #52d2a9; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #52d2a9; font-size: inherit; line-height: 24px;">Tu Asesor Asignado</span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Puedes contactarme v&iacute;a <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> para resolver cualquier inquietud.</td>
</tr>
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">( <a href="https://cutt.ly/RhMGi5i">Aqu&iacute;</a> como hacer un link <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> )</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --> <!-- start button border -->
<tr>
<td style="padding-bottom: 10px;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="border-radius: 24px; border: 1px solid #ffffff; background-color: #52d2a9;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 25px; padding-right: 5px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><a class="buttonW-a" style="border: 15px; font-family: sans-serif; font-size: 13px; line-height: 1.1; text-align: center; text-decoration: none; display: block; border-radius: 3px; font-weight: bold;" href="https://api.whatsapp.com/send?phone=529981234455&amp;text=Hola%20quiero%20informes"><img style="max-width: 30px; display: block !important;" src="https://lh3.googleusercontent.com/-_-cgF4CCkaE/W6KY-2QgOVI/AAAAAAAAFBY/GTpnpqOyQdwFG13J5DWUFLZZkdEYlOg2ACL0BGAYYCw/h32/2018-09-19.png" alt="set3-icon2_circle-googleplus" width="20" border="0" hspace="0" vspace="0" /></a></td>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 5px; padding-right: 25px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><span style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px;"> <a style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px; text-decoration: none;" href="https://cutt.ly/RhMGi5i"> Quiero contactarte </a> </span></td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end button border --></tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content container--></tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-13 ( 3-COL ICON / TEXT )  --> <!--END LAYOUT-13 ( 3-COL ICON / TEXT ) --></table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-15 ( SOCIAL ICON )  -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --> <!-- start social icon -->
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table style="margin: 0 auto;" border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.facebook.com/unireu.mx/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-T3QL7b0Hk6Q/W194VPNqqhI/AAAAAAAAEoo/ENlWzMRQOpMw5lvRWSMfs-WMYG7OIWTgACK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-facebook" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://twitter.com/uni_reu"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-yLEUWJXI-Fw/W194XFv-OWI/AAAAAAAAEos/SKzdZfaw4VoSxEID0yRL0ema3OUVWPGEQCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-twitter" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.instagram.com/unireu/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-ZEkSIzJ0Mcg/W194di0K8kI/AAAAAAAAEo8/Lh2WIHShM9cbX7SoELm2vjerNyCTn-cowCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-instagram" width="20" border="0" hspace="0" vspace="0" /> </a></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end social icon -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!-- end space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end social icon -->
<tr>

</tr>
<!-- start space -->
<tr>
<td valign="top" height="15">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-15 ( SOCIAL ICON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-16 ( UNSUBSCRIBE ) -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-16 ( UNSUBSCRIBE ) --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>

   
      </body>
      </html>';
                            $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
                            $cabeceras .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
                    $cabeceras .= 'From: <extension.difusion@reus.edu.mx>' . "\r\n";

                   $envio = mail($correo, $asunto, $mensaje, $cabeceras);
                    if ($respuesta == "success" AND $envio == TRUE) {                
                    echo '<script> window.location="index.php?action=&area1='.$cantidadArea1.'&area2='.$cantidadArea2.'&area3='.$cantidadArea3.'&area4='.$cantidadArea4.'&mayoria=NADA&nombre='.$_POST["nombre"].'";</script>';
               }
               else{
                   echo '<script>window.location="errorTest";</script>';         
            }                 
          }




             elseif ($cantidadArea1 == $cantidadArea2 ) {
                $datostest = array('nombre' => $_POST["nombre"], "correo"=>$_POST["email"], "telefono"=>$_POST["telefono"], "procedencia"=>$_POST["procedencia"], 'cantidadArea1' => $cantidadArea1, 'cantidadArea2' => $cantidadArea2, 'cantidadArea3' => $cantidadArea3, 'cantidadArea4' => $cantidadArea4);

                   $respuesta = Datos::resultadoTest($datostest);
                   $correo = "extension.difusion@reus.edu.mx". ", ";
                   $correo .= $_POST["email"];
                       $asunto = "RESULTADO DE TEST VOCACIONAL";
   // $correo .= $_POST["email"];
    $mensaje= 
    '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
      
      <title>RESULTADO DE TEST VOCACIONAL AL ASPIRANTE '.$_POST["nombre"].'</title>
      <style type="text/css">
      body {
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       margin:0 !important;
       width: 100% !important;
       -webkit-text-size-adjust: 100% !important;
       -ms-text-size-adjust: 100% !important;
       -webkit-font-smoothing: antialiased !important;
     }
     .tableContent img {
       border: 0 !important;
       display: block !important;
       outline: none !important;
     }
     a{
      color:#382F2E;
    }

    p, h1{
      color:#382F2E;
      margin:0;
    }
    p{
      text-align:left;
      color:#999999;
      font-size:14px;
      font-weight:normal;
      line-height:19px;
    }

    a.link1{
      color:#382F2E;
    }
    a.link2{
      font-size:16px;
      text-decoration:none;
      color:#ffffff;
    }

    h2{
      text-align:left;
       color:#222222; 
       font-size:19px;
      font-weight:normal;
    }
    div,p,ul,h1{
      margin:0;
    }

    .bgBody{
      background: #ffffff;
    }
    .bgItem{
      background: #ffffff;
    }
  
@media only screen and (max-width:480px)
    
{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
    td[class="left_pad"] 
  {
      padding-left:15px !important;
      padding-right:15px !important;
  }
     
}
  
@media only screen and (max-width:540px) 

{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
  .font {
    font-size:18px !important;
    line-height:22px !important;
    
    }
    .font1 {
    font-size:18px !important;
    line-height:22px !important;
    
    }
}

    </style>

<script type="colorScheme" class="swatch active">
{
    "name":"Default",
    "bgBody":"ffffff",
    "link":"382F2E",
    "color":"999999",
    "bgItem":"ffffff",
    "title":"222222"
}
</script>

  </head>
  <body paddingwidth="0" paddingheight="0"   style="padding-top: 0; padding-bottom: 0; padding-top: 0; padding-bottom: 0; background-repeat: repeat; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased;" offset="0" toppadding="0" leftpadding="0">

<p>&nbsp;</p>
<p>&nbsp;</p>
<!-- [if mso]>
<style type="text/css">
td,span,a{font-family: Arial, sans-serif !important;}
</style>
<![endif]--><!-- [if gte mso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
<table id="mainStructure" style="background-color: #ffffff;" border="0" width="100%" cellspacing="0" cellpadding="0">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-1 (LOGO AND MENU) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content container-->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="middle"><a style="font-size: inherit; text-decoration: none;" ><img style="max-width: 240px; display: block; margin-left: auto; margin-right: auto;" src="https://reus.edu.mx/View/images/logo02.png" alt="logo" width="100" border="0" hspace="0" vspace="0" /></a><!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="height: 1px; border-spacing: 0px; width: 20px;" border="0" width="20" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td class="h-20" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]--></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content container--> <!-- start space -->
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-1 (LOGO AND MENU) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-2 (LOGO/CONTENT AND BUTTON) --> <!--START LAYOUT-8 (CONTENT / BIG IMAGE) -->
<tbody>
<tr>
<td class="container" style="background-color: #022036; background-size: cover !important; background-position: 50% 0% !important; background-repeat: no-repeat !important;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- start big image -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td class="image-full-width" style="width: 560px;" align="center" valign="top" width="560"><a style="font-size: inherit; text-decoration: none;" ><H1 style="color: #FFFF; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;"> TEST VOCACIONAL REU</H1></a></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-8 (CONTENT / BIG IMAGE) --> <!--END LAYOUT-2 (LOGO/CONTENT AND BUTTON) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-3 (HEADING/CONTENT) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="40">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" >Hola!! <strong>'.$_POST["nombre"].'</strong></a></span></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Email:</span> '.$_POST["email"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Teléfono:</span> '.$_POST["telefono"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Bachillerato:</span> '.$_POST["procedencia"].'</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 17px; line-height: 24px; color: #888888; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Estamos felices de darte el resultado de tu test vocacional. <strong>Siempre estaremos a un mensaje de distancia para ayudarte.</strong></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H6>SEGÚN LAS RESPUESTA PERTENECES AL ÁREAS VOCACIONAL 1 Y 2, INTEGRAN LAS LICENCIATURAS EN:</H6></a></span></td>
</tr>

<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H4>DISEÑO GRÁFICO, COMUNICACIÓN, CIENCIAS DE LA COMUNICACIÓN, DERECHO, PEDAGOGÍA, PSICOLOGÍA, CRIMININOLOGÍA Y CRIMINALÍSICA, CULTURA FÍSICA Y DEPORTES Y SEGURIDAD PÚBLICA.</H4></a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content --> <!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-3 (HEADING/CONTENT) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-5 ( 2-COL FEATURE 2 )-->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--END LAYOUT-11 (2-COL IMAGE-LEFT / TEXT-RIGHT / BUTTON ) --></table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center"><!-- start content container-->
<tbody>
<tr>
<td valign="top">
<table class="auto-center-all" dir="rtl" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="50">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table dir="rtl" border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table class="full-width" dir="ltr" style="width: 230px;" border="0" width="230" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td style="width: 210px;" align="center" valign="top" width="210"><a style="font-size: inherit; text-decoration: none;" href="https://www.salesup.com/plantillas-correo.shtml"> <img style="max-width: 210px; display: block !important;" src="https://reus.edu.mx/View/images/karen.png" alt="images/set3-image11" width="210" /> </a></td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="min-width: 30px; height: 1px; border-spacing: 0px; width: 30px;" border="0" width="30" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td class="h-30" style="display: block; font-size: 0px; line-height: 0; border-collapse: collapse; width: 30px;" width="30" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table dir="ltr" style="width: 300px;" border="0" width="300" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="padding-left: 10px; padding-right: 10px;" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="font-size: 26px; line-height: 30px; color: #333333; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #333333; font-weight: bold; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-weight: normal; font-size: inherit; line-height: 26px; text-decoration: none;" href="https://cutt.ly/RhMGi5i">LIC. DIANA CRUZ</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="5">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; color: #52d2a9; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #52d2a9; font-size: inherit; line-height: 24px;">Tu Asesor Asignado</span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Puedes contactarme v&iacute;a <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> para resolver cualquier inquietud.</td>
</tr>
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">( <a href="https://cutt.ly/RhMGi5i">Aqu&iacute;</a> como hacer un link <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> )</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --> <!-- start button border -->
<tr>
<td style="padding-bottom: 10px;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="border-radius: 24px; border: 1px solid #ffffff; background-color: #52d2a9;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 25px; padding-right: 5px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><a class="buttonW-a" style="border: 15px; font-family: sans-serif; font-size: 13px; line-height: 1.1; text-align: center; text-decoration: none; display: block; border-radius: 3px; font-weight: bold;" href="https://api.whatsapp.com/send?phone=529981234455&amp;text=Hola%20quiero%20informes"><img style="max-width: 30px; display: block !important;" src="https://lh3.googleusercontent.com/-_-cgF4CCkaE/W6KY-2QgOVI/AAAAAAAAFBY/GTpnpqOyQdwFG13J5DWUFLZZkdEYlOg2ACL0BGAYYCw/h32/2018-09-19.png" alt="set3-icon2_circle-googleplus" width="20" border="0" hspace="0" vspace="0" /></a></td>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 5px; padding-right: 25px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><span style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px;"> <a style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px; text-decoration: none;" href="https://cutt.ly/RhMGi5i"> Quiero contactarte </a> </span></td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end button border --></tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content container--></tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-13 ( 3-COL ICON / TEXT )  --> <!--END LAYOUT-13 ( 3-COL ICON / TEXT ) --></table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-15 ( SOCIAL ICON )  -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --> <!-- start social icon -->
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table style="margin: 0 auto;" border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.facebook.com/unireu.mx/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-T3QL7b0Hk6Q/W194VPNqqhI/AAAAAAAAEoo/ENlWzMRQOpMw5lvRWSMfs-WMYG7OIWTgACK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-facebook" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.instagram.com/unireu/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-yLEUWJXI-Fw/W194XFv-OWI/AAAAAAAAEos/SKzdZfaw4VoSxEID0yRL0ema3OUVWPGEQCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-twitter" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.instagram.com/unireu/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-ZEkSIzJ0Mcg/W194di0K8kI/AAAAAAAAEo8/Lh2WIHShM9cbX7SoELm2vjerNyCTn-cowCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-instagram" width="20" border="0" hspace="0" vspace="0" /> </a></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end social icon -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!-- end space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end social icon -->
<tr>

</tr>
<!-- start space -->
<tr>
<td valign="top" height="15">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-15 ( SOCIAL ICON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-16 ( UNSUBSCRIBE ) -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-16 ( UNSUBSCRIBE ) --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>

   
      </body>
      </html>';
                            $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
                            $cabeceras .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
         $cabeceras .= 'From: <extension.difusion@reus.edu.mx>' . "\r\n";

                   $envio = mail($correo, $asunto, $mensaje, $cabeceras);
                    if ($respuesta == "success" AND $envio == TRUE) {                
                  echo '<script> window.location="index.php?action=&area1='.$cantidadArea1.'&area2='.$cantidadArea2.'&area3='.$cantidadArea3.'&area4='.$cantidadArea4.'&mayoria=Area1&mayoria2=Area2&nombre='.$_POST["nombre"].';</script>';
               }
               else{
                   echo '<script>window.location="errorTest";</script>';         
            }          

                      
            }
            elseif ($cantidadArea1 == $cantidadArea3 ) {
               $datostest = array('nombre' => $_POST["nombre"], "correo"=>$_POST["email"], "telefono"=>$_POST["telefono"], "procedencia"=>$_POST["procedencia"], 'cantidadArea1' => $cantidadArea1, 'cantidadArea2' => $cantidadArea2, 'cantidadArea3' => $cantidadArea3, 'cantidadArea4' => $cantidadArea4);

                   $respuesta = Datos::resultadoTest($datostest);
                  $correo = "extension.difusion@reus.edu.mx". ", ";
                   $correo .= $_POST["email"];
                      $asunto = "RESULTADO DE TEST VOCACIONAL";
   // $correo .= $_POST["email"];
    $mensaje= 
    '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
      
      <title>RESULTADO DE TEST VOCACIONAL AL ASPIRANTE '.$_POST["nombre"].'</title>
      <style type="text/css">
      body {
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       margin:0 !important;
       width: 100% !important;
       -webkit-text-size-adjust: 100% !important;
       -ms-text-size-adjust: 100% !important;
       -webkit-font-smoothing: antialiased !important;
     }
     .tableContent img {
       border: 0 !important;
       display: block !important;
       outline: none !important;
     }
     a{
      color:#382F2E;
    }

    p, h1{
      color:#382F2E;
      margin:0;
    }
    p{
      text-align:left;
      color:#999999;
      font-size:14px;
      font-weight:normal;
      line-height:19px;
    }

    a.link1{
      color:#382F2E;
    }
    a.link2{
      font-size:16px;
      text-decoration:none;
      color:#ffffff;
    }

    h2{
      text-align:left;
       color:#222222; 
       font-size:19px;
      font-weight:normal;
    }
    div,p,ul,h1{
      margin:0;
    }

    .bgBody{
      background: #ffffff;
    }
    .bgItem{
      background: #ffffff;
    }
  
@media only screen and (max-width:480px)
    
{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
    td[class="left_pad"] 
  {
      padding-left:15px !important;
      padding-right:15px !important;
  }
     
}
  
@media only screen and (max-width:540px) 

{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
  .font {
    font-size:18px !important;
    line-height:22px !important;
    
    }
    .font1 {
    font-size:18px !important;
    line-height:22px !important;
    
    }
}

    </style>

<script type="colorScheme" class="swatch active">
{
    "name":"Default",
    "bgBody":"ffffff",
    "link":"382F2E",
    "color":"999999",
    "bgItem":"ffffff",
    "title":"222222"
}
</script>

  </head>
  <body paddingwidth="0" paddingheight="0"   style="padding-top: 0; padding-bottom: 0; padding-top: 0; padding-bottom: 0; background-repeat: repeat; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased;" offset="0" toppadding="0" leftpadding="0">

<p>&nbsp;</p>
<p>&nbsp;</p>
<!-- [if mso]>
<style type="text/css">
td,span,a{font-family: Arial, sans-serif !important;}
</style>
<![endif]--><!-- [if gte mso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
<table id="mainStructure" style="background-color: #ffffff;" border="0" width="100%" cellspacing="0" cellpadding="0">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-1 (LOGO AND MENU) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content container-->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="middle"><a style="font-size: inherit; text-decoration: none;" ><img style="max-width: 240px; display: block; margin-left: auto; margin-right: auto;" src="https://reus.edu.mx/View/images/logo02.png" alt="logo" width="100" border="0" hspace="0" vspace="0" /></a><!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="height: 1px; border-spacing: 0px; width: 20px;" border="0" width="20" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td class="h-20" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]--></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content container--> <!-- start space -->
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-1 (LOGO AND MENU) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-2 (LOGO/CONTENT AND BUTTON) --> <!--START LAYOUT-8 (CONTENT / BIG IMAGE) -->
<tbody>
<tr>
<td class="container" style="background-color: #022036; background-size: cover !important; background-position: 50% 0% !important; background-repeat: no-repeat !important;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- start big image -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td class="image-full-width" style="width: 560px;" align="center" valign="top" width="560"><a style="font-size: inherit; text-decoration: none;" ><H1 style="color: #FFFF; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;"> TEST VOCACIONAL REU</H1></a></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-8 (CONTENT / BIG IMAGE) --> <!--END LAYOUT-2 (LOGO/CONTENT AND BUTTON) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-3 (HEADING/CONTENT) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="40">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" >Hola!! <strong>'.$_POST["nombre"].'</strong></a></span></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Email:</span> '.$_POST["email"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Teléfono:</span> '.$_POST["telefono"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Bachillerato:</span> '.$_POST["procedencia"].'</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 17px; line-height: 24px; color: #888888; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Estamos felices de darte el resultado de tu test vocacional. <strong>Siempre estaremos a un mensaje de distancia para ayudarte.</strong></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H6>SEGÚN LAS RESPUESTA PERTENECES AL ÁREAS VOCACIONAL 1 Y 3, INTEGRAN LAS LICENCIATURAS EN:</H6></a></span></td>
</tr>

<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H4>DISEÑÓ GRÁFICO, COMUNICACIÓN, CIENCIAS DE LA COMUNICACIÓN, ADMINISTRACIÓN, CONTADURÍA Y GASTONOMÍA.</H4></a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content --> <!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-3 (HEADING/CONTENT) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-5 ( 2-COL FEATURE 2 )-->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--END LAYOUT-11 (2-COL IMAGE-LEFT / TEXT-RIGHT / BUTTON ) --></table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center"><!-- start content container-->
<tbody>
<tr>
<td valign="top">
<table class="auto-center-all" dir="rtl" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="50">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table dir="rtl" border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table class="full-width" dir="ltr" style="width: 230px;" border="0" width="230" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td style="width: 210px;" align="center" valign="top" width="210"><a style="font-size: inherit; text-decoration: none;" href="https://www.salesup.com/plantillas-correo.shtml"> <img style="max-width: 210px; display: block !important;" src="https://reus.edu.mx/View/images/karen.png" alt="images/set3-image11" width="210" /> </a></td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="min-width: 30px; height: 1px; border-spacing: 0px; width: 30px;" border="0" width="30" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td class="h-30" style="display: block; font-size: 0px; line-height: 0; border-collapse: collapse; width: 30px;" width="30" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table dir="ltr" style="width: 300px;" border="0" width="300" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="padding-left: 10px; padding-right: 10px;" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="font-size: 26px; line-height: 30px; color: #333333; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #333333; font-weight: bold; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-weight: normal; font-size: inherit; line-height: 26px; text-decoration: none;" href="https://cutt.ly/RhMGi5i">LIC. DIANA CRUZ</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="5">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; color: #52d2a9; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #52d2a9; font-size: inherit; line-height: 24px;">Tu Asesor Asignado</span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Puedes contactarme v&iacute;a <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> para resolver cualquier inquietud.</td>
</tr>
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">( <a href="https://cutt.ly/RhMGi5i">Aqu&iacute;</a> como hacer un link <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> )</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --> <!-- start button border -->
<tr>
<td style="padding-bottom: 10px;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="border-radius: 24px; border: 1px solid #ffffff; background-color: #52d2a9;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 25px; padding-right: 5px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><a class="buttonW-a" style="border: 15px; font-family: sans-serif; font-size: 13px; line-height: 1.1; text-align: center; text-decoration: none; display: block; border-radius: 3px; font-weight: bold;" href="https://api.whatsapp.com/send?phone=529981234455&amp;text=Hola%20quiero%20informes"><img style="max-width: 30px; display: block !important;" src="https://lh3.googleusercontent.com/-_-cgF4CCkaE/W6KY-2QgOVI/AAAAAAAAFBY/GTpnpqOyQdwFG13J5DWUFLZZkdEYlOg2ACL0BGAYYCw/h32/2018-09-19.png" alt="set3-icon2_circle-googleplus" width="20" border="0" hspace="0" vspace="0" /></a></td>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 5px; padding-right: 25px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><span style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px;"> <a style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px; text-decoration: none;" href="https://cutt.ly/RhMGi5i"> Quiero contactarte </a> </span></td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end button border --></tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content container--></tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-13 ( 3-COL ICON / TEXT )  --> <!--END LAYOUT-13 ( 3-COL ICON / TEXT ) --></table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-15 ( SOCIAL ICON )  -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --> <!-- start social icon -->
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table style="margin: 0 auto;" border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.facebook.com/unireu.mx/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-T3QL7b0Hk6Q/W194VPNqqhI/AAAAAAAAEoo/ENlWzMRQOpMw5lvRWSMfs-WMYG7OIWTgACK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-facebook" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://twitter.com/uni_reu"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-yLEUWJXI-Fw/W194XFv-OWI/AAAAAAAAEos/SKzdZfaw4VoSxEID0yRL0ema3OUVWPGEQCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-twitter" width="20" border="0" hspace="0" vspace="0" /> </a></td>

<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.instagram.com/unireu/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-ZEkSIzJ0Mcg/W194di0K8kI/AAAAAAAAEo8/Lh2WIHShM9cbX7SoELm2vjerNyCTn-cowCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-instagram" width="20" border="0" hspace="0" vspace="0" /> </a></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end social icon -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!-- end space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end social icon -->
<tr>

</tr>
<!-- start space -->
<tr>
<td valign="top" height="15">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-15 ( SOCIAL ICON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-16 ( UNSUBSCRIBE ) -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-16 ( UNSUBSCRIBE ) --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>

   
      </body>
      </html>';
                            $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
                            $cabeceras .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
              $cabeceras .= 'From: <extension.difusion@reus.edu.mx>' . "\r\n";

                   $envio = mail($correo, $asunto, $mensaje, $cabeceras);
                    if ($respuesta == "success" AND $envio == TRUE) {                
                  echo '<script> window.location="index.php?action=&area1='.$cantidadArea1.'&area2='.$cantidadArea2.'&area3='.$cantidadArea3.'&area4='.$cantidadArea4.'&mayoria=Area1&mayoria3=Area3&nombre='.$_POST["nombre"].'";</script>';
               }
               else{
                   echo '<script>window.location="errorTest";</script>';         
            }


                      
            }
            elseif ($cantidadArea1 == $cantidadArea4 ) {
               $datostest = array('nombre' => $_POST["nombre"], "correo"=>$_POST["email"], "telefono"=>$_POST["telefono"], "procedencia"=>$_POST["procedencia"], 'cantidadArea1' => $cantidadArea1, 'cantidadArea2' => $cantidadArea2, 'cantidadArea3' => $cantidadArea3, 'cantidadArea4' => $cantidadArea4);

                   $respuesta = Datos::resultadoTest($datostest);
                    $correo = "extension.difusion@reus.edu.mx". ", ";
                    $correo .= $_POST["email"];
                       $asunto = "RESULTADO DE TEST VOCACIONAL";
   // $correo .= $_POST["email"];
    $mensaje= 
    '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
      
      <title>RESULTADO DE TEST VOCACIONAL AL ASPIRANTE '.$_POST["nombre"].'</title>
      <style type="text/css">
      body {
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       margin:0 !important;
       width: 100% !important;
       -webkit-text-size-adjust: 100% !important;
       -ms-text-size-adjust: 100% !important;
       -webkit-font-smoothing: antialiased !important;
     }
     .tableContent img {
       border: 0 !important;
       display: block !important;
       outline: none !important;
     }
     a{
      color:#382F2E;
    }

    p, h1{
      color:#382F2E;
      margin:0;
    }
    p{
      text-align:left;
      color:#999999;
      font-size:14px;
      font-weight:normal;
      line-height:19px;
    }

    a.link1{
      color:#382F2E;
    }
    a.link2{
      font-size:16px;
      text-decoration:none;
      color:#ffffff;
    }

    h2{
      text-align:left;
       color:#222222; 
       font-size:19px;
      font-weight:normal;
    }
    div,p,ul,h1{
      margin:0;
    }

    .bgBody{
      background: #ffffff;
    }
    .bgItem{
      background: #ffffff;
    }
  
@media only screen and (max-width:480px)
    
{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
    td[class="left_pad"] 
  {
      padding-left:15px !important;
      padding-right:15px !important;
  }
     
}
  
@media only screen and (max-width:540px) 

{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
  .font {
    font-size:18px !important;
    line-height:22px !important;
    
    }
    .font1 {
    font-size:18px !important;
    line-height:22px !important;
    
    }
}

    </style>

<script type="colorScheme" class="swatch active">
{
    "name":"Default",
    "bgBody":"ffffff",
    "link":"382F2E",
    "color":"999999",
    "bgItem":"ffffff",
    "title":"222222"
}
</script>

  </head>
  <body paddingwidth="0" paddingheight="0"   style="padding-top: 0; padding-bottom: 0; padding-top: 0; padding-bottom: 0; background-repeat: repeat; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased;" offset="0" toppadding="0" leftpadding="0">

<p>&nbsp;</p>
<p>&nbsp;</p>
<!-- [if mso]>
<style type="text/css">
td,span,a{font-family: Arial, sans-serif !important;}
</style>
<![endif]--><!-- [if gte mso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
<table id="mainStructure" style="background-color: #ffffff;" border="0" width="100%" cellspacing="0" cellpadding="0">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-1 (LOGO AND MENU) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content container-->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="middle"><a style="font-size: inherit; text-decoration: none;" ><img style="max-width: 240px; display: block; margin-left: auto; margin-right: auto;" src="https://reus.edu.mx/View/images/logo02.png" alt="logo" width="100" border="0" hspace="0" vspace="0" /></a><!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="height: 1px; border-spacing: 0px; width: 20px;" border="0" width="20" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td class="h-20" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]--></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content container--> <!-- start space -->
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-1 (LOGO AND MENU) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-2 (LOGO/CONTENT AND BUTTON) --> <!--START LAYOUT-8 (CONTENT / BIG IMAGE) -->
<tbody>
<tr>
<td class="container" style="background-color: #022036; background-size: cover !important; background-position: 50% 0% !important; background-repeat: no-repeat !important;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- start big image -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td class="image-full-width" style="width: 560px;" align="center" valign="top" width="560"><a style="font-size: inherit; text-decoration: none;" ><H1 style="color: #FFFF; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;"> TEST VOCACIONAL REU</H1></a></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-8 (CONTENT / BIG IMAGE) --> <!--END LAYOUT-2 (LOGO/CONTENT AND BUTTON) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-3 (HEADING/CONTENT) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="40">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" >Hola!! <strong>'.$_POST["nombre"].'</strong></a></span></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Email:</span> '.$_POST["email"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Teléfono:</span> '.$_POST["telefono"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Bachillerato:</span> '.$_POST["procedencia"].'</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 17px; line-height: 24px; color: #888888; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Estamos felices de darte el resultado de tu test vocacional. <strong>Siempre estaremos a un mensaje de distancia para ayudarte.</strong></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H6>SEGÚN LAS RESPUESTA PERTENECES AL ÁREAS VOCACIONAL 1 Y 4, INTEGRAN LAS LICENCIATURAS EN:</H6></a></span></td>
</tr>

<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H4>DISEÑÓ GRÁFICO, COMUNICACIÓN, CIENCIAS DE LA COMUNICACIÓN, ARQUITECTURA, INFORMÁTICA Y ING. SISTEMAS COMPUTACIONALES.</H4></a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content --> <!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-3 (HEADING/CONTENT) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-5 ( 2-COL FEATURE 2 )-->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--END LAYOUT-11 (2-COL IMAGE-LEFT / TEXT-RIGHT / BUTTON ) --></table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center"><!-- start content container-->
<tbody>
<tr>
<td valign="top">
<table class="auto-center-all" dir="rtl" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="50">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table dir="rtl" border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table class="full-width" dir="ltr" style="width: 230px;" border="0" width="230" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td style="width: 210px;" align="center" valign="top" width="210"><a style="font-size: inherit; text-decoration: none;" href="https://www.salesup.com/plantillas-correo.shtml"> <img style="max-width: 210px; display: block !important;" src="https://reus.edu.mx/View/images/karen.png" alt="images/set3-image11" width="210" /> </a></td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="min-width: 30px; height: 1px; border-spacing: 0px; width: 30px;" border="0" width="30" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td class="h-30" style="display: block; font-size: 0px; line-height: 0; border-collapse: collapse; width: 30px;" width="30" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table dir="ltr" style="width: 300px;" border="0" width="300" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="padding-left: 10px; padding-right: 10px;" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="font-size: 26px; line-height: 30px; color: #333333; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #333333; font-weight: bold; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-weight: normal; font-size: inherit; line-height: 26px; text-decoration: none;" href="https://cutt.ly/RhMGi5i">LIC. DIANA CRUZ</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="5">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; color: #52d2a9; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #52d2a9; font-size: inherit; line-height: 24px;">Tu Asesor Asignado</span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Puedes contactarme v&iacute;a <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> para resolver cualquier inquietud.</td>
</tr>
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">( <a href="https://cutt.ly/RhMGi5i">Aqu&iacute;</a> como hacer un link <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> )</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --> <!-- start button border -->
<tr>
<td style="padding-bottom: 10px;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="border-radius: 24px; border: 1px solid #ffffff; background-color: #52d2a9;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 25px; padding-right: 5px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><a class="buttonW-a" style="border: 15px; font-family: sans-serif; font-size: 13px; line-height: 1.1; text-align: center; text-decoration: none; display: block; border-radius: 3px; font-weight: bold;" href="https://api.whatsapp.com/send?phone=529981234455&amp;text=Hola%20quiero%20informes"><img style="max-width: 30px; display: block !important;" src="https://lh3.googleusercontent.com/-_-cgF4CCkaE/W6KY-2QgOVI/AAAAAAAAFBY/GTpnpqOyQdwFG13J5DWUFLZZkdEYlOg2ACL0BGAYYCw/h32/2018-09-19.png" alt="set3-icon2_circle-googleplus" width="20" border="0" hspace="0" vspace="0" /></a></td>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 5px; padding-right: 25px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><span style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px;"> <a style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px; text-decoration: none;" href="https://cutt.ly/RhMGi5i"> Quiero contactarte </a> </span></td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end button border --></tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content container--></tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-13 ( 3-COL ICON / TEXT )  --> <!--END LAYOUT-13 ( 3-COL ICON / TEXT ) --></table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-15 ( SOCIAL ICON )  -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --> <!-- start social icon -->
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table style="margin: 0 auto;" border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.facebook.com/unireu.mx/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-T3QL7b0Hk6Q/W194VPNqqhI/AAAAAAAAEoo/ENlWzMRQOpMw5lvRWSMfs-WMYG7OIWTgACK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-facebook" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://twitter.com/uni_reu"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-yLEUWJXI-Fw/W194XFv-OWI/AAAAAAAAEos/SKzdZfaw4VoSxEID0yRL0ema3OUVWPGEQCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-twitter" width="20" border="0" hspace="0" vspace="0" /> </a></td>



<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.instagram.com/unireu/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-ZEkSIzJ0Mcg/W194di0K8kI/AAAAAAAAEo8/Lh2WIHShM9cbX7SoELm2vjerNyCTn-cowCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-instagram" width="20" border="0" hspace="0" vspace="0" /> </a></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end social icon -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!-- end space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end social icon -->
<tr>

</tr>
<!-- start space -->
<tr>
<td valign="top" height="15">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-15 ( SOCIAL ICON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-16 ( UNSUBSCRIBE ) -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-16 ( UNSUBSCRIBE ) --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>

   
      </body>
      </html>';
                            $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
                            $cabeceras .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
                $cabeceras .= 'From: <extension.difusion@reus.edu.mx>' . "\r\n";

                   $envio = mail($correo, $asunto, $mensaje, $cabeceras);
                    if ($respuesta == "success" AND $envio == TRUE) {                
                 echo '<script> window.location="index.php?action=&area1='.$cantidadArea1.'&area2='.$cantidadArea2.'&area3='.$cantidadArea3.'&area4='.$cantidadArea4.'&mayoria=Area1&mayoria4=Area4&nombre='.$_POST["nombre"].'";</script>';
               }
               else{
                   echo '<script>window.location="errorTest";</script>';         
            }

                     
            }
           

            
            elseif ($cantidadArea2 == $cantidadArea3 ) {
               $datostest = array('nombre' => $_POST["nombre"], "correo"=>$_POST["email"], "telefono"=>$_POST["telefono"], "procedencia"=>$_POST["procedencia"], 'cantidadArea1' => $cantidadArea1, 'cantidadArea2' => $cantidadArea2, 'cantidadArea3' => $cantidadArea3, 'cantidadArea4' => $cantidadArea4);

                   $respuesta = Datos::resultadoTest($datostest);
                    $correo = "extension.difusion@reus.edu.mx". ", ";
                   $correo .= $_POST["email"];
                       $asunto = "RESULTADO DE TEST VOCACIONAL";
  //  $correo .= $_POST["email"];
    $mensaje= 
    '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
      
      <title>RESULTADO DE TEST VOCACIONAL AL ASPIRANTE '.$_POST["nombre"].'</title>
      <style type="text/css">
      body {
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       margin:0 !important;
       width: 100% !important;
       -webkit-text-size-adjust: 100% !important;
       -ms-text-size-adjust: 100% !important;
       -webkit-font-smoothing: antialiased !important;
     }
     .tableContent img {
       border: 0 !important;
       display: block !important;
       outline: none !important;
     }
     a{
      color:#382F2E;
    }

    p, h1{
      color:#382F2E;
      margin:0;
    }
    p{
      text-align:left;
      color:#999999;
      font-size:14px;
      font-weight:normal;
      line-height:19px;
    }

    a.link1{
      color:#382F2E;
    }
    a.link2{
      font-size:16px;
      text-decoration:none;
      color:#ffffff;
    }

    h2{
      text-align:left;
       color:#222222; 
       font-size:19px;
      font-weight:normal;
    }
    div,p,ul,h1{
      margin:0;
    }

    .bgBody{
      background: #ffffff;
    }
    .bgItem{
      background: #ffffff;
    }
  
@media only screen and (max-width:480px)
    
{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
    td[class="left_pad"] 
  {
      padding-left:15px !important;
      padding-right:15px !important;
  }
     
}
  
@media only screen and (max-width:540px) 

{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
  .font {
    font-size:18px !important;
    line-height:22px !important;
    
    }
    .font1 {
    font-size:18px !important;
    line-height:22px !important;
    
    }
}

    </style>

<script type="colorScheme" class="swatch active">
{
    "name":"Default",
    "bgBody":"ffffff",
    "link":"382F2E",
    "color":"999999",
    "bgItem":"ffffff",
    "title":"222222"
}
</script>

  </head>
  <body paddingwidth="0" paddingheight="0"   style="padding-top: 0; padding-bottom: 0; padding-top: 0; padding-bottom: 0; background-repeat: repeat; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased;" offset="0" toppadding="0" leftpadding="0">

<p>&nbsp;</p>
<p>&nbsp;</p>
<!-- [if mso]>
<style type="text/css">
td,span,a{font-family: Arial, sans-serif !important;}
</style>
<![endif]--><!-- [if gte mso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
<table id="mainStructure" style="background-color: #ffffff;" border="0" width="100%" cellspacing="0" cellpadding="0">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-1 (LOGO AND MENU) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content container-->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="middle"><a style="font-size: inherit; text-decoration: none;" ><img style="max-width: 240px; display: block; margin-left: auto; margin-right: auto;" src="https://reus.edu.mx/View/images/logo02.png" alt="logo" width="100" border="0" hspace="0" vspace="0" /></a><!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="height: 1px; border-spacing: 0px; width: 20px;" border="0" width="20" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td class="h-20" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]--></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content container--> <!-- start space -->
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-1 (LOGO AND MENU) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-2 (LOGO/CONTENT AND BUTTON) --> <!--START LAYOUT-8 (CONTENT / BIG IMAGE) -->
<tbody>
<tr>
<td class="container" style="background-color: #022036; background-size: cover !important; background-position: 50% 0% !important; background-repeat: no-repeat !important;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- start big image -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td class="image-full-width" style="width: 560px;" align="center" valign="top" width="560"><a style="font-size: inherit; text-decoration: none;" ><H1 style="color: #FFFF; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;"> TEST VOCACIONAL REU</H1></a></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-8 (CONTENT / BIG IMAGE) --> <!--END LAYOUT-2 (LOGO/CONTENT AND BUTTON) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-3 (HEADING/CONTENT) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="40">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" >Hola!! <strong>'.$_POST["nombre"].'</strong></a></span></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Email:</span> '.$_POST["email"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Teléfono:</span> '.$_POST["telefono"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Bachillerato:</span> '.$_POST["procedencia"].'</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 17px; line-height: 24px; color: #888888; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Estamos felices de darte el resultado de tu test vocacional. <strong>Siempre estaremos a un mensaje de distancia para ayudarte.</strong></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H6>SEGÚN LAS RESPUESTA PERTENECES AL ÁREAS VOCACIONAL 2 Y 3, INTEGRAN LAS LICENCIATURAS EN:</H6></a></span></td>
</tr>

<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H4>DERECHO, PEDAGOGÍA, SPICOLOGÍA, CRIMININOLOGÍA Y CRIMINALÍSICA, CULTURA FÍSICA Y DEPORTES, SEGURIDAD PÚBLICA, ADMINISTRACIÓN, CONTADURÍA Y GASTONOMÍA.</H4></a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content --> <!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-3 (HEADING/CONTENT) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-5 ( 2-COL FEATURE 2 )-->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--END LAYOUT-11 (2-COL IMAGE-LEFT / TEXT-RIGHT / BUTTON ) --></table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center"><!-- start content container-->
<tbody>
<tr>
<td valign="top">
<table class="auto-center-all" dir="rtl" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="50">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table dir="rtl" border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table class="full-width" dir="ltr" style="width: 230px;" border="0" width="230" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td style="width: 210px;" align="center" valign="top" width="210"><a style="font-size: inherit; text-decoration: none;" href="https://www.salesup.com/plantillas-correo.shtml"> <img style="max-width: 210px; display: block !important;" src="https://reus.edu.mx/View/images/karen.png" alt="images/set3-image11" width="210" /> </a></td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="min-width: 30px; height: 1px; border-spacing: 0px; width: 30px;" border="0" width="30" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td class="h-30" style="display: block; font-size: 0px; line-height: 0; border-collapse: collapse; width: 30px;" width="30" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table dir="ltr" style="width: 300px;" border="0" width="300" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="padding-left: 10px; padding-right: 10px;" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="font-size: 26px; line-height: 30px; color: #333333; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #333333; font-weight: bold; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-weight: normal; font-size: inherit; line-height: 26px; text-decoration: none;" href="https://cutt.ly/RhMGi5i">LIC. DIANA CRUZ</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="5">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; color: #52d2a9; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #52d2a9; font-size: inherit; line-height: 24px;">Tu Asesor Asignado</span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Puedes contactarme v&iacute;a <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> para resolver cualquier inquietud.</td>
</tr>
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">( <a href="https://cutt.ly/RhMGi5i">Aqu&iacute;</a> como hacer un link <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> )</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --> <!-- start button border -->
<tr>
<td style="padding-bottom: 10px;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="border-radius: 24px; border: 1px solid #ffffff; background-color: #52d2a9;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 25px; padding-right: 5px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><a class="buttonW-a" style="border: 15px; font-family: sans-serif; font-size: 13px; line-height: 1.1; text-align: center; text-decoration: none; display: block; border-radius: 3px; font-weight: bold;" href="https://api.whatsapp.com/send?phone=529981234455&amp;text=Hola%20quiero%20informes"><img style="max-width: 30px; display: block !important;" src="https://lh3.googleusercontent.com/-_-cgF4CCkaE/W6KY-2QgOVI/AAAAAAAAFBY/GTpnpqOyQdwFG13J5DWUFLZZkdEYlOg2ACL0BGAYYCw/h32/2018-09-19.png" alt="set3-icon2_circle-googleplus" width="20" border="0" hspace="0" vspace="0" /></a></td>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 5px; padding-right: 25px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><span style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px;"> <a style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px; text-decoration: none;" href="https://cutt.ly/RhMGi5i"> Quiero contactarte </a> </span></td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end button border --></tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content container--></tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-13 ( 3-COL ICON / TEXT )  --> <!--END LAYOUT-13 ( 3-COL ICON / TEXT ) --></table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-15 ( SOCIAL ICON )  -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --> <!-- start social icon -->
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table style="margin: 0 auto;" border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.facebook.com/unireu.mx/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-T3QL7b0Hk6Q/W194VPNqqhI/AAAAAAAAEoo/ENlWzMRQOpMw5lvRWSMfs-WMYG7OIWTgACK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-facebook" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://twitter.com/uni_reu"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-yLEUWJXI-Fw/W194XFv-OWI/AAAAAAAAEos/SKzdZfaw4VoSxEID0yRL0ema3OUVWPGEQCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-twitter" width="20" border="0" hspace="0" vspace="0" /> </a></td>

<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.instagram.com/unireu/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-ZEkSIzJ0Mcg/W194di0K8kI/AAAAAAAAEo8/Lh2WIHShM9cbX7SoELm2vjerNyCTn-cowCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-instagram" width="20" border="0" hspace="0" vspace="0" /> </a></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end social icon -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!-- end space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end social icon -->
<tr>

</tr>
<!-- start space -->
<tr>
<td valign="top" height="15">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-15 ( SOCIAL ICON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-16 ( UNSUBSCRIBE ) -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-16 ( UNSUBSCRIBE ) --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>

   
      </body>
      </html>';
                            $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
                            $cabeceras .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
                $cabeceras .= 'From: <extension.difusion@reus.edu.mx>' . "\r\n";

                   $envio = mail($correo, $asunto, $mensaje, $cabeceras);
                    if ($respuesta == "success" AND $envio == TRUE) {                
                  echo '<script> window.location="index.php?action=&area1='.$cantidadArea1.'&area2='.$cantidadArea2.'&area3='.$cantidadArea3.'&area4='.$cantidadArea4.'&mayoria2=Area2&mayoria3=Area3&nombre='.$_POST["nombre"].'";</script>';
               }
               else{
                   echo '<script>window.location="errorTest";</script>';         
            }


                     
            }
            elseif ($cantidadArea2 == $cantidadArea4 ) {
               $datostest = array('nombre' => $_POST["nombre"], "correo"=>$_POST["email"], "telefono"=>$_POST["telefono"], "procedencia"=>$_POST["procedencia"], 'cantidadArea1' => $cantidadArea1, 'cantidadArea2' => $cantidadArea2, 'cantidadArea3' => $cantidadArea3, 'cantidadArea4' => $cantidadArea4);

                   $respuesta = Datos::resultadoTest($datostest);
                   $correo = "extension.difusion@reus.edu.mx". ", ";
                   $correo .= $_POST["email"];
                       $asunto = "RESULTADO DE TEST VOCACIONAL";
   // $correo .= $_POST["email"];
    $mensaje= 
    '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
      
      <title>RESULTADO DE TEST VOCACIONAL AL ASPIRANTE '.$_POST["nombre"].'</title>
      <style type="text/css">
      body {
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       margin:0 !important;
       width: 100% !important;
       -webkit-text-size-adjust: 100% !important;
       -ms-text-size-adjust: 100% !important;
       -webkit-font-smoothing: antialiased !important;
     }
     .tableContent img {
       border: 0 !important;
       display: block !important;
       outline: none !important;
     }
     a{
      color:#382F2E;
    }

    p, h1{
      color:#382F2E;
      margin:0;
    }
    p{
      text-align:left;
      color:#999999;
      font-size:14px;
      font-weight:normal;
      line-height:19px;
    }

    a.link1{
      color:#382F2E;
    }
    a.link2{
      font-size:16px;
      text-decoration:none;
      color:#ffffff;
    }

    h2{
      text-align:left;
       color:#222222; 
       font-size:19px;
      font-weight:normal;
    }
    div,p,ul,h1{
      margin:0;
    }

    .bgBody{
      background: #ffffff;
    }
    .bgItem{
      background: #ffffff;
    }
  
@media only screen and (max-width:480px)
    
{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
    td[class="left_pad"] 
  {
      padding-left:15px !important;
      padding-right:15px !important;
  }
     
}
  
@media only screen and (max-width:540px) 

{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
  .font {
    font-size:18px !important;
    line-height:22px !important;
    
    }
    .font1 {
    font-size:18px !important;
    line-height:22px !important;
    
    }
}

    </style>

<script type="colorScheme" class="swatch active">
{
    "name":"Default",
    "bgBody":"ffffff",
    "link":"382F2E",
    "color":"999999",
    "bgItem":"ffffff",
    "title":"222222"
}
</script>

  </head>
  <body paddingwidth="0" paddingheight="0"   style="padding-top: 0; padding-bottom: 0; padding-top: 0; padding-bottom: 0; background-repeat: repeat; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased;" offset="0" toppadding="0" leftpadding="0">

<p>&nbsp;</p>
<p>&nbsp;</p>
<!-- [if mso]>
<style type="text/css">
td,span,a{font-family: Arial, sans-serif !important;}
</style>
<![endif]--><!-- [if gte mso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
<table id="mainStructure" style="background-color: #ffffff;" border="0" width="100%" cellspacing="0" cellpadding="0">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-1 (LOGO AND MENU) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content container-->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="middle"><a style="font-size: inherit; text-decoration: none;" ><img style="max-width: 240px; display: block; margin-left: auto; margin-right: auto;" src="https://reus.edu.mx/View/images/logo02.png" alt="logo" width="100" border="0" hspace="0" vspace="0" /></a><!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="height: 1px; border-spacing: 0px; width: 20px;" border="0" width="20" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td class="h-20" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]--></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content container--> <!-- start space -->
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-1 (LOGO AND MENU) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-2 (LOGO/CONTENT AND BUTTON) --> <!--START LAYOUT-8 (CONTENT / BIG IMAGE) -->
<tbody>
<tr>
<td class="container" style="background-color: #022036; background-size: cover !important; background-position: 50% 0% !important; background-repeat: no-repeat !important;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- start big image -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td class="image-full-width" style="width: 560px;" align="center" valign="top" width="560"><a style="font-size: inherit; text-decoration: none;" ><H1 style="color: #FFFF; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;"> TEST VOCACIONAL REU</H1></a></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-8 (CONTENT / BIG IMAGE) --> <!--END LAYOUT-2 (LOGO/CONTENT AND BUTTON) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-3 (HEADING/CONTENT) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="40">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" >Hola!! <strong>'.$_POST["nombre"].'</strong></a></span></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Email:</span> '.$_POST["email"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Teléfono:</span> '.$_POST["telefono"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Bachillerato:</span> '.$_POST["procedencia"].'</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 17px; line-height: 24px; color: #888888; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Estamos felices de darte el resultado de tu test vocacional. <strong>Siempre estaremos a un mensaje de distancia para ayudarte.</strong></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H6>SEGÚN LAS RESPUESTA PERTENECES AL ÁREAS VOCACIONAL 2 Y 4, INTEGRAN LAS LICENCIATURAS EN:</H6></a></span></td>
</tr>

<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H4>DERECHO, PEDAGOGÍA, PSICOLOGÍA, CRIMININOLOGÍA Y CRIMINALÍSICA, CULTURA FÍSICA Y DEPORTES, SEGURIDAD PÚBLICA, ARQUITECTURA, INFORMÁTICA E ING. SISTEMAS COMPUTACIONALES.</H4></a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content --> <!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-3 (HEADING/CONTENT) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-5 ( 2-COL FEATURE 2 )-->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--END LAYOUT-11 (2-COL IMAGE-LEFT / TEXT-RIGHT / BUTTON ) --></table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center"><!-- start content container-->
<tbody>
<tr>
<td valign="top">
<table class="auto-center-all" dir="rtl" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="50">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table dir="rtl" border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table class="full-width" dir="ltr" style="width: 230px;" border="0" width="230" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td style="width: 210px;" align="center" valign="top" width="210"><a style="font-size: inherit; text-decoration: none;" href="https://www.salesup.com/plantillas-correo.shtml"> <img style="max-width: 210px; display: block !important;" src="https://reus.edu.mx/View/images/karen.png" alt="images/set3-image11" width="210" /> </a></td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="min-width: 30px; height: 1px; border-spacing: 0px; width: 30px;" border="0" width="30" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td class="h-30" style="display: block; font-size: 0px; line-height: 0; border-collapse: collapse; width: 30px;" width="30" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table dir="ltr" style="width: 300px;" border="0" width="300" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="padding-left: 10px; padding-right: 10px;" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="font-size: 26px; line-height: 30px; color: #333333; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #333333; font-weight: bold; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-weight: normal; font-size: inherit; line-height: 26px; text-decoration: none;" href="https://cutt.ly/RhMGi5i">LIC. DIANA CRUZ</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="5">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; color: #52d2a9; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #52d2a9; font-size: inherit; line-height: 24px;">Tu Asesor Asignado</span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Puedes contactarme v&iacute;a <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> para resolver cualquier inquietud.</td>
</tr>
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">( <a href="https://cutt.ly/RhMGi5i">Aqu&iacute;</a> como hacer un link <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> )</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --> <!-- start button border -->
<tr>
<td style="padding-bottom: 10px;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="border-radius: 24px; border: 1px solid #ffffff; background-color: #52d2a9;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 25px; padding-right: 5px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><a class="buttonW-a" style="border: 15px; font-family: sans-serif; font-size: 13px; line-height: 1.1; text-align: center; text-decoration: none; display: block; border-radius: 3px; font-weight: bold;" href="https://api.whatsapp.com/send?phone=529981234455&amp;text=Hola%20quiero%20informes"><img style="max-width: 30px; display: block !important;" src="https://lh3.googleusercontent.com/-_-cgF4CCkaE/W6KY-2QgOVI/AAAAAAAAFBY/GTpnpqOyQdwFG13J5DWUFLZZkdEYlOg2ACL0BGAYYCw/h32/2018-09-19.png" alt="set3-icon2_circle-googleplus" width="20" border="0" hspace="0" vspace="0" /></a></td>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 5px; padding-right: 25px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><span style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px;"> <a style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px; text-decoration: none;" href="https://cutt.ly/RhMGi5i"> Quiero contactarte </a> </span></td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end button border --></tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content container--></tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-13 ( 3-COL ICON / TEXT )  --> <!--END LAYOUT-13 ( 3-COL ICON / TEXT ) --></table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-15 ( SOCIAL ICON )  -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --> <!-- start social icon -->
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table style="margin: 0 auto;" border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.facebook.com/unireu.mx/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-T3QL7b0Hk6Q/W194VPNqqhI/AAAAAAAAEoo/ENlWzMRQOpMw5lvRWSMfs-WMYG7OIWTgACK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-facebook" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://twitter.com/uni_reu"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-yLEUWJXI-Fw/W194XFv-OWI/AAAAAAAAEos/SKzdZfaw4VoSxEID0yRL0ema3OUVWPGEQCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-twitter" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.instagram.com/unireu/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-ZEkSIzJ0Mcg/W194di0K8kI/AAAAAAAAEo8/Lh2WIHShM9cbX7SoELm2vjerNyCTn-cowCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-instagram" width="20" border="0" hspace="0" vspace="0" /> </a></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end social icon -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!-- end space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end social icon -->
<tr>

</tr>
<!-- start space -->
<tr>
<td valign="top" height="15">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-15 ( SOCIAL ICON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-16 ( UNSUBSCRIBE ) -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-16 ( UNSUBSCRIBE ) --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>

   
      </body>
      </html>';
                            $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
                            $cabeceras .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
            $cabeceras .= 'From: <extension.difusion@reus.edu.mx>' . "\r\n";

                   $envio = mail($correo, $asunto, $mensaje, $cabeceras);
                    if ($respuesta == "success" AND $envio == TRUE) {                
                  echo '<script> window.location="index.php?action=&area1='.$cantidadArea1.'&area2='.$cantidadArea2.'&area3='.$cantidadArea3.'&area4='.$cantidadArea4.'&mayoria2=Area2&mayoria4=Area4&nombre='.$_POST["nombre"].'";</script>';
               }
               else{
                   echo '<script>window.location="errorTest";</script>';         
            }




                     
            }


           
            elseif ($cantidadArea3 == $cantidadArea4 ) {
              $datostest = array('nombre' => $_POST["nombre"], "correo"=>$_POST["email"], "telefono"=>$_POST["telefono"], "procedencia"=>$_POST["procedencia"], 'cantidadArea1' => $cantidadArea1, 'cantidadArea2' => $cantidadArea2, 'cantidadArea3' => $cantidadArea3, 'cantidadArea4' => $cantidadArea4);

                   $respuesta = Datos::resultadoTest($datostest);
                     $correo = "extension.difusion@reus.edu.mx". ", ";
                   $correo .= $_POST["email"];
                       $asunto = "RESULTADO DE TEST VOCACIONAL";
   // $correo .= $_POST["email"];
    $mensaje= 
    '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
      
      <title>RESULTADO DE TEST VOCACIONAL AL ASPIRANTE '.$_POST["nombre"].'</title>
      <style type="text/css">
      body {
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       padding-top: 0 !important;
       padding-bottom: 0 !important;
       margin:0 !important;
       width: 100% !important;
       -webkit-text-size-adjust: 100% !important;
       -ms-text-size-adjust: 100% !important;
       -webkit-font-smoothing: antialiased !important;
     }
     .tableContent img {
       border: 0 !important;
       display: block !important;
       outline: none !important;
     }
     a{
      color:#382F2E;
    }

    p, h1{
      color:#382F2E;
      margin:0;
    }
    p{
      text-align:left;
      color:#999999;
      font-size:14px;
      font-weight:normal;
      line-height:19px;
    }

    a.link1{
      color:#382F2E;
    }
    a.link2{
      font-size:16px;
      text-decoration:none;
      color:#ffffff;
    }

    h2{
      text-align:left;
       color:#222222; 
       font-size:19px;
      font-weight:normal;
    }
    div,p,ul,h1{
      margin:0;
    }

    .bgBody{
      background: #ffffff;
    }
    .bgItem{
      background: #ffffff;
    }
  
@media only screen and (max-width:480px)
    
{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
    td[class="left_pad"] 
  {
      padding-left:15px !important;
      padding-right:15px !important;
  }
     
}
  
@media only screen and (max-width:540px) 

{
    
table[class="MainContainer"], td[class="cell"] 
  {
    width: 100% !important;
    height:auto !important; 
  }
td[class="specbundle"] 
  {
    width:100% !important;
    float:left !important;
    font-size:13px !important;
    line-height:17px !important;
    display:block !important;
    padding-bottom:15px !important;
  }
    
td[class="spechide"] 
  {
    display:none !important;
  }
      img[class="banner"] 
  {
            width: 100% !important;
            height: auto !important;
  }
  .font {
    font-size:18px !important;
    line-height:22px !important;
    
    }
    .font1 {
    font-size:18px !important;
    line-height:22px !important;
    
    }
}

    </style>

<script type="colorScheme" class="swatch active">
{
    "name":"Default",
    "bgBody":"ffffff",
    "link":"382F2E",
    "color":"999999",
    "bgItem":"ffffff",
    "title":"222222"
}
</script>

  </head>
  <body paddingwidth="0" paddingheight="0"   style="padding-top: 0; padding-bottom: 0; padding-top: 0; padding-bottom: 0; background-repeat: repeat; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased;" offset="0" toppadding="0" leftpadding="0">

<p>&nbsp;</p>
<p>&nbsp;</p>
<!-- [if mso]>
<style type="text/css">
td,span,a{font-family: Arial, sans-serif !important;}
</style>
<![endif]--><!-- [if gte mso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
<table id="mainStructure" style="background-color: #ffffff;" border="0" width="100%" cellspacing="0" cellpadding="0">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-1 (LOGO AND MENU) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content container-->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="middle"><a style="font-size: inherit; text-decoration: none;" ><img style="max-width: 240px; display: block; margin-left: auto; margin-right: auto;" src="https://reus.edu.mx/View/images/logo02.png" alt="logo" width="100" border="0" hspace="0" vspace="0" /></a><!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="height: 1px; border-spacing: 0px; width: 20px;" border="0" width="20" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td class="h-20" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]--></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content container--> <!-- start space -->
<tr>
<td valign="top" height="25">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-1 (LOGO AND MENU) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-2 (LOGO/CONTENT AND BUTTON) --> <!--START LAYOUT-8 (CONTENT / BIG IMAGE) -->
<tbody>
<tr>
<td class="container" style="background-color: #022036; background-size: cover !important; background-position: 50% 0% !important; background-repeat: no-repeat !important;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- start big image -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td class="image-full-width" style="width: 560px;" align="center" valign="top" width="560"><a style="font-size: inherit; text-decoration: none;" ><H1 style="color: #FFFF; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;"> TEST VOCACIONAL REU</H1></a></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="0">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-8 (CONTENT / BIG IMAGE) --> <!--END LAYOUT-2 (LOGO/CONTENT AND BUTTON) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-3 (HEADING/CONTENT) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="40">&nbsp;</td>
</tr>
<!-- end space --> <!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" >Hola!! <strong>'.$_POST["nombre"].'</strong></a></span></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Email:</span> '.$_POST["email"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Teléfono:</span> '.$_POST["telefono"].'</a></span></td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><span style="font-size:  18px;">Bachillerato:</span> '.$_POST["procedencia"].'</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- start content -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 17px; line-height: 24px; color: #888888; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Estamos felices de darte el resultado de tu test vocacional. <strong>Siempre estaremos a un mensaje de distancia para ayudarte.</strong></td>
</tr>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H6>SEGÚN LAS RESPUESTA PERTENECES AL ÁREAS VOCACIONAL 3 Y 4, INTEGRAN LAS LICENCIATURAS EN:</H6></a></span></td>
</tr>

<tr>
<td style="font-size: 26px; color: #333333; font-weight: normal; text-align: center; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="text-decoration: none; color: #333333; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-size: inherit; line-height: 26px; text-decoration: none;" ><H4>DISEÑÓ GRÁFICO, COMUNICACIÓN, CIENCIAS DE LA COMUNICACIÓN, ADMINISTRACIÓN, CONTADURÍA Y GASTONOMÍA.</H4></a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end content --> <!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-3 (HEADING/CONTENT) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-5 ( 2-COL FEATURE 2 )-->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">

</td>
</tr>
<tr>
<td valign="top">&nbsp;</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--END LAYOUT-11 (2-COL IMAGE-LEFT / TEXT-RIGHT / BUTTON ) --></table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) -->
<tbody>
<tr>
<td class="container" style="background-color: #ffffff;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; margin: 0px auto; width: 600px; background-color: #ffffff;" border="0" width="600" cellspacing="0" cellpadding="0" align="center"><!-- start content container-->
<tbody>
<tr>
<td valign="top">
<table class="auto-center-all" dir="rtl" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="50">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table dir="rtl" border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table class="full-width" dir="ltr" style="width: 230px;" border="0" width="230" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td style="width: 210px;" align="center" valign="top" width="210"><a style="font-size: inherit; text-decoration: none;" href="https://www.salesup.com/plantillas-correo.shtml"> <img style="max-width: 210px; display: block !important;" src="https://reus.edu.mx/View/images/karen.png" alt="images/set3-image11" width="210" /> </a></td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table class="full-width" dir="ltr" style="min-width: 30px; height: 1px; border-spacing: 0px; width: 30px;" border="0" width="30" cellspacing="0" cellpadding="0" align="right">
<tbody>
<tr>
<td class="h-30" style="display: block; font-size: 0px; line-height: 0; border-collapse: collapse; width: 30px;" width="30" height="1">&nbsp;</td>
</tr>
</tbody>
</table>
<!-- [if (gte mso 9)|(IE)]></td><td valign="top"><![endif]-->
<table dir="ltr" style="width: 300px;" border="0" width="300" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="padding-left: 10px; padding-right: 10px;" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="font-size: 26px; line-height: 30px; color: #333333; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #333333; font-weight: bold; font-size: inherit; line-height: 26px;"><a style="color: #333333; font-weight: normal; font-size: inherit; line-height: 26px; text-decoration: none;" href="https://cutt.ly/RhMGi5i">LIC. DIANA CRUZ</a></span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="5">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; color: #52d2a9; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center"><span style="color: #52d2a9; font-size: inherit; line-height: 24px;">Tu Asesor Asignado</span></td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">Puedes contactarme v&iacute;a <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> para resolver cualquier inquietud.</td>
</tr>
<tr>
<td style="font-size: 14px; line-height: 24px; color: #888888; font-weight: normal; text-align: left; font-family: Roboto, Arial, Helvetica, sans-serif; word-break: break-word;" align="center">( <a href="https://cutt.ly/RhMGi5i">Aqu&iacute;</a> como hacer un link <span style="color: #52d2a9; font-size: inherit; line-height: 24px;">WhatsApp</span> )</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --> <!-- start button border -->
<tr>
<td style="padding-bottom: 10px;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="left">
<tbody>
<tr>
<td style="border-radius: 24px; border: 1px solid #ffffff; background-color: #52d2a9;" valign="top">
<table border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 25px; padding-right: 5px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><a class="buttonW-a" style="border: 15px; font-family: sans-serif; font-size: 13px; line-height: 1.1; text-align: center; text-decoration: none; display: block; border-radius: 3px; font-weight: bold;" href="https://api.whatsapp.com/send?phone=529981234455&amp;text=Hola%20quiero%20informes"><img style="max-width: 30px; display: block !important;" src="https://lh3.googleusercontent.com/-_-cgF4CCkaE/W6KY-2QgOVI/AAAAAAAAFBY/GTpnpqOyQdwFG13J5DWUFLZZkdEYlOg2ACL0BGAYYCw/h32/2018-09-19.png" alt="set3-icon2_circle-googleplus" width="20" border="0" hspace="0" vspace="0" /></a></td>
<td style="font-size: 14px; font-family: Roboto, Arial, Helvetica, sans-serif; text-align: center; color: #ffffff; font-weight: normal; padding-left: 5px; padding-right: 25px; word-break: break-word; background-clip: padding-box;" align="center" valign="middle" width="auto" height="60"><span style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px;"> <a style="color: #ffffff; font-weight: normal; font-size: inherit; line-height: 24px; text-decoration: none;" href="https://cutt.ly/RhMGi5i"> Quiero contactarte </a> </span></td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- end button border --></tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end content container--></tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-12 (2-COL IMAGE-RIGHT / TEXT-LEFT / BUTTON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-13 ( 3-COL ICON / TEXT )  --> <!--END LAYOUT-13 ( 3-COL ICON / TEXT ) --></table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="30">&nbsp;</td>
</tr>
<!-- end space -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-15 ( SOCIAL ICON )  -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --> <!-- start social icon -->
<tr>
<td align="center" valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td align="center" valign="top">
<table style="margin: 0 auto;" border="0" width="auto" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.facebook.com/unireu.mx/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-T3QL7b0Hk6Q/W194VPNqqhI/AAAAAAAAEoo/ENlWzMRQOpMw5lvRWSMfs-WMYG7OIWTgACK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-facebook" width="20" border="0" hspace="0" vspace="0" /> </a></td>
<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://twitter.com/uni_reu"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-yLEUWJXI-Fw/W194XFv-OWI/AAAAAAAAEos/SKzdZfaw4VoSxEID0yRL0ema3OUVWPGEQCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-twitter" width="20" border="0" hspace="0" vspace="0" /> </a></td>



<td style="padding-left: 3px; padding-right: 12px; width: 20px;" align="center" valign="middle" width="20"><a style="font-size: inherit; text-decoration: none;" href="https://www.instagram.com/unireu/"> <img style="max-width: 20px; display: block !important;" src="https://lh3.googleusercontent.com/-ZEkSIzJ0Mcg/W194di0K8kI/AAAAAAAAEo8/Lh2WIHShM9cbX7SoELm2vjerNyCTn-cowCK8BGAs/s20/2018-07-30.png" alt="set3-icon2_circle-instagram" width="20" border="0" hspace="0" vspace="0" /> </a></td>
</tr>
</tbody>
</table>
</td>
</tr>
<!-- start space -->
<tr>
<td valign="top" height="10">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
<!-- end social icon -->
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!-- end space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end social icon -->
<tr>

</tr>
<!-- start space -->
<tr>
<td valign="top" height="15">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-15 ( SOCIAL ICON ) --></tbody>
</table>
</td>
</tr>
<tr>
<td valign="top">
<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center"><!--START LAYOUT-16 ( UNSUBSCRIBE ) -->
<tbody>
<tr>
<td class="container" style="background-color: #e2e2e2;" align="center" valign="top"><!-- start container -->
<table class="container" style="min-width: 600px; padding-left: 20px; padding-right: 20px; width: 600px; background-color: #e2e2e2;" border="0" width="600" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td valign="top">
<table class="full-width" style="margin: 0px auto; width: 560px;" border="0" width="560" cellspacing="0" cellpadding="0" align="center"><!-- start space -->
<tbody>
<tr>
<td valign="top" height="20">&nbsp;</td>
</tr>
<!-- end space --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
<!-- end container --></td>
</tr>
<!--END LAYOUT-16 ( UNSUBSCRIBE ) --></tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>

   
      </body>
      </html>';
                            $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
                            $cabeceras .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
                             $cabeceras .= 'From: <extension.difusion@reus.edu.mx>' . "\r\n";

                             $envio = mail($correo, $asunto, $mensaje, $cabeceras);
                              if ($respuesta == "success" AND $envio == TRUE) {                
                            echo '<script> window.location="index.php?action=&area1='.$cantidadArea1.'&area2='.$cantidadArea2.'&area3='.$cantidadArea3.'&area4='.$cantidadArea4.'&mayoria3=Area3&mayoria4=Area4&nombre='.$_POST["nombre"].'";</script>';
                         }
                         else{
                             echo '<script>window.location="errorTest";</script>';         
                      }


                               
                      }           

            


                   }                  
                }
                else{
                     echo '<script>window.location="ErrorTelefono";</script>';
                }
            }    
            else{
              echo '<script>window.location="ErrorNombreEscuela";</script>';
            } 
          }
          else{
              echo '<script>window.location="ErrorNombre";</script>';
          }
        }
        else{
            echo '<script>window.location="ErrorEmail";</script>';
        } 
      }
    }


  public function registroVacantes(){
    
         if(isset($_POST["guardarVacantes"])){

                  if(preg_match('/^[a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["nombre"])){
              
              $id=rand(100,999999);
              $nombre =  $_POST["nombre"];
              $email =  $_POST["email"];
              $telefono = $_POST["telefono"];
              $residencia = $_POST["residencia"];
              $nombre_archivo = $id.".pdf";
              $typo_archivo = $_FILES['vacante']['type'];
              $ruta = $_FILES['vacante']['tmp_name'];
              $destino = "Controller/vacantes/".$nombre_archivo;
           //   echo $destino;
                if(copy($ruta, $destino)){
                    $datos=array("id"=>$id,
                           "nombre"=>$nombre,
                           "email"=>$email,
                           "telefono"=>$telefono,
                           "residencia"=>$residencia,
                           "nombre_archivo"=>$nombre_archivo);
                  $respuesta=Datos::registroVacantesModel($datos);
                  $uno="https://reus.edu.mx/Controller/vacantes/";
                  $link=$uno.$nombre_archivo;


  $mail = new PHPMailer(true);
  $mail->CharSet = 'UTF-8';
  $mail->SMTPDebug = 0;
  $mail ->isSMTP();
  $mail ->Host='mail.reus.edu.mx';
  $mail ->Port=465;
  $mail ->SMTPAuth=true;
  $mail ->SMTPSecure='ssl';
  $mail ->Username='sistemas.unireu@reus.edu.mx';
  $mail ->Password='xi@,6}%u=Idg';

  $mail ->setFrom('sistemas.unireu@reus.edu.mx','UNIVERSIDAD UNIREU');
    $mail ->addAddress('bolsa.de.trabajo@reus.edu.mx');
    $mail ->addReplyTo('isait.matus@gmail.com');
    $mail->addCC('bolsa.de.trabajo@reus.edu.mx');
    $mail->addBCC('sistemas.unireu@reus.edu.mx');
    //$mail->addDCC('sistemas.unireu@reus.edu.mx');
    
    $mail ->isHTML(true);
    $mail ->Subject='UNIREU | REGISTRO DE NUEVO CANDIDATO';
    $mail ->Body='<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
<!--[if gte mso 9]>
<xml>
  <o:OfficeDocumentSettings>
    <o:AllowPNG/>
    <o:PixelsPerInch>96</o:PixelsPerInch>
  </o:OfficeDocumentSettings>
</xml>
<![endif]-->
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="x-apple-disable-message-reformatting">
  <!--[if !mso]><!--><meta http-equiv="X-UA-Compatible" content="IE=edge"><!--<![endif]-->
  <title></title>
  
    <style type="text/css">
      @media only screen and (min-width: 620px) {
  .u-row {
    width: 600px !important;
  }
  .u-row .u-col {
    vertical-align: top;
  }

  .u-row .u-col-100 {
    width: 600px !important;
  }

}

@media (max-width: 620px) {
  .u-row-container {
    max-width: 100% !important;
    padding-left: 0px !important;
    padding-right: 0px !important;
  }
  .u-row .u-col {
    min-width: 320px !important;
    max-width: 100% !important;
    display: block !important;
  }
  .u-row {
    width: 100% !important;
  }
  .u-col {
    width: 100% !important;
  }
  .u-col > div {
    margin: 0 auto;
  }
}
body {
  margin: 0;
  padding: 0;
}

table,
tr,
td {
  vertical-align: top;
  border-collapse: collapse;
}

p {
  margin: 0;
}

.ie-container table,
.mso-container table {
  table-layout: fixed;
}

* {
  line-height: inherit;
}

a[x-apple-data-detectors=true] {
  color: inherit !important;
  text-decoration: none !important;
}

table, td { color: #000000; } @media (max-width: 480px) { #u_content_image_3 .v-container-padding-padding { padding: 40px 0px 0px !important; } #u_content_image_3 .v-src-width { width: auto !important; } #u_content_image_3 .v-src-max-width { max-width: 100% !important; } #u_content_heading_6 .v-container-padding-padding { padding: 20px 10px 40px !important; } #u_content_heading_6 .v-font-size { font-size: 20px !important; } #u_content_text_deprecated_7 .v-container-padding-padding { padding: 30px 10px 10px !important; } #u_content_text_deprecated_8 .v-container-padding-padding { padding: 10px 10px 30px !important; } }
    </style>
  
  

<!--[if !mso]><!--><link href="https://fonts.googleapis.com/css2?family=Epilogue:wght@500&display=swap" rel="stylesheet" type="text/css"><link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700&display=swap" rel="stylesheet" type="text/css"><link href="https://fonts.googleapis.com/css?family=Lato:400,700&display=swap" rel="stylesheet" type="text/css"><link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet" type="text/css"><!--<![endif]-->

</head>

<body class="clean-body u_body" style="margin: 0;padding: 0;-webkit-text-size-adjust: 100%;background-color: #f8f8fc;color: #000000">
  <!--[if IE]><div class="ie-container"><![endif]-->
  <!--[if mso]><div class="mso-container"><![endif]-->
  <table style="border-collapse: collapse;table-layout: fixed;border-spacing: 0;mso-table-lspace: 0pt;mso-table-rspace: 0pt;vertical-align: top;min-width: 320px;Margin: 0 auto;background-color: #f8f8fc;width:100%" cellpadding="0" cellspacing="0">
  <tbody>
  <tr style="vertical-align: top">
    <td style="word-break: break-word;border-collapse: collapse !important;vertical-align: top">
    <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td align="center" style="background-color: #f8f8fc;"><![endif]-->
    

<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: transparent;">
    <div style="border-collapse: collapse;display: table;width: 100%;height: 100%;background-color: transparent;">
      <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: transparent;"><![endif]-->
      
<!--[if (mso)|(IE)]><td align="center" width="600" style="background-color: #dde7fe;width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;" valign="top"><![endif]-->
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="background-color: #dde7fe;height: 100%;width: 100% !important;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;">
  <!--[if (!mso)&(!IE)]><!--><div style="box-sizing: border-box; height: 100%; padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;"><!--<![endif]-->
  
<table id="u_content_image_3" style="font-family:Open Sans,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:25px 0px 0px;font-family:Open Sans,sans-serif;" align="left">
        
<table width="100%" cellpadding="0" cellspacing="0" border="0">
  <tr>
    <td style="padding-right: 0px;padding-left: 0px;" align="center">
      
      <img align="center" border="0" src="https://reus.edu.mx//View/images/image-1.png" alt="Hero Image" title="Hero Image" style="outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;clear: both;display: inline-block !important;border: none;height: auto;float: none;width: 100%;max-width: 600px;" width="600" class="v-src-width v-src-max-width"/>
      
    </td>
  </tr>
</table>

      </td>
    </tr>
  </tbody>
</table>

  <!--[if (!mso)&(!IE)]><!--></div><!--<![endif]-->
  </div>
</div>
<!--[if (mso)|(IE)]></td><![endif]-->
      <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->
    </div>
  </div>
</div>



<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: transparent;">
    <div style="border-collapse: collapse;display: table;width: 100%;height: 100%;background-color: transparent;">
      <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: transparent;"><![endif]-->
      
<!--[if (mso)|(IE)]><td align="center" width="600" style="background-color: #bdd1f9;width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;" valign="top"><![endif]-->
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="background-color: #bdd1f9;height: 100%;width: 100% !important;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;">
  <!--[if (!mso)&(!IE)]><!--><div style="box-sizing: border-box; height: 100%; padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;"><!--<![endif]-->
  
<table id="u_content_heading_6" style="font-family:Open Sans,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:25px 10px 50px;font-family:Open Sans,sans-serif;" align="left">
        
  <h1 class="v-font-size" style="margin: 0px; line-height: 140%; text-align: center; word-wrap: break-word; font-family: Lato,sans-serif; font-size: 22px; "><strong>Se registro un nuevo candidato<br />desde la página de la universidad.</strong></h1>

      </td>
    </tr>
  </tbody>
</table>

  <!--[if (!mso)&(!IE)]><!--></div><!--<![endif]-->
  </div>
</div>
<!--[if (mso)|(IE)]></td><![endif]-->
      <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->
    </div>
  </div>
</div>



<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: transparent;">
    <div style="border-collapse: collapse;display: table;width: 100%;height: 100%;background-color: transparent;">
      <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: transparent;"><![endif]-->
      
<!--[if (mso)|(IE)]><td align="center" width="600" style="background-color: #ffffff;width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;" valign="top"><![endif]-->
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="background-color: #ffffff;height: 100%;width: 100% !important;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;">
  <!--[if (!mso)&(!IE)]><!--><div style="box-sizing: border-box; height: 100%; padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;"><!--<![endif]-->
  
<table id="u_content_text_deprecated_7" style="font-family:Open Sans,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:50px 50px 0px;font-family:Open Sans,sans-serif;" align="left">
        
  <div class="v-font-size" style="font-family: Fredoka One; font-size: 23px; font-weight: 700; line-height: 140%; text-align: justify; word-wrap: break-word;">
    <p style="line-height: 140%; font-size: 14px;"><span style="font-family: Epilogue; line-height: 32.2px;"><span style="line-height: 32.2px;"><strong>Nombre</strong></span>:</span></p>
<p style="line-height: 140%; font-size: 14px;"><span style="font-size: 20px; line-height: 32.2px; font-family: Epilogue;">'.$nombre.'</span></p>
<p style="line-height: 140%; font-size: 14px;"> </p>
<p style="line-height: 140%; font-size: 14px;"><span style="font-size: 14px; line-height: 32.2px; font-family: Epilogue;">Teléfono:</span></p>
<p style="line-height: 140%; font-size: 14px;"><span style="font-size: 20px; line-height: 32.2px; font-family: Epilogue;">'.$telefono.'</span></p>
<p style="line-height: 140%; font-size: 14px;"> </p>
<p style="line-height: 140%; font-size: 14px;"><span style="font-size: 14px; line-height: 32.2px; font-family: Epilogue;">Lugar de residencia:</span></p>
<p style="line-height: 140%; font-size: 14px;"><span style="font-size: 20px; line-height: 32.2px; font-family: Epilogue;">'.$residencia.'</span></p>
<p style="line-height: 140%; font-size: 14px;"> </p>
<p style="line-height: 140%; font-size: 14px;"> </p>
  </div>

      </td>
    </tr>
  </tbody>
</table>

<table id="u_content_text_deprecated_8" style="font-family:Open Sans,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:25px 10px 50px 50px;font-family:Open Sans,sans-serif;" align="left">
        
  <div class="v-font-size" style="line-height: 160%; text-align: left; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 160%;"> </p>
<p style="font-size: 14px; line-height: 160%;"><strong> <a href="'.$link.'" target="_blank" >Aquí</a> puedes descargar su curriculum.</strong></p>
<p style="font-size: 14px; line-height: 160%;"> </p>
  </div>

      </td>
    </tr>
  </tbody>
</table>

  <!--[if (!mso)&(!IE)]><!--></div><!--<![endif]-->
  </div>
</div>
<!--[if (mso)|(IE)]></td><![endif]-->
      <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->
    </div>
  </div>
</div>



<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: transparent;">
    <div style="border-collapse: collapse;display: table;width: 100%;height: 100%;background-color: transparent;">
      <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: transparent;"><![endif]-->
      
<!--[if (mso)|(IE)]><td align="center" width="600" style="width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;" valign="top"><![endif]-->
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="height: 100%;width: 100% !important;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;">
  <!--[if (!mso)&(!IE)]><!--><div style="box-sizing: border-box; height: 100%; padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;"><!--<![endif]-->
  
<table style="font-family:Open Sans,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:0px;font-family:Open Sans,sans-serif;" align="left">
        
  <table height="0px" align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse;table-layout: fixed;border-spacing: 0;mso-table-lspace: 0pt;mso-table-rspace: 0pt;vertical-align: top;border-top: 1px solid #BBBBBB;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%">
    <tbody>
      <tr style="vertical-align: top">
        <td style="word-break: break-word;border-collapse: collapse !important;vertical-align: top;font-size: 0px;line-height: 0px;mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%">
          <span>&#160;</span>
        </td>
      </tr>
    </tbody>
  </table>

      </td>
    </tr>
  </tbody>
</table>

  <!--[if (!mso)&(!IE)]><!--></div><!--<![endif]-->
  </div>
</div>
<!--[if (mso)|(IE)]></td><![endif]-->
      <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->
    </div>
  </div>
</div>


    <!--[if (mso)|(IE)]></td></tr></table><![endif]-->
    </td>
  </tr>
  </tbody>
  </table>
  <!--[if mso]></div><![endif]-->
  <!--[if IE]></div><![endif]-->
</body>

</html>
';
                    
                     if($mail->send()) {                
                      echo '<script>window.location="OkVacante";</script>';
                     }
                     else{
                       echo '<script>window.location="ErrorVacante";</script>';
                    } 


                    /* if ($respuesta == "success") {                
                         echo '<script>window.location="OkVacante";</script>';
                     }
                     else{
                         echo '<script>window.location="ErrorVacante";</script>';
                     } */
                }
      
               
           }
          }
          else{

            $ERROR="--------------------------------------------------------------NO PUEDE AGREGAR CARACTERES ESPECIALES";
            return $ERROR;
          }
          
   }

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


private function configurarPHPMailer(){

    try {

        $mail = new PHPMailer(true);
        // --- AQUÍ VA EL DEBUG ---
       // $mail->SMTPDebug = 3;

        $mail->CharSet = 'UTF-8';

        $mail->isSMTP();
        $mail->Host = 'mail.reus.edu.mx';

        $mail->SMTPAuth = true;

        $mail->Username = 'sistemasrectoria@reus.edu.mx';
        $mail->Password = 'S1st3mas_26_';

        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom(
            'sistemasrectoria@reus.edu.mx',
            'UNIVERSIDAD UNIREU'
        );

        return $mail;

    } catch (Exception $e) {

        return null;

    }
}
public function generarCuerpoCorreo($titulo, $nombre, $mensajePersonalizado) {
    $mensaje = "<html><body style='font-family: sans-serif; border: 1px solid #eee; padding: 20px;'>";
    $mensaje .= "<h2 style='color: #001B3D;'>" . $titulo . "</h2>";
    $mensaje .= "<h3>¡Hola, " . $nombre . "!</h3>";
    $mensaje .= "<p>" . $mensajePersonalizado . "</p>";
    $mensaje .= "<p>Atentamente,<br><strong>Equipo UNIREU</strong></p>";
    $mensaje .= "</body></html>";
    
    return $mensaje;
}

   public function registroVacante(){
    if(isset($_POST["guardarVacante"])){
        // 1. Recolectar datos
        $datos = array(
            "puesto" => $_POST["puesto"],
            "descripcion" => $_POST["descripcion"],
            "ubicacion" => $_POST["ubicacion"],
            "tipo_empleo" => $_POST["tipo_empleo"],
            "telefono" => $_POST["telefono"],
            "nombre_empresa" => $_POST["nombre_empresa"],
            "acerca_empresa" => $_POST["acerca_empresa"]
            
        );

        // 2. Llamar al modelo (Asegúrate de que la clase Datos tenga este método)
        $respuesta = Datos::registroNuevaVacanteModel($datos);

        if($respuesta == "success"){
            echo "Guardado con éxito";
        } else {
            echo "Error al guardar";
        }
    }
}

/*=============================================
REGISTRO DE NUEVA VACANTE
=============================================*/
public function ctrRegistroNuevaVacante() {

    if (isset($_POST["nombre_empresa"])) { 
        
        $rutaFinal = null;
        /*=============================================
        SUBIR RFC
        =============================================*/
      
        if (isset($_FILES["rfc"]["name"]) && $_FILES["rfc"]["name"] != "") {

              /* VALIDAR EXTENSION PDF */
              $extension = pathinfo($_FILES["rfc"]["name"], PATHINFO_EXTENSION);

              if(strtolower($extension) != "pdf"){

                  echo '<script>
                      alert("Solo se permiten archivos PDF");
                      window.history.back();
                  </script>';

                  return;
              }

              /* VALIDAR TAMAÑO MAXIMO 2MB */
              if($_FILES["rfc"]["size"] > 2097152){

                  echo '<script>
                      alert("El RFC no debe superar los 2MB");
                      window.history.back();
                  </script>';

                  return;
              }

              $directorio = "vistas/rfc/";

              if (!file_exists($directorio)) {
                  mkdir($directorio, 0777, true);
              }

              $nombreLimpio = preg_replace("/[^a-zA-Z0-9]/", "", $_POST["nombre_empresa"]);

              $nombreCorto = substr($nombreLimpio, 0, 15);

              $nombreArchivo = "RFC_" . $nombreCorto . "_" . time() . ".pdf";

              $rutaFinal = $directorio . $nombreArchivo;

              if (!move_uploaded_file($_FILES["rfc"]["tmp_name"], $rutaFinal)) {
                  $rutaFinal = null;
              }
          }
        
        /*=============================================
        PREPARACIÓN DE DATOS
        =============================================*/
        $datos = array(

            "id_empresa"     => $_SESSION["id"],
            "nombre_empresa" => $_POST["nombre_empresa"],
            "correo_empresa" => $_POST["correo_empresa"],
            "rfc"            => $rutaFinal,
            "telefono"       => $_POST["telefono"],
            "acerca_empresa" => $_POST["acerca_empresa"],
            "puesto"         => $_POST["puesto"],
            "descripcion"    => $_POST["descripcion"],
            "ubicacion"      => $_POST["ubicacion"],
            "tipo_empleo"    => $_POST["tipo_empleo"],
            "sueldo"         => $_POST["sueldo"]

        );

        /*=============================================
        GUARDAR VACANTE
        =============================================*/
        $respuesta = Datos::registroNuevaVacanteModel(
            $datos,
            "vacante_empleo"
        );

        /*=============================================
        RESPUESTA
        =============================================*/
        if ($respuesta == "success") {

            echo '<script>

                alert("Gracias por tu registro. Tu solicitud será revisada por el administrador. Si es aprobada, recibirás un correo electrónico con tus accesos al sistema.");

                window.location = "index.php?action=bolsa_trabajo";

            </script>';

        } else {

            echo '<script>

                alert("Error al registrar la vacante");

            </script>';

        }

    }

}

public function ctrActualizarPasswordPrimerVez(){
    if(isset($_POST["nuevaPassword"])){

        // Validamos que las contraseñas coincidan
        if($_POST["nuevaPassword"] == $_POST["confirmarPassword"]){

            // Encriptamos la nueva contraseña del usuario
            $encriptar = password_hash($_POST["nuevaPassword"], PASSWORD_DEFAULT);

            $datos = array("id" => $_SESSION["id"],
                           "password" => $encriptar);

            // Llamamos al modelo (asegúrate de que el modelo use bienvenida_leida = 1)
          
            $respuesta = Datos::mdlActualizarPassword($datos, "bt_empresas");

            if($respuesta == "success"){
                echo '<script>
                    alert("¡Contraseña actualizada con éxito!");
                    window.location = "index.php?action=dashboard_empresa";
                </script>';
            }
        } else {
            echo '<div class="alert alert-danger mt-3">Las contraseñas no coinciden.</div>';
        }
    }
}

public function ctrIngresoEmpresa() {

    if(isset($_POST["ingresoCorreo"])){

        $respuesta = Datos::mdlIngresoEmpresa(
            $_POST["ingresoCorreo"],
            "bt_empresas"
        );

        if(
            $respuesta &&
            $respuesta["correo_empresa"] == $_POST["ingresoCorreo"] &&
            (
                $_POST["ingresoPassword"] == $respuesta["password"] ||
                password_verify($_POST["ingresoPassword"], $respuesta["password"])
            )
        ){

            $_SESSION["validarSesion"] = "ok";
            $_SESSION["id"] = $respuesta["id_empresa"];
            $_SESSION["nombre"] = $respuesta["nombre_empresa"];
            $_SESSION["rol"] = "empresa";

            if($respuesta["bienvenida_leida"] == 0){

                echo '<script>
                    window.location = "index.php?action=cambiar_password_empresa";
                </script>';

            }else{

                echo '<script>
                    window.location = "index.php?action=dashboard_empresa";
                </script>';

            }

        }else{

            echo '<div class="alert alert-danger">
                    Correo o contraseña incorrectos
                  </div>';

        }

    }

}

/*=============================================
   MOSTRAR VACANTES APROBADAS
=============================================*/
public function ctrMostrarVacantesAprobadas(){
    $tabla = "vacante_empleo"; // <--- CAMBIADO
    $respuesta = Datos::vistaVacantesAprobadasModel($tabla);
    return $respuesta;
}

/*=============================================
    VALIDAR VACANTE ADMIN
=============================================*/
public function ctrValidarVacanteAdmin(){
    if (isset($_POST["id"]) && isset($_POST["accion"])) {
        $id = $_POST["id"];
        $accion = $_POST["accion"];
        $tabla = "vacante_empleo";

       // 1. Traemos datos de la vacante
    $vacante = Datos::obtenerVacantePorIdModel($id, $tabla); 

     // ---------------------------------
        // 2. Ejecutamos la acción en la base de datos
        if ($accion == "aprobar") {
            $respuesta = Datos::aprobarVacanteModel($id, $tabla);
            $sujeto = "¡Tu vacante ha sido aprobada! - UNIREU";
            $mensaje = "Tu vacante ya es visible para los postulantes.";
        } else if ($accion == "finalizar") {
            $respuesta = Datos::finalizarVacanteModel($id, $tabla); 
            $sujeto = "Proceso finalizado - UNIREU";
            $mensaje = "Gracias por cubrir su vacante con nosotros.";
        } else {
            $respuesta = Datos::rechazarVacanteModel($id, $tabla); 
            $sujeto = "Información sobre su registro - UNIREU";
            $mensaje = "No se pudo realizar el registro debido a inconsistencias.";
        }

        // 3. Si la base de datos respondió bien
        if ($respuesta == "success") {
            try {
                $mail = self::configurarPHPMailer();
                
                // --- PRUEBA DE DIAGNÓSTICO (Solo para desarrollo en Oaxaca) ---
                if (!$mail) { echo "Error: PHPMailer no se configuró."; die(); }
                if (!isset($vacante["correo_empresa"])) { 
                    echo "Error: El modelo no devolvió el correo. Datos recibidos:"; 
                    var_dump($vacante); die(); 
                }
                // --------------------------------------------------------------

                $mail->addAddress($vacante["correo_empresa"], $vacante["nombre_empresa"]);
                $mail->Subject = $sujeto;
                $mail->Body = self::generarCuerpoCorreo($sujeto, $vacante["nombre_empresa"], $mensaje);
                $mail->isHTML(true);

                // --- ADJUNTAR RFC ---
                if (!empty($vacante["rfc"])) {
                    $rutaArchivo = "View/img/rfc/" . $vacante["rfc"]; 
                    if (file_exists($rutaArchivo)) {
                        $mail->addAttachment($rutaArchivo, 'RFC_' . $vacante["nombre_empresa"] . '.pdf');
                    }
                }

                $mail->send(); 

            } catch (Exception $e) {
                // Si falla el correo, lo ignoramos para no detener al admin de REU
                // Pero puedes descomentar la línea de abajo para ver el error si sigue fallando
                // echo "Error de correo: " . $mail->ErrorInfo; die();
            }

            // 4. Redirección de éxito
            $_SESSION['mensaje'] = "Acción realizada con éxito";
            echo '<script>window.location = "index.php?action=dashboard_admin";</script>';
            exit();

        } // Cierre de if success
    } // Cierre de isset POST
} // Cierre de la función


/*=============================================
FUNCIÓN PARA LA VISTA (MÉTODO TRADICIONAL)
=============================================*/
public function ctrProcesarVacante() {
    if (isset($_POST["id_vacante_admin"])) {
        $idVacante = $_POST["id_vacante_admin"];
        $accion = $_POST["accion"];

        if ($accion == "aprobar") {
            $passwordFija = "Unireu2024";
            $datos = array("id" => $idVacante, "password" => $passwordFija, "estado" => 1);
            $respuesta = Datos::mdlAprobarConPasswordFijo($datos);
            if ($respuesta == "success") {
                echo '<script>alert("¡Vacante aprobada!"); window.location = "index.php?action=dashboard_admin";</script>';
            }
        } else if ($accion == "rechazar") {
            $datosRechazo = array("id" => $idVacante, "estado" => 2);
            $respuesta = Datos::mdlActualizarEstadoVacante($datosRechazo);
            if ($respuesta == "success") {
                echo '<script>alert("Vacante rechazada."); window.location = "index.php?action=dashboard_admin";</script>';
            }
        }
    }
}

/*=============================================
FUNCIÓN PARA AJAX
=============================================*/
public function ctrProcesarVacanteAjax($idVacante, $accion) {
    /*=============================================
    APROBAR
    =============================================*/
    if ($accion == "aprobar") {

        $passwordFija = "Unireu2024";

        $datos = array(
            "id"       => $idVacante,
            "password" => $passwordFija,
            "estado"   => 1
        );
        // Aprobar vacante
        $respuesta = Datos::mdlAprobarConPasswordFijo($datos);
        if ($respuesta == "success") {
            /*=============================================
            OBTENER ID EMPRESA
            =============================================*/
            $idEmpresa = Datos::mdlObtenerIdEmpresaPorVacante($idVacante);
            /*=============================================
            ACTIVAR EMPRESA
            =============================================*/
            Datos::mdlActualizarEstadoEmpresa($idEmpresa, 1);
            /*=============================================
            OBTENER DATOS EMPRESA
            =============================================*/
            $empresa = Datos::mdlObtenerEmpresaPorId($idEmpresa);
            /*=============================================
            ENVIAR CORREO
            =============================================*/
            try {
                $mail = self::configurarPHPMailer();
                if($mail != null){
                    $mail->addAddress(
                        $empresa["correo_empresa"],
                        $empresa["nombre_empresa"]
                    );
                    $mail->isHTML(true);
                    $mail->Subject = "¡Bienvenido a la Bolsa de Trabajo UNIREU!";
                    $mail->Body = "
                    <div style='font-family: sans-serif; background-color: #f4f4f4; padding: 20px;'>
                        <div style='max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);'>
                            
                            <!-- Encabezado con Logo -->
                            <div style='background-color: #001f3f; padding: 30px; text-align: center;'>
                                <img src='http://localhost/reus/View/images/logo4.png' style='width: 200px;'>
                            </div>

                            <!-- Título -->
                            <div style='padding: 20px; text-align: center;'>
                                <h2 style='color: #b8860b; margin: 0;'>BIENVENIDO AL SISTEMA</h2>
                                <p style='color: #666;'>Red de Escuelas Universitarias del Sureste</p>
                            </div>

                            <!-- Contenido -->
                            <div style='padding: 0 40px 30px 40px; color: #333; line-height: 1.6;'>
                                <p>Estimado(a) <strong>{$empresa['nombre_empresa']}</strong>,</p>
                                <p>Su cuenta ha sido aprobada exitosamente en nuestra plataforma de Bolsa de Trabajo. Utilice las siguientes credenciales para acceder:</p>
                                
                                <!-- Credenciales -->
                                <div style='background-color: #f9f9f9; border: 1px solid #eee; padding: 15px; margin: 20px 0;'>
                                    <p style='margin: 5px 0;'><strong>Usuario:</strong> {$empresa['correo_empresa']}</p>
                                    <p style='margin: 5px 0;'><strong>Contraseña:</strong> <span style='color: #b8860b; font-weight: bold;'>{$passwordFija}</span></p>
                                </div>

                                <!-- Aviso de Seguridad -->
                                <div style='background-color: #fff3cd; border-left: 5px solid #ffc107; padding: 10px; margin-bottom: 20px;'>
                                    <p style='margin: 0; color: #856404; font-size: 0.9em;'>
                                        <strong>⚠️ Aviso de Seguridad:</strong> Por su protección, el sistema le solicitará actualizar esta contraseña la primera vez que ingrese.
                                    </p>
                                </div>

                                <!-- Botón de Acción -->
                                <div style='text-align: center; margin-top: 30px;'>
                                    <a href='http://localhost/reus' style='background-color: #001f3f; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;'>ACCEDER AL PANEL</a>
                                </div>
                            </div>

                            <!-- Pie de página -->
                            <div style='background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 0.8em; color: #999;'>
                                Este es un correo automático de la Bolsa de Trabajo REU, por favor no responda a este mensaje.
                            </div>
                        </div>
                    </div>";

                    $mail->send();
                }

            } catch (Exception $e) {

            }

        }

        return $respuesta;
    }

    /*=============================================
    RECHAZAR
    =============================================*/
    else if ($accion == "rechazar") {

        $datosRechazo = array(
            "id"     => $idVacante,
            "estado" => 2
        );

        $respuesta = Datos::mdlActualizarEstadoVacante($datosRechazo);

        if ($respuesta == "success") {

            /*=============================================
            OBTENER EMPRESA
            =============================================*/
            $idEmpresa = Datos::mdlObtenerIdEmpresaPorVacante($idVacante);
            // ACTUALIZACIÓN AUTOMÁTICA: Cambiamos el estado_empresa a 2 en bt_empresas
            Datos::mdlActualizarEstadoEmpresa($idEmpresa, 2);

            $empresa = Datos::mdlObtenerEmpresaPorId($idEmpresa);

            /*=============================================
            CORREO RECHAZO
            =============================================*/
            try {

                $mail = self::configurarPHPMailer();

                if($mail != null){

                    $mail->addAddress(
                        $empresa["correo_empresa"],
                        $empresa["nombre_empresa"]
                    );

                    $mail->isHTML(true);

                    $mail->Subject = "Información sobre su registro - UNIREU";
                    $mail->Body = "
                    <div style='font-family: sans-serif; background-color: #f4f4f4; padding: 20px;'>
                        <div style='max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);'>
                            
                            <!-- Encabezado con Logo -->
                            <div style='background-color: #001f3f; padding: 30px; text-align: center;'>
                                <img src='https://unireu.edu.mx/wp-content/uploads/2023/04/logo-unireu-blanco.png' alt='Logo UNIREU' style='width: 200px;'>
                            </div>

                            <!-- Título en Rojo para Notificación -->
                            <div style='padding: 20px; text-align: center;'>
                                <h2 style='color: #8B0000; margin: 0;'>INFORMACIÓN SOBRE SU REGISTRO</h2>
                                <p style='color: #666;'>Red de Escuelas Universitarias del Sureste</p>
                            </div>

                            <!-- Contenido -->
                            <div style='padding: 0 40px 30px 40px; color: #333; line-height: 1.6;'>
                                <p>Estimado(a) <strong>{$empresa['nombre_empresa']}</strong>,</p>
                                
                                <p>Agradecemos su interés en formar parte de nuestra plataforma de Bolsa de Trabajo. Tras revisar su solicitud, le informamos que por esta ocasión <strong>no ha sido posible aprobar su registro</strong> debido a inconsistencias o falta de información en los datos proporcionados.</p>
                                
                                <!-- Cuadro de Acción -->
                                <div style='background-color: #fff5f5; border: 1px solid #feb2b2; padding: 15px; margin: 20px 0; border-radius: 5px;'>
                                    <p style='margin: 0; color: #c53030;'>
                                        Le invitamos a realizar un nuevo registro asegurándose de que toda la información y documentos (como el RFC) sean correctos y legibles.
                                    </p>
                                </div>

                                <!-- Botón de Re-Registro -->
                                <div style='text-align: center; margin-top: 30px;'>
                                    <a href='http://localhost/reus' style='background-color: #001f3f; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;'>VOLVER A INTENTAR</a>
                                </div>
                            </div>

                            <!-- Pie de página -->
                            <div style='background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 0.8em; color: #999;'>
                                Este es un correo automático de la Bolsa de Trabajo REU, por favor no responda a este mensaje.
                            </div>
                        </div>
                    </div>";

                    $mail->send();
                }

            } catch (Exception $e) {

            }

        }

        return $respuesta;
    }

}
static public function mdlAprobarConPasswordFijo($datos) {
    $db = Conexion::conectar();
    try {
        $db->beginTransaction();

        // 1. Primero aprobamos la vacante
        $stmtVacante = $db->prepare("UPDATE vacante_empleo SET estado = :estado WHERE id_vacante = :id");
        $stmtVacante->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
        $stmtVacante->bindParam(":id", $datos["id"], PDO::PARAM_INT);
        $stmtVacante->execute();

        // 2. Opcional: Si quieres que el admin resetee la clave de la empresa al aprobar
        // Debemos obtener primero el id_empresa de esa vacante
        $stmtGetEmpresa = $db->prepare("SELECT id_empresa FROM vacante_empleo WHERE id_vacante = :id");
        $stmtGetEmpresa->bindParam(":id", $datos["id"], PDO::PARAM_INT);
        $stmtGetEmpresa->execute();
        $res = $stmtGetEmpresa->fetch();

        if ($res) {
            $passHash = password_hash($datos["password"], PASSWORD_DEFAULT);
            $stmtEmpresa = $db->prepare("UPDATE bt_empresas SET password = :pass WHERE id_empresa = :id_e");
            $stmtEmpresa->bindParam(":pass", $passHash, PDO::PARAM_STR);
            $stmtEmpresa->bindParam(":id_e", $res["id_empresa"], PDO::PARAM_INT);
            $stmtEmpresa->execute();
        }

        $db->commit();
        return "success";
    } catch (Exception $e) {
        $db->rollBack();
        return "error: " . $e->getMessage();
    }
}
public function ctrRegistroPostulacion(){
    if(isset($_POST["id_vacante"]) && isset($_POST["correo_alumno"])){

        /*=============================================
        1. VERIFICAR SI EL ALUMNO YA EXISTE
        =============================================*/
        $tablaEgresados = "egresados_bt";
        $datosBusqueda = array("correo" => $_POST["correo_alumno"]);
        $alumnoExistente = Datos::ingresoEgresadoModel($datosBusqueda, $tablaEgresados);

        /*=============================================
        NUEVO: VALIDAR SI YA SE POSTULÓ A ESTA VACANTE
        =============================================*/
        if($alumnoExistente){
            $tablaPostulaciones = "bt_postulaciones";
            $datosValidacion = array(
                "id_vacante" => $_POST["id_vacante"],
                "id_egresado" => $alumnoExistente["id_egresado"]
            );
            
            // Esta función la agregaremos al modelo
            $postulacionRepetida = Datos::mdlValidarPostulacionUnica($datosValidacion, $tablaPostulaciones);

            if($postulacionRepetida){
                echo '<script>
                    alert("¡Atención! Ya te has postulado anteriormente a esta vacante. No es necesario registrarte de nuevo.");
                    window.location = "index.php?action=bolsa_trabajo";
                </script>';
                return; // Aquí detenemos todo el código
            }
        }

        /*=============================================
        PROCESAMIENTO DEL ARCHIVO (Tu código original se mantiene igual)
        =============================================*/
        $rutaArchivo = "";
        if(isset($_FILES["cv_egresado"]["name"]) && $_FILES["cv_egresado"]["name"] != ""){
            $extension = pathinfo($_FILES["cv_egresado"]["name"], PATHINFO_EXTENSION);
            if(strtolower($extension) != "pdf"){
                echo '<script>alert("Solo se permiten archivos PDF"); window.history.back();</script>';
                return;
            }
            if($_FILES["cv_egresado"]["size"] > 2097152){
                echo '<script>alert("El CV no debe superar los 2MB"); window.history.back();</script>';
                return;
            }
            $directorio = "vistas/cv_alumnos/";
            if(!file_exists($directorio)){ mkdir($directorio, 0777, true); }
            
            $nombreLimpio = preg_replace("/[^a-zA-Z0-9]/", "", $_POST["nombre_alumno"]);
            $nombreCorto = substr($nombreLimpio, 0, 15);
            $nombreArchivo = "CV_" . $nombreCorto . "_" . time() . ".pdf";
            $rutaArchivo = $directorio . $nombreArchivo;
            
            if(!move_uploaded_file($_FILES["cv_egresado"]["tmp_name"], $rutaArchivo)){
                $rutaArchivo = "";
            }
        }

        $passwordAutomatica = "Unireu2026";
        $passwordHash = password_hash($passwordAutomatica, PASSWORD_DEFAULT);
        
        /*=============================================
        DATOS (Ajustamos para usar el ID si ya existe)
        =============================================*/
        $datosController = array(
            "id_vacante"        => $_POST["id_vacante"],
            "id_egresado"       => ($alumnoExistente) ? $alumnoExistente["id_egresado"] : null, // Importante para el modelo
            "nombre_alumno"     => $_POST["nombre_alumno"],
            "correo_alumno"     => $_POST["correo_alumno"],
            "password"          => $passwordHash,
            "telefono_alumno"   => $_POST["telefono_alumno"],
            "carrera_alumno"    => $_POST["carrera_alumno"],
            "plantel_alumno"    => $_POST["plantel_alumno"],
            "generacion_alumno" => $_POST["generacion_alumno"],
            "cv_ruta"           => $rutaArchivo,
            "es_nuevo"          => ($alumnoExistente) ? false : true 
        );

        /*=============================================
        ENVIAR AL MODELO
        =============================================*/
        $respuesta = Datos::registroPostulacionModel($datosController);

        if($respuesta == "success"){
            echo '<script>
                alert("¡Postulación enviada correctamente! Tu solicitud será revisada.");
                window.location = "index.php?action=bolsa_trabajo";
            </script>';
        }else{
            echo '<script>alert("Error al registrar la postulación");</script>';
        }
    }
}

/*=============================================
INGRESO DE EGRESADO (LOGIN)
=============================================*/
public function ctrIngresoEgresado(){

    if(isset($_POST["correoIngreso"])){

        if(preg_match('/^[^0-9][a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*[@][a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*[.][a-zA-Z]{2,4}$/', $_POST["correoIngreso"])){

            $datos = array(
                "correo" => $_POST["correoIngreso"],
                "password" => $_POST["passwordIngreso"]
            );

            $respuesta = Datos::ingresoEgresadoModel($datos, "egresados_bt");

            if(
                $respuesta &&
                $respuesta["correo"] == $_POST["correoIngreso"] &&
                password_verify($_POST["passwordIngreso"], $respuesta["password"])
            ){

                $_SESSION["validarSesion"] = "ok";
                $_SESSION["id"] = $respuesta["id_egresado"];
                $_SESSION["nombre"] = $respuesta["nombre"];
                $_SESSION["correo"] = $respuesta["correo"];
                $_SESSION["rol"] = "alumno";

                echo '<script>
                    window.location = "index.php?action=dashboard_postulante";
                </script>';

            } else {

                echo '<div class="alert alert-danger">
                        Error al ingresar, revisa tus credenciales
                      </div>';

            }

        }

    }

}
public function ctrActualizarPasswordEgresado(){
    if(isset($_POST["nuevaPassword"])){
        if($_POST["nuevaPassword"] == $_POST["confirmarPassword"]){
            $passwordHash = password_hash($_POST["nuevaPassword"], PASSWORD_DEFAULT);
            $stmt = Conexion::conectar()->prepare("
                UPDATE egresados_bt
                SET password = :password,
                    bienvenida_leida = 1  
                WHERE id_egresado = :id
            ");
            $stmt->bindParam(":password", $passwordHash, PDO::PARAM_STR);
            $stmt->bindParam(":id", $_SESSION["id"], PDO::PARAM_INT);
            if($stmt->execute()){
                echo '<script>
                    alert("Contraseña actualizada correctamente");
                    window.location = "index.php?action=dashboard_postulante";
                </script>';
            }
        }else{
            echo '<div class="alert alert-danger">
                    Las contraseñas no coinciden
                  </div>';
        }
    }
}
static public function ctrMostrarControlEmpresas() {
    // Cambiamos 'ModeloEmpresas' por el nombre real de la clase en crud.php
    $respuesta = Datos::mdlCargarControlEmpresas(); 
    return $respuesta;
}
/*=============================================
RECUPERAR CONTRASEÑA (GENERAR PROVISIONAL)
=============================================*/
public function ctrRecuperarPassword(){

    if(isset($_POST["correo_recuperacion"])){

        // 1. Validar formato de correo
          if(filter_var($_POST["correo_recuperacion"], FILTER_VALIDATE_EMAIL)){

            $correo = $_POST["correo_recuperacion"];
            
            // Definir tabla y columna según la base de datos REU
            if($_POST["tipo_usuario"] == "empresa"){
                $tabla = "bt_empresas";
                $nombreColumna = "correo_empresa"; 
            } else {
                $tabla = "egresados_bt";
                $nombreColumna = "correo"; 
            }

            /*=============================================
            2. GENERAR CONTRASEÑA ALEATORIA (PRIMERO)
            =============================================*/
            $nuevaPassword = substr(md5(microtime()), 1, 8);
            $passwordHash = password_hash($nuevaPassword, PASSWORD_DEFAULT);

            /*=============================================
            3. ACTUALIZAR EN BASE DE DATOS (DESPUÉS)
            =============================================*/
            // Ahora sí pasamos todas las variables necesarias
            $respuesta = Datos::mdlActualizarPasswordProvisional($correo, $passwordHash, $tabla, $nombreColumna);

            if($respuesta == "success"){

                /*=============================================
                4. ENVÍO DE CORREO
                =============================================*/
                try {
                    $mail = self::configurarPHPMailer();

                    if($mail != null){
                        $mail->addAddress($correo);
                        $mail->isHTML(true);
                        $mail->Subject = "Recuperacion de acceso - Bolsa de Trabajo REUS";
                        
                        $mail->Body = "
                        <div style='font-family:sans-serif; background:#f4f4f4; padding:20px;'>
                            <div style='max-width:500px; margin:auto; background:#fff; padding:30px; border-radius:10px; border-top:5px solid #B1893F;'>
                                <h2 style='color:#001B3D;'>Nueva Contraseña Provisional</h2>
                                <p>Hola, has solicitado restablecer tu contraseña en el sistema de la <b>REUS</b>.</p>
                                <p>Tu nueva clave de acceso es:</p>
                                <div style='background:#f9f9f9; padding:15px; text-align:center; font-size:22px; font-weight:bold; color:#B1893F; letter-spacing:2px;'>
                                    {$nuevaPassword}
                                </div>
                                <p style='margin-top:20px; font-size:13px; color:#666;'>
                                    <b>Nota:</b> Por seguridad, te recomendamos cambiar esta contraseña desde tu perfil una vez que logres ingresar.
                                </p>
                                <div style='text-align:center; margin-top:20px;'>
                                    <a href='http://localhost/reus' style='background:#001B3D; color:white; padding:12px 25px; text-decoration:none; border-radius:5px;'>INGRESAR AHORA</a>
                                </div>
                            </div>
                        </div>";

                        $mail->send();
                    }

                    echo '<script>
                        alert("¡Listo! Revisa tu correo electrónico, te enviamos una contraseña provisional.");
                        window.location = "index.php?action=login"; 
                    </script>';

                } catch (Exception $e) {
                    echo '<script>alert("Hubo un problema al enviar el correo.");</script>';
                }

            } else {
                echo '<script>
                    alert("Error: El correo no está registrado como '.$_POST["tipo_usuario"].'");
                    window.location = "index.php?action=login";
                </script>';
            }

        } else {
            echo '<script>alert("Error: El formato del correo no es válido.");</script>';
        }
    }
}

/*=============================================
PROCESAR ALUMNO AJAX
=============================================*/
public function ctrProcesarAlumnoAjax($idAlumno, $accion){
    /*=============================================
    OBTENER DATOS DEL ALUMNO
    =============================================*/
    $alumno = Datos::mdlObtenerEgresadoPorId($idAlumno);

    /*=============================================
    APROBAR
    =============================================*/
    if($accion == "aprobar"){
        $passwordFija = "Unireu2026";
        $datos = array(
            "id"       => $idAlumno,
            "estado"   => 1,
            "password" => password_hash($passwordFija, PASSWORD_DEFAULT)
        );
        $respuesta = Datos::mdlAprobarEgresado($datos);

        /*=============================================
        ENVIAR CORREO
        =============================================*/
        if($respuesta == "success"){
            try{
                $mail = self::configurarPHPMailer();
                if($mail != null){
                    $mail->addAddress($alumno["correo"], $alumno["nombre"]);
                    $mail->isHTML(true);
                    $mail->Subject = "¡Tu cuenta fue aprobada! - REUS";
                    $mail->Body = "
                    <div style='font-family:sans-serif;background:#f4f4f4;padding:20px;'>
                        <div style='max-width:600px;margin:auto;background:#fff;border-radius:10px;overflow:hidden;'>
                            <div style='background:#001B3D;padding:30px;text-align:center;'>
                                <img src='https://unireu.edu.mx/wp-content/uploads/2023/04/logo-unireu-blanco.png' style='width:200px;'>
                            </div>
                            <div style='padding:30px;'>
                                <h2 style='color:#B1893F;text-align:center;'>¡Cuenta Aprobada!</h2>
                                <p>Hola <strong>{$alumno["nombre"]}</strong>,</p>
                                <p>Tu cuenta fue aprobada exitosamente. Ya puedes ingresar al sistema con:</p>
                                <div style='background:#f9f9f9;padding:15px;margin:20px 0;'>
                                    <p><strong>Usuario:</strong> {$alumno["correo"]}</p>
                                    <p><strong>Contraseña:</strong> {$passwordFija}</p>
                                </div>
                                <div style='text-align:center;margin-top:30px;'>
                                    <a href='http://localhost/reus' style='background:#001B3D;color:white;padding:15px 30px;text-decoration:none;border-radius:5px;'>INGRESAR</a>
                                </div>
                            </div>
                        </div>
                    </div>";
                    $mail->send();
                }
            } catch(Exception $e){ }
        }
        return $respuesta;
    }
    /*=============================================
    RECHAZAR
    =============================================*/
    else if($accion == "rechazar"){
        $datos = array(
            "id"     => $idAlumno,
            "estado" => 2
        );
        $respuesta = Datos::mdlRechazarEgresado($datos);

        /*=============================================
        ENVIAR CORREO
        =============================================*/
        if($respuesta == "success"){
            try{
                $mail = self::configurarPHPMailer();
                if($mail != null){
                    $mail->addAddress($alumno["correo"], $alumno["nombre"]);
                    $mail->isHTML(true);
                    $mail->Subject = "Información sobre tu registro - REUS";
                    $mail->Body = "
                        <div style='font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 40px 10px;'>
                            <div style='max-width: 600px; margin: auto; background: #ffffff; border-radius: 8px; overflow: hidden; shadow: 0 4px 10px rgba(0,0,0,0.1); border: 1px solid #ddd;'>
                                
                                <div style='background-color: #001B3D; padding: 30px; text-align: center;'>
                                    <h2 style='color: #B1893F; margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 1px;'>
                                        Aviso de Registro
                                    </h2>
                                </div>

                                <div style='padding: 40px 30px; color: #333333; line-height: 1.6;'>
                                    <p style='font-size: 18px; margin-bottom: 20px;'>Hola <strong>{$alumno["nombre"]}</strong>,</p>
                                    
                                    <p style='margin-bottom: 20px;'>Te informamos que tu solicitud de registro en el sistema <strong>REUS</strong> no pudo ser aprobada en este momento debido a inconsistencias detectadas en la información proporcionada.</p>
                                    
                                </div>

                                <div style='background-color: #f8f9fa; padding: 20px; text-align: center; border-top: 1px solid #eeeeee;'>
                                    <p style='font-size: 12px; color: #777777; margin: 0;'>
                                        Este es un mensaje automático del Sistema de Gestión de Vacantes - UNIREU.<br>
                                        Por favor, no respondas a este correo.
                                    </p>
                                </div>
                            </div>
                        </div>";

                    $mail->send();
                }
            } catch(Exception $e){ }
        }
        return $respuesta;
    }
}
/*=============================================
NUEVA FUNCIÓN: POSTULACIÓN DESDE EL DASHBOARD (Ya logueado)
=============================================*/
static public function ctrNuevaPostulacionAjax($datos) {
    
    // Extraemos los IDs que vienen del AJAX
    $idVacante = $datos["idVacante"];
    $idEgresado = $datos["idEgresado"];
    
    // Llamamos al modelo pasándole los 2 parámetros que pide
    $respuesta = Datos::mdlRegistrarPostulacion($idVacante, $idEgresado);

    return $respuesta;
}
}
