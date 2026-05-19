<div class="site-section">
        <div class="container">
            
    <form method="post" enctype="multipart/form-data" >
            <div class="row">
                <div class="col-md-6 form-group">
                    <label for="fname" style="text-align: justify;font-size: 20px; color: #000;">Nombre</label>
                    <input type="text" name="nombre" id="fname" maxlength="100" minlength="20" pattern = "^[a-zA-Z ]+$" class="form-control form-control-lg" onkeyup="javascript:this.value=this.value.toUpperCase()" required >
                </div>
                <div class="col-md-6 form-group">
                    <label for="tel" style="text-align: justify;font-size: 20px; color: #000;">Teléfono</label>
                    <input type="text" name="telefono" maxlength="10" id="tel" class="form-control form-control-lg" pattern="[0-9]{10}" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label for="eaddress" style="text-align: justify;font-size: 20px; color: #000;">Correo electrónico</label>
                    <input type="email" name="email" id="eaddress" class="form-control form-control-lg" required maxlength="50" >
                </div>
                <div class="col-md-6 form-group">
                    <label for="tel" style="text-align: justify;font-size: 20px; color: #000;">Lugar de residencia</label>
                    <select  required name="residencia" id="plantel" class="form-control form-control-lg" required>
                        <option value="">Selecciona una opción</option>
                        <option value="POCHUTLA">POCHUTLA</option>
                        <option value="PINOTEPA NACIONAL">PINOTEPA NACIONAL</option>
                        <option value="PUERTO ESCONDIDO">PUERTO ESCONDIDO</option>
                        <option value="HUATULCO">HUATULCO</option>
                        <option value="MIAHUATLÁN">MIAHUATLÁN</option>
                        <option value="TLAXIACO">TLAXIACO</option>
                        <option value="LOMA BONITA">LOMA BONITA</option>
                        <option value="OAXACA DE JUÁREZ">OAXACA DE JUÁREZ</option> 
                    </select>          
                </div>
                
            </div>
            

             
            <div class="row">
               <div class="col-md-12 form-group">
                    <label for="eaddress" style="text-align: justify;font-size: 20px; color: #000;">Cargue su currículum en formato PDF</label>
                    <input type="file" name="vacante" class="form-control form-control-lg" placeholder="Selecciona su archivo" accept="application/pdf" required>
                    
                </div>
            </div>
             
            <br>

            <div class="row">
                
                    <input type="submit" name="guardarVacantes" value="ENVIAR INFORMACIÓN" class="btn btn-primary btn-lg px-5 col-lg-12">
                 
            </div>
            </form>
        </div>
    </div>
<?php
$ingreso = new OficialReu();
$ingreso -> registroVacantes(); 
if(isset($_GET["action"])){
    if($_GET["action"] == "OkVacante"){
          echo '<script>alert("Datos registrados de manera correcta, a la brevedad nos comunicaremos con usted.");</script>';
          echo '<script> window.location="vacantes";</script>';
    }   
    elseif($_GET["action"] == "ErrorVacante"){
          echo '<script>alert("Error, no se pudo enviar los datos.");</script>';
          echo '<script> window.location="vacantes";</script>';
    }
 }     