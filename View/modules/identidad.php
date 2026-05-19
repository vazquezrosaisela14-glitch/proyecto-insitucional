
    <div class="site-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-6 mb-lg-0 mb-4">
                    <img src="View/images/Identidad/Mision.jpg" alt="Image" class="img-fluid"> 
                </div>
                <div class="col-lg-5 ml-auto align-self-center">
                    <h2 class="section-title-underline mb-5"> 
                        <span>MISIÓN</span>
                    </h2>
                    <p style="text-align: justify; font-size: 22px; color: #000;">Contribuir al desarrollo económico, cultural, social y ecológico de nuestro país y nuestra entidad manteniendo una oferta educativa a nivel superior de calidad, enfocada a la divulgación científica, desarrollo tecnológico y cultural acorde a las necesidades sociales.</p>
                     
                </div>
            </div>
            <br>
            <br>
            <br>
            <br>
            <div class="row">
                    <div class="col-lg-6 order-1 order-lg-2 mb-4 mb-lg-0">
                        <img src="View/images/Identidad/Vision.jpg" alt="Image" class="img-fluid"> 
                    </div>
                    <div class="col-lg-5 mr-auto align-self-center order-2 order-lg-1">
                        <h2 class="section-title-underline mb-5">
                            <span>VISÍON</span>
                        </h2>
                        <p style="text-align: justify;font-size: 22px; color: #000;">Consolidarnos como una institución educativa con altos estándares en su función de enseñanza, investigación, desarrollo tecnológico y divulgación de la cultura; permitiendo niveles de desarrollo integrales en estudiantes, docentes y directivos así mismo contar con la infraestructura más apropiada para sus actividades educativas.</p>
                    </div>
                </div>
                <br>
                <br>
                <br>
                <br>
                <div class="row mb-5">
                <div class="col-lg-6 mb-lg-0 mb-4">
                    <img src="View/images/Identidad/Valores.jpg" alt="Image" class="img-fluid"> 
                </div>
                <div class="col-lg-5 ml-auto align-self-center">
                    <h2 class="section-title-underline mb-5">
                        <span>NUESTROS VALORES</span>
                    </h2>
                    <p style="text-align: justify;font-size: 22px; color: #000;">En UNIREU tenemos como base el fortalecimiento de valores educativos, sociales y culturales como:</p>
                     
                      
                    <ol class="ul-check primary list-unstyled" style="color: #000;">
                        <li>Fraternidad</li>
                        <li>Progreso Científico </li>
                        <li>Comunidad</li>
                        <li>Certificate of Good Moral Characte</li>
                        <li>Libertad de Expresión</li>
                        <li>Equidad de Género</li>
                    </ol>
                </div>
            </div>

    <div class="site-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-1-item">
                         
                        <div class="course-1-content pb-4">
                        <h2><span style="font-size: 22px;">¿Tienes dudas sobre qué estudiar? </span>Realiza nuestro test de Orientación Vocacional ahora mismo.</h2>
                         
                        <p class="desc mb-4">Conoce qué profesión es la ideal para ti con nuestro test gratuito.</p>
                        <p><a href="index.php?action=testVocacionalUnireu&funcion=TEST VOCACIONAL UNIREU" class="btn btn-primary rounded-0 px-4">Realizar Test Vocacional</a></p>
                        </div>
                    </div>
                    <br><center>
                            <div class="section-heading">
                                 <h4 style="color: #f5a425">Linea directa sin costo</h4>
                                 <h2 class="section-title-underline">
                                   <span><img src="View/images/phone.png" alt="Image" width="15%" class="img-fluid">&nbsp;800 849  9149</span> 
                                </h2>
                                 <h1 class="text-black"><a href="#" class="small mr-6" style="color: #07092b;"> </a>  </h1>                            
                            </div>
                        </center><br><br>
                <div class="course-1-content pb-4">
                    <div class="category"><h3>¡Platica con nosotros!</h3>
                    <p>Nuestro equipo está aquí para orientarte en tu proceso de admisión.</p></div>
                    <a href="https://api.whatsapp.com/send?phone=529511239660&text=Hola%21%20Quisiera%20m%C3%A1s%20informaci%C3%B3n%20sobre%20servicios%20." target="_blank" class="btn btn-primary rounded-0 px-4" style="background-color: #25d366; border-color: #25d366; border-radius: 20px !important;"><span style="color: #fff;"><span class="icon-whatsapp mr-2"></span>Contactanos por WhatsApp</span></a>
                </div>
                    
                </div>

                <div class="col-lg-8 col-md-6 mb-8">
                    <div class="site-section">
                        <div class="container">                            

                          <?php
                          include "opcion_ofertaAcademica.php"; 
                          ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
     <?php
              include "FrmRegistro.php"; 
           


$ingreso = new OficialReu();
$ingreso -> registroAdmisiones(); 
if(isset($_GET["action"])){
    if($_GET["action"] == "OkAdmisiones"){
          echo '<script>alert("SUS DATOS FUERON ENVIADOS DE MANERA CORRECTA, GRACIAS POR SU REGISTRO.");</script>';
    }      
    elseif($_GET["action"] == "ErrorAdmisiones"){
          echo '<script>alert("ERROR AL ENVIAR SU INFORMACIÓN, INTENTE OTRA VEZ.");</script>';
          
    }
 }
