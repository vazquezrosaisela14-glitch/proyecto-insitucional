<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// FORZAR CIERRE DE SESIÓN
if(isset($_GET["action"]) && $_GET["action"] == "salir"){
    
    session_unset();     // Limpia las variables
    session_destroy();   // Destruye la sesión
    
    // IMPORTANTE: Redirigir a una URL limpia sin el "?action=salir"
    header("location: index.php"); 
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>UNIREU - RED DE ESCUELAS UNIVERSITARIAS DEL SURESTE</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Universidad de Oaxaca, Universidad Privadad, Unireu, Unireu Pinotepa Nacional, Unireu Puerto Escondido, Unireu Pochutla, Unireu Huatulco, Unireu Miahuatlán, Unireu Tlaxiaco, Unireu Loma Bonita, Unireu Tuxtepec, Unireu Oaxaca, Escuela Privada Oaxaca, Oaxaca, Privada, Privada Oaxaca, Oaxaca Privada, Reu, La Reu, Reu Pinotepa Nacional, Reu Puerto Escondido, Reu Pochutla, Reu Huatulco, Reu Miahuatlán, Reu Tlaxiaco, Reu Loma Bonita, Reu Tuxtepec, Reu Oaxaca, Urse, Uabjo, Casandoo, Ciencias Juridicas, Anahuac, La salle, Las mejores escuelas privada, Resultados, Oaxaca esculas, escuelas"
  />

  <link rel="icon" type="image/png" href="View/images/ok.ico" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter&family=Rubik:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="View/fonts/icomoon/style.css">

  <link rel="stylesheet" href="View/css/bootstrap.min.css">
  <link rel="stylesheet" href="View/css/jquery-ui.css">
  <link rel="stylesheet" href="View/css/owl.carousel.min.css">
  <link rel="stylesheet" href="View/css/owl.theme.default.min.css">
  <link rel="stylesheet" href="View/css/owl.theme.default.min.css">

  <link rel="stylesheet" href="View/css/jquery.fancybox.min.css">

  <link rel="stylesheet" href="View/css/bootstrap-datepicker.css"> 
 
  <link rel="stylesheet" href="View/fonts/flaticon/font/flaticon.css">

  <link rel="stylesheet" href="View/css/aos.css">
  <link href="View/css/jquery.mb.YTPlayer.min.css" media="all" rel="stylesheet" type="text/css">

  <link rel="stylesheet" href="View/css/style.css">
  <!--Carousel Vertical -->
  <link rel="stylesheet" href="View/css/vertical-carousel.css" />
  <!-- Botones de redes sociales -->

  <link rel="stylesheet" href="View/css/social/font.css">
  <link rel="stylesheet" href="View/css/social/main.css">
  
 
  <script src="https://kit.fontawesome.com/e6aea87d71.js" crossorigin="anonymous"></script>
  <!-- //Web-Fonts -->

  <script src="https://use.fontawesome.com/761a14063a.js"></script>
  <style type="text/css">
    



         .sv-data-1{background:#fff;padding:0;}
         .sv-data-2{background:lightPink;height:40px;white-space:nowrap;}
         .sv-data-3{background:LightGoldenRodYellow;height:40px;white-space:nowrap;}
         .sv-data-4{background:LightSteelBlue;}
         table.sv-data-table{table-layout:fixed;}
         table.sv-data-table tbody tr{font-size:13px;padding:0;}
         table.sv-data-table tbody tr td{height:36px;}
         table.sv-data-table .td-data-item-1{padding:0;text-align:center;vertical-align:middle;}
         table.sv-data-table .td-data-item-2{padding:0;text-align:center;vertical-align:middle;whitespace:no-wrap;}
         table.sv-data-table .td-data-item-3{padding:0;text-align:center;vertical-align:middle;}
         table.sv-data-table .td-data-item-4{padding:0;text-align:right;vertical-align:middle;}
         table.sv-data-table input[type=number]{border:solid 1px #ccc;max-width:50px;}
         .edit-parameters{margin:3px;}
         table.sv-data-table .card{}
         .parameters-container .row{}
         .parameter-pg-col{background:lightBlue;margin:0;padding:0;}
         @media (max-width: 872px){table.sv-data-table{}
         div.parameter-pg-col{min-width:100%!important;padding:0;}
         .card{display:block;margin:10px auto!important;min-width:100%!important;}
         }
         @media (min-width: 872px){
            .parameters-container{background:lightPink;margin:0 auto;max-width:840px;padding:10px;}
         .card{width:195px;}
         }

         /* Arreglo para el triángulo del menú */
        .navbar-nav .nav-link.dropdown-toggle {
            display: inline-flex !important;
            align-items: center !important;
            white-space: nowrap !important;
        }

        .dropdown-toggle::after {
            margin-left: 8px !important;
            vertical-align: middle !important;
            display: inline-block !important;
        }
         /* Vertical Tabs */
         .vertical-tabs{font-size:30px;padding:10px;color:#000; text-align: justify;}
        .vertical-tabs .nav-tabs .nav-link{background:#07092b;border:1px solid transparent;color:#fff;height:65px}
        .vertical-tabs .nav-tabs .nav-link.active{background-color:#009fe3!important;border-color:transparent !important;color:#fff;}
        .vertical-tabs .nav-tabs .nav-link{border:1px solid transparent;border-top-left-radius:0rem!important;}
        .vertical-tabs .tab-content>.active{background:#fff;display:block;}
        .vertical-tabs .nav.nav-tabs{border-bottom:0;border-right:1px solid transparent;display:block;float:left;margin-right:20px;padding-right:15px;}
        .vertical-tabs div.tab-content{border:solid 1px #07092b!important;max-height:200px;}
        .vertical-tabs .sv-tab-panel{background:#fff;height:145px;padding-top:10px;}
        .vertical-tabs div#home-v.tab-pane .sv-tab-panel{background:#fffff}
        .vertical-tabs div#profile-v.tab-pane .sv-tab-panel{background:#fffff;}
        .vertical-tabs div#messages-v.tab-pane .sv-tab-panel{background:#fffff}
        .vertical-tabs div#settings-v.tab-pane .sv-tab-panel{background:#fffff}

        /* Vertical Tabs */

 .horizontal-tabs{font-size:14px;padding:10px;color:#008000}
            .horizontal-tabs .sv-tab-panel{background:#fff;height:145px;padding-top:10px;}
        .horizontal-tabs .nav-tabs .nav-link{background:#4CAF50;border:1px solid transparent;color:#fff}
        .horizontal-tabs .nav-tabs .nav-link.active{background-color:#009900!important;border-color:transparent !important;color:#fff;}
        .horizontal-tabs .nav-tabs .nav-link{border:1px solid transparent;border-top-left-radius:0rem!important;border-top-right-radius:0rem!important;}
        .horizontal-tabs .tab-content>.active{background:#fff;display:block;}
        .horizontal-tabs .nav.nav-tabs{border-bottom:0;border-right:1px solid transparent;background:#33ad33}
        .horizontal-tabs  div.tab-content{border:solid 1px #4CAF50!important;max-height:150px;}
        .horizontal-tabs  .sv-tab-panel{background:#fff;height:110px;padding-top:10px;}
        .horizontal-tabs  div#home-h.tab-pane .sv-tab-panel{background:#a6dba6}
        .horizontal-tabs  div#profile-h.tab-pane .sv-tab-panel{background:#99d699;}
        .horizontal-tabs  div#messages-h.tab-pane .sv-tab-panel{background:#8cd18c}
        .horizontal-tabs  div#settings-h.tab-pane .sv-tab-panel{background:#80cc80}
.horizontal-tabs .sv-tab-panel{padding:10px}
@media (max-width: 967px) {
      .nav.nav-tabs{border-bottom:0;border-right:1px solid transparent;display:block; margin-right:20px; wodth:100%!important}
.horizontal-tabs .nav-tabs{width:100%;padding:0}
}
     
  </style>
      <style media="screen">
    
    .vertical.carousel .carousel-control {
    bottom: auto;
    width: 100%;
    height: 15%;
    background: -webkit-gradient(linear, left top, left bottom, color-stop(0, rgba(0, 0, 0, 0.5)), to(rgba(0, 0, 0, 0)));
    background: -moz-linear-gradient(top, rgba(0,0,0,0.5) 0, rgba(0,0,0,0) 100%);
    background: linear-gradient(to bottom, rgba(0, 0, 0, 0.5) 0, rgba(0, 0, 0, 0) 100%);
}
.vertical.carousel .carousel-control.right {
  top: auto;
  bottom: 0;
  background: -webkit-gradient(linear, left top, left bottom, from(rgba(0, 0, 0, 0)), to(rgba(0, 0, 0, 0.5)));
  background: -moz-linear-gradient(top, rgba(0,0,0,0) 0%, rgba(0,0,0,0.5) 100%);
  background: linear-gradient(to bottom, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.5) 100%);
}
.vertical.carousel .carousel-control .glyphicon {
  -webkit-transform: rotate(90deg);
          transform: rotate(90deg);
}
.vertical.carousel .carousel-indicators {
  bottom: auto;
  top: 50%;
  left: auto;
  right: 10px;
  width: 14px;
  margin: 0;
  -webkit-transform: translateY(-50%);
          transform: translateY(-50%);
}
.vertical.carousel .carousel-inner > .item {
  left: 0;
  top: 0;
}
.vertical.carousel .carousel-inner > .item > img {
  width: 100%;
}
.vertical.carousel .carousel-inner > .item.next,
.vertical.carousel .carousel-inner > .item.active.right {
  -webkit-transform: translate3d(0, 100%, 0);
          transform: translate3d(0, 100%, 0);
  top: 0;
}
.vertical.carousel .carousel-inner > .item.prev,
.vertical.carousel .carousel-inner > .item.active.left {
  -webkit-transform: translate3d(0, -100%, 0);
          transform: translate3d(0, -100%, 0);
  top: 0;
}
.vertical.carousel .carousel-inner > .item.next.left,
.vertical.carousel .carousel-inner > .item.prev.right,
.vertical.carousel .carousel-inner > .item.active {
  -webkit-transform: translate3d(0, 0, 0);
          transform: translate3d(0, 0, 0);
  top: 0;
}
.vertical.carousel .carousel-inner > .active,
.vertical.carousel .carousel-inner > .next.left,
.vertical.carousel .carousel-inner .prev.right {
  top: 0;
}
.vertical.carousel .carousel-inner > .next,
.vertical.carousel .carousel-inner > .active.right {
  top: 100%;
  left: 0;
}
.vertical.carousel .carousel-inner > .prev,
.vertical.carousel .carousel-inner > .active.left {
  top: -100%;
  left: 0;
}



// * Not required only for infobox *//
.s { color: #d44950 } /* Literal.String */
.na { color: #4f9fcf } /* Name.Attribute */
.nt { color: #2f6f9f; } /* Name.Tag */
</style>
<style>
 

.box
{
    position: relative;
    width: 100%;
    height: 300px;
    overflow: hidden;
    border-radius: 10px;
    background: #000;
    box-shadow: 0 5px 15px rgba(0,0,0,.5);
    transition: .5s;
    margin-bottom: 35px;
}

.box:hover
{
    transform: translateY(-30px);
    box-shadow: 0 50px 50x rgba(0,0,0,.5);
}

.box .imgbox
{
    position: relative;
}

.box .imgbox img
{
    transition: .5s;
}

.box:hover .imgbox img
{
   opacity: .5;
    transform: translateY(-40px);
}

.box .content
{
    position: absolute;
    bottom: -40px;
    left: 0;
    padding: 20px;
    box-sizing: border-box;
    transition: .5s;
    opacity: 0;
    
}

.box:hover .content
{
    opacity: 1;
    bottom: 0;
}

.box .content h3
{
    font-size: 20px;
    color: #fff;
    font-weight: 700;
}

.box .content p
{
    font-size: 18px;
    color: #fff;
    font-weight: 400;
}

.box .content .btnD
{
    border: none;
    background: #a12c2f;
    color: #fff;
    font-size: 18px;
    padding: 10px 20px;
    font-weight: 700;
    transition: .5s;
}

.box .content .btnD:hover
{
    background: #ff3232;
    
}
<style>
.float{
  position:fixed;
  width:60px;
  height:60px;
  bottom:40px;
  right:40px;
  background-color:#25d366;
  color:#FFF;
  border-radius:50px;
  text-align:center;
  font-size:30px;
  box-shadow: 2px 2px 3px #999;
  z-index:100;
}
</style>
    <style>
    .float-wa{
        position:fixed;
        width:90px;
        height:90px;
        bottom:250px;
        right:40px;
        background-color:#25d366;
        color:#FFF;
        border-radius:70px;
        text-align:center;
        font-size:55px;
        z-index:101;
    }
    
    .float-face{
        position:fixed;
        width:90px;
        height:90px;
        bottom:350px;
        right:40px;
        background-color:#1877f2;
        color:#FFF;
        border-radius:70px;
        text-align:center;
        font-size:60px;
        z-index:101;
    }
    
    .float-insta{
        position:fixed;
        width:90px;
        height:90px;
        bottom:450px;
        right:40px;
        background-color:#ef426f;
        color:#FFF;
        border-radius:70px;
        text-align:center;
        font-size:55px;
        z-index:101;
    }
    </style>
    <style>
    .float{
      position:fixed;
      width:60px;
      height:60px;
      bottom:40px;
      right:40px;
      background-color:#25d366;
      color:#FFF;
      border-radius:50px;
      text-align:center;
      font-size:30px;
      box-shadow: 2px 2px 3px #999;
      z-index:100;
    }
    .float:hover {
      text-decoration: none;
      color: #25d366;
      background-color:#fff;
    }

    .my-float{
      margin-top:16px;
    }
</style>
<style type="text/css">
  .buttonsredes {
  min-width: 700px;
  display: flex;
  justify-content: space-around;
  text-align: center;
}

.face  {
  text-decoration: none;
  font-size: 28px;
  width: 60px;
  height: 60px;
  line-height: 60px;
  text-align: center;
  background: #fff;
  color: #3b5998;
  border-radius: 50%;
  box-shadow: 2px 2px 5px rgba(0, 0, 0, .5);
  transition: all .4s ease-in-out;
  text-align: center;
}

.tik  {
  text-decoration: none;
  font-size: 28px;
  width: 60px;
  height: 60px;
  line-height: 60px;
  text-align: center;
  background: #fff;
  color: #000;
  border-radius: 50%;
  box-shadow: 2px 2px 5px rgba(0, 0, 0, .5);
  transition: all .4s ease-in-out;
  text-align: center;
}

.insta  {
  text-decoration: none;
  font-size: 28px;
  width: 60px;
  height: 60px;
  line-height: 60px;
  text-align: center;
  background: #fff;
  color: #dd2a7b;
  border-radius: 50%;
  box-shadow: 2px 2px 5px rgba(0, 0, 0, .5);
  transition: all .4s ease-in-out;
  text-align: center;
}

.wat  {
  text-decoration: none;
  font-size: 28px;
  width: 60px;
  height: 60px;
  line-height: 60px;
  text-align: center;
  background: #fff;
  color: #25d366;
  border-radius: 50%;
  box-shadow: 2px 2px 5px rgba(0, 0, 0, .5);
  transition: all .4s ease-in-out;
  text-align: center;
}

.buttonsredes a:hover {
  transform: scale(1.2);
}
</style>
<style>

.carousel .carousel-item {
  color: #999;
  font-size: 14px;
  text-align: center;
  overflow: hidden;
  min-height: 340px;
}
.carousel .carousel-item a {
  color: #eb7245;
}
.carousel .img-box {
  width: 145px;
  height: 145px;
  margin: 0 auto;
  border-radius: 50%;
}
.carousel .img-box img {
  width: 100%;
  height: 100%;
  display: block;
  border-radius: 50%;
}
.carousel .testimonial {  
  padding: 30px 0 10px;
}
.carousel .overview { 
  text-align: center;
  padding-bottom: 5px;
}
.carousel .overview b {
  color: #333;
  font-size: 15px;
  text-transform: uppercase;
  display: block; 
  padding-bottom: 5px;
}
.carousel .star-rating i {
  font-size: 18px;
  color: #ffdc12;
}
.carousel-control-prev, .carousel-control-next {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  background: #999;
  text-shadow: none;
  top: 4px;
}
.carousel-control-prev i, .carousel-control-next i {
  font-size: 20px;
  margin-right: 2px;
}
.carousel-control-prev {
  left: auto;
  right: 40px;
}
.carousel-control-next i {
  margin-right: -2px;
}
.carousel .carousel-indicators {
  bottom: -25px;
}
.carousel-indicators li, .carousel-indicators li.active {
  width: 11px;
  height: 11px;
  margin: 1px 5px;
  border-radius: 50%;
}
.carousel-indicators li { 
  background: #e2e2e2;
  border: none;
}
.carousel-indicators li.active {    
  background: #888;   
}
.btn-admin-unireu {
    background-color: #001B3D; /* Azul Marino UNIREU */
    color: #ffffff !important;
    border: 1px solid #B1893F; /* Dorado UNIREU */
    border-radius: 4px;
    
    /* ESTO EVITA QUE SE PONGA UNA PALABRA DEBAJO DE OTRA */
    white-space: nowrap; 
    display: inline-flex;
    align-items: center;
    
    padding: 8px 15px; 
    font-family: 'Rubik', sans-serif;
    font-size: 13px; /* Un punto más pequeño para que quepa bien en el menú */
    font-weight: bold;
    text-transform: uppercase;
    transition: 0.3s;
    cursor: pointer;
    margin-left: 10px;
}

.btn-admin-unireu:hover {
    background-color: #B1893F;
    color: #001B3D !important;
}
</style>

</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300" >
   <!--  <a href="https://api.whatsapp.com/send?phone=529511239660&text=Hola%21%20Quisiera%20m%C3%A1s%20informaci%C3%B3n%20sobre%20servicios%20." class="float-wa" target="_blank">
    <i class="fa fa-whatsapp" style="margin-top:16px;"></i>
    </a>
    <a href="https://www.facebook.com/unireu.mx/" class="float-face" target="_blank">
    <i class="fa fa-facebook" style="margin-top:16px;"></i>
    </a>
    <a href="https://www.instagram.com/unireu/" class="float-insta" target="_blank">
    <i class="fa fa-instagram" style="margin-top:16px;"></i>
    </a> -->
     
<a href="https://api.whatsapp.com/send?phone=529511239660&text=Hola%21%20Quisiera%20m%C3%A1s%20informaci%C3%B3n%20sobre%20servicios%20." class="float" data-toggle="tooltip" data-placement="bottom" title="¡Platica con nosotros!" target="_blank">
<i class="fa fa-whatsapp my-float"></i>
</a>


    <div class="elfsight-app-ef13e591-58f9-44a3-a697-3f62858ab7a6"></div>
    <div class="social-bar">
    <a href="https://www.facebook.com/unireu.mx/" class="icon fa-brands fa-facebook-f" target="_blank" data-toggle="tooltip" data-placement="bottom" title="Facebook"></a>
    <a href="https://www.tiktok.com/@unireu1?_t=ZM-8tSF4mDQtyY&_r=1" class="icon fa-brands fa-tiktok" target="_blank" data-toggle="tooltip" data-placement="bottom" title="Tiktok"> </a>
    <a href="https://www.instagram.com/unireu/" class="icon fa-brands fa-instagram" target="_blank" data-toggle="tooltip" data-placement="bottom" title="Instagram"> </a>
    <a href="https://x.com/uni_reu?mx=2" class="icon fa-brands fa-x-twitter" target="_blank" data-toggle="tooltip" data-placement="bottom" title="X"> </a> 
    </div>
<!-- <body data-spy="scroll" data-target=".site-navbar-target" data-offset="300" style="background-image: url(View/images/2-01.png);background-size: contain;"> -->

  <div class="site-wrap">

    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">      
        <div class="site-mobile-menu-close mt-3">
          <span class="icon-close2 js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>


    <div class="py-2 bg-light">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-9 d-none d-lg-block">
            <a href="#" class="small mr-3"><span class="icon-question-circle-o mr-2"></span> ¿Tiene alguna pregunta?</a> 
            <a href="#" class="small mr-3"><span class="icon-phone2 mr-2"></span></i> 800 849  9149</a> 
            <a href="#" class="small mr-3"><span class="icon-envelope-o mr-2"></span> extension.difusion@reus.edu.mx</a> 
          </div>
           <div class="social-wrap">
              <a href="https://www.facebook.com/unireu.mx/"><span class="icon-facebook"></span></a>
              <a href="#"><span class="icon-twitter"></span></a>
              <a href="https://www.instagram.com/unireu"><span class="icon-instagram"></span></a>
               
            </div>
        </div>
      </div>
    </div>
    <header class="site-navbar py-4 js-sticky-header site-navbar-target" role="banner"  >

      <div class="container">
        <div class="d-flex align-items-center">
          <div class="site-logo">
            <a href="index.php?action=inicio&funcion=INICIO" class="d-block">
              <img src="View/images/logo4.png" width="300" height="109" alt="Image"  class="img-fluid">
            </a>
          </div>
          <div class="mr-auto">

            <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-nav" style="background-color: #fff !important;">
                <button class="navbar-toggler mx-auto" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                 aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse text-center" id="navbarSupportedContent">
                    <ul class="navbar-nav  mx-auto">                      
                    <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" style="font-weight: bold; font-family: 'Rubik', sans-serif; font-size: 20px; color: black;" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                SOMO UNIREU
                            </a>
                            <div class="dropdown-menu">                                
                                <a class="dropdown-item" href="index.php?action=identidad&funcion=IDENTIDAD REU">IDENTIDAD</a>                            
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-weight: bold; font-family: 'Rubik', sans-serif; font-size: 20px; color: black;">
                                ADMISIONES 
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="index.php?action=admisiones&funcion=ADMISIONES">INTÉGRATE A UNIREU</a>
                                <a class="dropdown-item" href="index.php?action=testVocacionalUnireu&funcion=TEST VOCACIONAL UNIREU">TEST VOCACIONAL</a>

                            </div>
                        </li>
                   
                         <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-weight: bold; font-family: 'Rubik', sans-serif; font-size: 20px; color: black;">
                                OFERTA ACADÉMICA 
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="index.php?action=pinotepa_nacional&funcion=PLANTEL PINOTEPA NACIONAL&opcion=pinotepa_nacional&accion=ok">PINOTEPA NACIONAL</a>
                                <a class="dropdown-item" href="index.php?action=puerto_escondido&funcion=PLANTEL PUERTO ESCONDIDO&accion=puerto_escondido&accion=ok">PUERTO ESCONDIDO</a>
                                <a class="dropdown-item" href="index.php?action=pochutla&funcion=PLANTEL POCHUTLA&opcion=pochutla&accion=ok">POCHUTLA</a>
                                <a class="dropdown-item" href="index.php?action=loma_bonita&funcion=PLANTEL LOMA BONITA&opcion=loma_bonita&accion=ok">LOMA BONITA</a>
                                <a class="dropdown-item" href="index.php?action=huatulco&funcion=PLANTEL HUATULCO&opcion=huatulco&accion=ok">HUATULCO</a>
                                <a class="dropdown-item" href="index.php?action=miahuatlan&funcion=PLANTEL MIAHUATLÀN&opcion=miahuatlan&accion=ok">MIAHUATLÁN</a>
                                <a class="dropdown-item" href="index.php?action=tlaxiaco&funcion=PLANTEL TLAXIACO&opcion=tlaxiaco&accion=ok">TLAXIACO</a>
                                <a class="dropdown-item" href="index.php?action=oaxaca&funcion=PLANTEL OAXACA DE JUÁREZ&opcion=oaxaca&accion=ok">OAXACA DE JUÁREZ</a>
                            </div>
                        </li>
                            
                      <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-weight: bold; font-family: 'Rubik', sans-serif; font-size: 20px; color: black;">
                               ALUMNOS 
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="index.php?action=servicios_academicos&funcion=SERVICIOS ACADÉMICOS">SERIVICIOS ACADÈMICOS</a>
                                <a class="dropdown-item" href="index.php?action=vida_estudiantil&funcion=VIDA ACADÉMICA">VIDA ESTUDIANTIL</a>
                                <a class="dropdown-item" href="index.php?action=sistema_becas&funcion=BECAS UNIREU">PROGRAMA DE BECAS</a>
                                <a class="dropdown-item"  href="index.php?action=Frecuencia_Unireu&funcion=FRECUENCIA UNIREU">FRECUENCIA REU</a>
                                <a class="dropdown-item" target="_blank" href="https://reus.edu.mx/Admin/AlumnosUnireu/login">SISREU</a>
                                
                            </div>
                        </li>


                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-weight: bold; font-family: 'Rubik', sans-serif; font-size: 20px; color: black;">
                              EGRESADOS 
                                </a>
                              <div class="dropdown-menu">
                                  <a class="dropdown-item" href="index.php?action=bolsa_trabajo&funcion=BOLSA DE TRABAJO">BOLSA DE TRABAJO</a>
                                  </div>
                          </li>
               
                       <li class="nav-item">
                          <?php if(isset($_SESSION["validarSesion"]) && $_SESSION["validarSesion"] == "ok"): ?>
                              
                              <a href="index.php?action=salir" class="btn btn-danger btn-sm font-weight-bold shadow-sm">
                                  <i class="fas fa-sign-out-alt mr-2"></i> SALIR
                              </a>

                          <?php else: ?>
                              
                              <button type="button" class="btn-admin-unireu" data-toggle="modal" data-target="#loginAdminModal">
                                  <i class="fas fa-lock mr-2"></i> ADMIN
                              </button>

                          <?php endif; ?>
                      </li>


                <!--
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span style="color: #dfa51b; font-weight: 700;">BACHILLERATO UNIREU</span>  
                            </a>
                            <div class="dropdown-menu">
                
                                <a class="dropdown-item" href="bachilleratoUnireu" >BACHILLERATO UNIREU</a>
                                <a class="dropdown-item" href="ofertaAcademica" >OFERTA ACADÉMICA</a>
                                <a class="dropdown-item" href="contactoBachillerato" >CONTACTO</a>
                            </div>
                            
                            
                        </li> -->
                        
                    </ul>
                </div>
            </nav>

          </div>
          <!--
          <div class="ml-auto">
            <div class="social-wrap">
              <a href="#"><span class="icon-facebook"></span></a>
              <a href="#"><span class="icon-twitter"></span></a>
              <a href="#"><span class="icon-instagram"></span></a>

              <a href="#" class="d-inline-block d-lg-none site-menu-toggle js-menu-toggle text-black"><span
                class="icon-menu h3"></span></a>
            </div>
          </div>
          -->
        </div>
      </div>
    </header>


    
    <?php
    $funcion = $_GET["funcion"] ?? "INICIO"; // Si no viene, toma "INICIO" por defecto
$action  = $_GET["action"] ?? ""; 
   {
      echo '<div class="site-section ftco-subscribe-1 site-blocks-cover pb-4" style="background-image: url('.'View/images/Planteles/iesco.JPG'.')">
        <div class="container">
          <div class="row align-items-end">
            <div class="col-lg-12">
              <br>
              <h2 class="mb-0"><?php echo htmlspecialchars($funcion); ?></h2>
              <br>
            </div>
          </div>
        </div>
    </div>
    <div class="custom-breadcrumns border-bottom">
      <div class="container">

        <a href="#">INICIO <span class="mx-3 icon-keyboard_arrow_right"></span><span class="current">'.($_GET["funcion"] ?? "Página").'</span></a>
         
        
      </div>
   </div>';
    }
    ?>
    
      

    <?php
    $reu = new OficialReu();
    $reu -> enlacesPaginasReu();
    ?> 
    <!-- // 05 - Block -->
  
   
    <div class="site-section ftco-subscribe-1" style="background-image: url('View/images/bg_1.jpg')">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-7">
            <h2>BOLSA DE TRABAJO</h2>
            <p>Estas interesado en formar parte de nuestro equipo de trabajo, enviános tu currículum.</p>
          </div>
          <div class="col-lg-5">
            <form action="" class="d-flex">
              
              <a class="btn btn-primary rounded py-3 px-4" href="index.php?action=regVacantes&funcion=REGISTRO PARA VACANTES" type="submit">Enviar</a>
            </form>
          </div>
        </div>
      </div>
    </div> 


    <div class="footer">
      <div class="container">
        <div class="col-12">
            <div class="copyright">
                <p>
                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    Copyright &copy;<script>document.write(new Date().getFullYear());</script> Todos los derechos reservados. | REU |<a href="index.php?action=aviso_de_privacidad&funcion=POLÍTICA DE PRIVACIDAD Y MANEJO DE DATOS PERSONALES" target="_blank" >AVISO DE PRIVACIDAD <i class="icon-heart" aria-hidden="true"></i>   </a>
                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    </p>
            </div>
          </div>
      </div>
    </div>
    

  </div>
  <!-- .site-wrap -->


  <!-- loader -->
  <div id="loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#51be78"/></svg></div>

  <script src="View/js/jquery-3.3.1.min.js"></script>
  <script src="View/js/jquery-migrate-3.0.1.min.js"></script>
  <script src="View/js/jquery-ui.js"></script>
  <script src="View/js/popper.min.js"></script>
  <script src="View/js/bootstrap.min.js"></script>
  <script src="View/js/owl.carousel.min.js"></script>
  <script src="View/js/jquery.stellar.min.js"></script>
  <script src="View/js/jquery.countdown.min.js"></script>
  <script src="View/js/bootstrap-datepicker.min.js"></script>
  <script src="View/js/jquery.easing.1.3.js"></script>
  <script src="View/js/aos.js"></script>
  <script src="View/js/jquery.fancybox.min.js"></script>
  <script src="View/js/jquery.sticky.js"></script>
  <script src="View/js/jquery.mb.YTPlayer.min.js"></script>
  <script>
    $('#myCollapsible').collapse({
      toggle: false
    })
  </script>
  <script src="View/js/main.js"></script>
  <script language="javascript">
    $(document).ready(function(){
       $("#plantel").change(function () {
               $("#plantel option:selected").each(function () {
                elegido=$(this).val();
                $.post("Controller/licenciatura.php", { elegido: elegido }, function(data){
                $("#licenciatura").html(data);
                });            
            });
       })
    });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
<script>
try {
  fetch(new Request("https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js", { method: 'HEAD', mode: 'no-cors' })).then(function(response) {
    return true;
  }).catch(function(e) {
    var carbonScript = document.createElement("script");
    carbonScript.src = "//cdn.carbonads.com/carbon.js?serve=CE7DC2JW&placement=wwwcssscriptcom";
    carbonScript.id = "_carbonads_js";
    document.getElementById("carbon-block").appendChild(carbonScript);
  });
} catch (error) {
  console.log(error);
}
</script>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-LLWL5N9CSM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-LLWL5N9CSM');
</script>
<script type="text/javascript">
  $(function () {
  $('[data-toggle="tooltip"]').tooltip()
})
</script>



 <!-- VENTANA MODAL DE INICIO DE SESION PARA EL PERSONAL ADMINISTRATIVO, EMPRESA Y POSTULANTES/EGRESADOS-->
<div class="modal fade" id="loginAdminModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-top: 5px solid #B1893F; border-radius: 10px;">

      <div class="modal-header">
        <h5 class="modal-title" style="color: #001B3D; font-weight: bold;">
          Datos de Acceso:
        </h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>

      <form action="login_proceso.php" method="POST">

        <div class="modal-body p-4 text-center">

        <?php
        if(isset($_SESSION['login_error'])){
            echo '<div class="alert alert-danger">'.$_SESSION['login_error'].'</div>';
            unset($_SESSION['login_error']);
        }
        ?>

        <img src="View/images/logo4.png" width="180" class="mb-4" alt="Logo">

        <div class="form-group text-left">
            <label style="font-weight:600;">Correo:</label>
            <input type="email" name="email" class="form-control" placeholder="Ingresa tu usuario" required>
        </div>

        <div class="form-group text-left mt-3">
          <label style="font-weight:600;">Contraseña:</label>
          <div class="input-group">
              <input type="password" name="password" id="password" class="form-control" placeholder="Ingresa tu contraseña" required>
              <div class="input-group-append">
                  <button class="btn btn-outline-secondary" type="button" onclick="mostrarPassword()">
                      <i id="icono-ojo" class="fas fa-eye"></i>
                  </button>
              </div>
          </div>
      </div>
<!-- ENLACE DE RECUPERACIÓN AGREGADO -->
          <div class="text-right mt-2">
            <a href="#" data-toggle="modal" data-target="#recuperarPassModal" data-dismiss="modal" 
               style="color: #B1893F; font-size: 14px; text-decoration: none; font-weight: 600;">
                ¿Olvidaste tu contraseña?
            </a>
          </div>
        </div>

        <div class="modal-footer border-0">
            <button type="submit" class="btn btn-block text-white"
            style="background-color:#001B3D;font-weight:bold;border-radius:5px;">
                INGRESAR AL PANEL
            </button>
        </div>

      </form>

    </div>
  </div>
</div>
<!-- MODAL RECUPERAR CONTRASEÑA -->
<div class="modal fade" id="recuperarPassModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-top: 5px solid #B1893F; border-radius: 10px;">
      
      <div class="modal-header">
        <h5 class="modal-title" style="color: #001B3D; font-weight: bold;">Recuperar Acceso</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>

      <form action="index.php?action=recuperar_password" method="POST">
        
        <div class="modal-body p-4">
          <p class="text-muted text-center">Selecciona tu perfil e ingresa tu correo para recibir una nueva contraseña provisional.</p>

          <!-- SELECCIÓN DE TIPO DE USUARIO -->
          <div class="form-group">
            <label style="font-weight:600;">¿Eres Empresa o Egresado?</label>
            <select name="tipo_usuario" class="form-control" style="border: 1px solid #ced4da;" required>
                <option value="" selected disabled>Selecciona una opción</option>
                <option value="egresado">Soy Egresado</option>
                <option value="empresa">Soy Empresa</option>
            </select>
          </div>

          <!-- CAMPO DE CORREO -->
          <div class="form-group mt-3">
            <label style="font-weight:600;">Correo registrado:</label>
            <input type="email" name="correo_recuperacion" class="form-control" placeholder="ejemplo@correo.com" required>
          </div>
        </div>

        <div class="modal-footer border-0">
          <button type="submit" class="btn btn-block text-white" style="background-color:#B1893F; font-weight:bold; border-radius: 5px;">
            ENVIAR CONTRASEÑA
          </button>
        </div>

      </form>
    </div>
  </div>
</div>


<script>
function mostrarPassword() {
    var cambio = document.getElementById("password");
    var icono = document.getElementById("icono-ojo");

    if (cambio.type == "password") {
        cambio.type = "text";
        // Cambia el icono a un ojo con una raya (ojo-slash)
        icono.classList.remove('fa-eye');
        icono.classList.add('fa-eye-slash');
    } else {
        cambio.type = "password";
        // Regresa al icono original
        icono.classList.remove('fa-eye-slash');
        icono.classList.add('fa-eye');
    }
}
</script>



</body>
</html>
<?php if(isset($_SESSION['login_error'])): ?>
  <div class="alert alert-danger text-center">
    <?php 
      echo $_SESSION['login_error']; 
      unset($_SESSION['login_error']); 
    ?>
  </div>
<?php endif; ?>


<?php
if(isset($_GET["action"])){
    if($_GET["action"] == "OkAdmisiones"){
          echo '<script>alert("Datos registrados de manera correcta.");</script>';
          echo '<script> window.location="index.php?action=inicio&funcion=INICIO";</script>';
    }   
    elseif($_GET["action"] == "ErrorAdmisiones"){
          echo '<script>alert("Error, no se pudo enviar los datos.");</script>';
          echo '<script> window.location="index.php?action=inicio&funcion=INICIO";</script>';
    }
    elseif($_GET["action"] == "ErrorEmail"){
          echo '<script>alert("Error, Ingrese un email vàlido.");</script>';
          echo '<script> window.location="index.php?action=inicio&funcion=INICIO";</script>';
    }
    elseif($_GET["action"] == "ErrorNombre"){
          echo '<script>alert("Error, Ingrese un Nombre vàlido.");</script>';
          echo '<script> window.location="index.php?action=inicio&funcion=INICIO";</script>';
    }
    elseif($_GET["action"] == "ErrorApellidos"){
          echo '<script>alert("Error, Ingrese Apellidos vàlidos.");</script>';
          echo '<script> window.location="index.php?action=inicio&funcion=INICIO";</script>';
    }
    elseif($_GET["action"] == "ErrorTelefono"){
          echo '<script>alert("Error, Ingrese un nùmero de Telèfono vàlidos.");</script>';
          echo '<script> window.location="index.php?action=inicio&funcion=INICIO";</script>';
    }
    elseif($_GET["action"] == "ErrorNacimiento"){
          echo '<script>alert("Error, Ingrese un formato de Fecha de Nacimiento vàlidos.");</script>';
          echo '<script> window.location="index.php?action=inicio&funcion=INICIO";</script>';
    }
    elseif($_GET["action"] == "ErrorNombreEscuela"){
          echo '<script>alert("Error, Ingrese un formato de nombre correcto.");</script>';
          echo '<script> window.location="index.php?action=inicio&funcion=INICIO";</script>';
    }
    elseif($_GET["action"] == "OkVacante"){
          echo '<script>alert("Su información fue enviado de manera correcto, en breve será contactado.");</script>';
          echo '<script> window.location="index.php?action=inicio&funcion=INICIO";</script>';
    }
    elseif($_GET["action"] == "ErrorVacante"){
          echo '<script>alert("Error, hubo un error al enviar su información, intente otra vez por favor.");</script>';
          echo '<script> window.location="index.php?action=inicio&funcion=INICIO";</script>';
    }
    elseif($_GET["action"] == "ErrorVacante"){
          echo '<script>alert("Error, hubo un error al enviar su información, intente otra vez por favor.");</script>';
          echo '<script> window.location="index.php?action=inicio&funcion=INICIO";</script>';
    }
    elseif($_GET["action"] == "errorTest"){
          echo '<script>alert("Hubo un error con el test, vuelva intentarlo por favor.");</script>';
          echo '<script> window.location="index.php?action=inicio&funcion=INICIO";</script>';
    }
    
}