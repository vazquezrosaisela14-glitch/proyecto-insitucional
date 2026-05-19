    <div class="site-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-1-item">
                        
                           
                           <h2 style="text-align: center;"><span style="font-size: 18px; text-align: center;">UBÍCA UN PLANTEL CERCA DE TÍ </span></h2>
                         
                        <figure class="thumnail">
                          <?php
                          include "carouselAdministracion.php"; 
                          ?>    
     
                        </figure>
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
                    <a href="https://api.whatsapp.com/send?phone=529511239660&text=Hola%21%20Quisiera%20m%C3%A1s%20informaci%C3%B3n%20sobre%20servicios%20." target="_blank" class="btn btn-primary rounded-0 px-4" style="background-color: #25d366; border-color: #25d366; border-radius: 20px !important;"><span style="color: #fff;"><span class="fa-brands fa-whatsapp fa-xl"></span> Contactanos por WhatsApp</span></a>
                </div>

                </div>

                <div class="col-lg-8 col-md-6 mb-8">
                    <div class="course-1-item">
                        <div class="site-section">
                                <div class="container">
                                    <div class="row">
                                        
                                        <div class="col-lg-12 ml-auto align-self-center">
                                                 
                                                
                                                <p><strong class="text-black d-block"> </strong> </p>                        
                                                <p style="text-align: justify;font-size: 20px; color: #000;"> El sistema de admisión de la Universidad REU tiene como objetivo primordial garantizar el ingreso de los aspirantes a las diferentes licenciaturas ofertadas por la institución, de acuerdo a lo estipulado en sus normas internas. Además, La Universidad REU te brinda la colegiatura más baja de todo el Estado en sus dos sistemas de estudio: Escolarizado, Mixto, Dominical y Ejecutivo. Para mayor información acude al campus de tu interés.</p>

                                                <p><strong class="text-black d-block" style="text-align: justify;font-size: 22px; color: #000;">¿QUÉ BENEFICIOS OBTENGO POR ESTUDIAR EN UNIREU?</strong> </p>                        
                                                <ol class="ul-check primary list-unstyled" style="text-align: justify;font-size: 20px; color: #000; font-weight: bold;">
                                                        <li>SIN COSTO DE INSCRIPCIÓN</li>
                                                        <li>SIN EXAMÉN DE ADMISIÓN</li>                                 
                                                        <li>OBTENER UNA BECA DURANTE TODA TU CARRERA UNIVERSITARIA</li>
                                                         
                                                </ol>

                                                <p><strong class="text-black d-block" style="text-align: justify;font-size: 22px; color: #000; ">¿COMO PUEDO INSCRIBIRME?</strong> </p>                        
                                                <ol class="ul-check primary list-unstyled" style="text-align: justify;font-size: 20px; color: #000; font-weight: bold;">
                                                        <li>ACTA DE NACIMIENTO (ORIGINAL Y DOS COPIAS)</li>
                                                        <li>CERTIFICADO DE SECUNDARIA Y BACHILLERATO (ORIGINAL Y DOS COPIAS)</li>
                                                        <li>INE (ORIGINAL Y DOS COPIAS)</li>
                                                        <li>COMPROBANTE DE DOMICILIO (DOS COPIAS)</li>
                                                        <li>CERTIFICADO MÉDICO (EMITIDA DE CUALQUIER INSTITUCIÓN, ORIGINAL Y DOS COPIAS)</li>
                                                        <li>6 FOTOGRAFÍA TAMAÑO INFANTIL (A COLOR CON FONDO BLANCO NO INSTANTANEA)</li> 
                                                        <li>CERTIFICADO DE VACUNACIÓN COVID-19</li>
                                                        <li>PAGO DE PAQUETE ESCOLAR (CONCEPTO QUE INCLUYE UNIFORME ESCOLAR, SEGURO MÈDICO ESCOLAR Y CREDENCIAL.)</li>
                                                </ol>   
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
                    <div class="site-section">
                        <div class="container">                            

                          <?php
                          include "opcion_ofertaAcademica.php"; 
                          ?>
                        </div>
                    </div>
               

<?php
include "FrmRegistro.php"; 
$ingreso = new OficialReu();
$ingreso -> registroAdmisiones(); 


