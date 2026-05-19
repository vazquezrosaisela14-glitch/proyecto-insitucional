    <div class="site-section">
        <div class="container">
            <div class="row mb-12">                 
                <div class="col-lg-12 ml-auto align-self-center">
                                     
                                                                                        
                                                <strong><p><strong class="text-black d-block">¿Sabías que UNIREU ofrece becas para ayudarte a cumplir tus sueños académicos?<br>Gracias a nuestro programa de becas, tendrás la oportunidad de acceder a una educación de calidad sin preocuparte por los costos.  </strong> </p></strong>      
                                                <strong><p><strong class="text-black d-block">¿Qué becas están disponibles?</strong> </p></strong>                     
                                                <p style="text-align: justify;font-size: 20px; color: #000;"> </p>
                                                
                                                <strong><p><strong class="text-black d-block" style="text-align: justify;font-size: 22px; color: #000;">BECA POR PARENTESCO</strong> </p> </strong>                      
                                                <p style="text-align: justify;font-size: 20px; color: #000;">La beca se otorga automáticamente cuando se inscriben dos o más hermanos, hijos(as), padre y/o madre, o esposos, que se encuentren inscritos en cualquier licenciatura, ya sea en el mismo o en diferente plantel del Sistema Educativo INREU.</p>

                                                <strong><p><strong class="text-black d-block" style="text-align: justify;font-size: 22px; color: #000;">BECA POR EXCELENCIA ACADÉMICA</strong> </p> </strong>                      
                                                <p style="text-align: justify;font-size: 20px; color: #000;"> La beca está dirigida a estudiantes que han logrado destacar académicamente con un promedio no menor a nueve punto cero (9.0), misma que se otorga apartir del tercer semestre, en tanto que el alumno no presente examenes extraordinarios.</p>

                                                <strong><p><strong class="text-black d-block" style="text-align: justify;font-size: 24px; color: #000;">BECA ECONÓMICA</strong> </p> </strong>                      
                                                <p style="text-align: justify;font-size: 23px; color: #000;">En esta beca se realiza un estudio socioeconómico, para determinar la necesidad del alumno y en base a ello será el porcentaje que se le asigne.</p>

                                                <strong><p><strong class="text-black d-block" style="text-align: justify;font-size: 22px; color: #000;">BECA POR DEFUNCIÓN</strong> </p> </strong>                      
                                                <p style="text-align: justify;font-size: 20px; color: #000;">Se otorga automáticamente, cuando el tutor de un alumno perteneciente al Sistema Educativo REU, llegara a fallecer.

</p>

                                                <strong><p><strong class="text-black d-block" style="text-align: justify;font-size: 22px; color: #000;">BECA IEBO</strong> </p> </strong>                      
                                                <p style="text-align: justify;font-size: 20px; color: #000;">El 16 de Marzo de 2016, mediante un convenio de colaboración firmado entre el Instituto de Estudios de Bachillerato del Estado de Oaxaca (IEBO) y la Red de Escuelas Universitarias del Sureste S.C., se acordó otorgar esta beca a todos los jóvenes egresados de cualquier plantel IEBO que estén interesados en cursar una carrera profesional en el Sistema Educativo REU.</p>

                                                <strong><p><strong class="text-black d-block" style="text-align: justify;font-size: 22px; color: #000;">BECA CONAFE</strong> </p> </strong>                      
                                                <p style="text-align: justify;font-size: 20px; color: #000;">Esta beca se otorga a todos los jóvenes que hayan presentado sus servicios en el Consejo Nacional de Fomento Educativo (CONAFE) y estén interesados en cursar una carrera profesional en nuestro Sistema Educativo REU.</p>
                </div>
            </div>      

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
     <?php
              include "FrmRegistro.php"; 
            ?>
<?php 
$ingreso = new OficialReu();
$ingreso -> registroAdmisiones(); 
