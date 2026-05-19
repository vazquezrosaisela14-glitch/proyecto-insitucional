   <div class="site-section">
        <div class="container">
            <div class="row mb-5">
          
          <div class="col-lg-12">
            <h2 class="section-title-underline">
              <center><span>¡REGÍSTRATE Y OBTÉN UNA PROMOCIÓN ESPECIAL!</span></center> 
            </h2>
          </div>
          
    </div>
    <form method="post">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label for="fname" style="text-align: justify;font-size: 20px; color: #000;">Nombre</label>
                    <input type="text" name="nombre" id="fname" maxlength="50" minlength="20" pattern = "^[a-zA-Z ]+$" class="form-control form-control-lg" onkeyup="javascript:this.value=this.value.toUpperCase()" required >
                </div>
                <div class="col-md-6 form-group">
                    <label for="lname" style="text-align: justify;font-size: 20px; color: #000;">Apellidos</label>
                    <input type="text" name="ape" maxlength="50" minlength="20" id="lname" pattern = "^[a-zA-Z ]+$" class="form-control form-control-lg" onkeyup="javascript:this.value=this.value.toUpperCase()" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label for="eaddress" style="text-align: justify;font-size: 20px; color: #000;">Correo electrónico</label>
                    <input type="email" name="email" id="eaddress" class="form-control form-control-lg" required maxlength="50" >
                </div>
                <div class="col-md-6 form-group">
                    <label for="tel" style="text-align: justify;font-size: 20px; color: #000;">Teléfono</label>
                    <input type="text" name="telefono" maxlength="10" id="tel" class="form-control form-control-lg" pattern="[0-9]{10}" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label for="eaddress" style="text-align: justify;font-size: 20px; color: #000;">Fecha de nacimiento</label>
                    <input type="date" name="nacimiento" required id="eaddress" class="form-control form-control-lg">
                </div>
                <div class="col-md-6 form-group">
                    <label for="tel" style="text-align: justify;font-size: 20px; color: #000;">Sexo</label>
                    <select id="tel" name="sexo" required class="form-control form-control-lg">
                        <option value="">Elige una opción</option>
                        <option value="FEMENINO">Femenino</option>
                        <option value="MASCULINO">Masculino</option>
                        <option value="NO APLICA">Quisiera no decirlo</option>
                    </select>    
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label for="eaddress" style="text-align: justify;font-size: 20px; color: #000;">Plantel Interesado</label>
                    <select  required name="plantel" id="plantel" class="form-control form-control-lg" required>
                        <option value="">Selecciona un plantel</option>
                        <option value="10300">POCHUTLA</option>
                        <option value="10100">PINOTEPA NACIONAL</option>
                        <option value="10200">PUERTO ESCONDIDO</option>
                        <option value="10400">HUATULCO</option>
                        <option value="10500">MIAHUATLÁN</option>
                        <option value="10600">TLAXIACO</option>
                        <option value="10700">LOMA BONITA</option>
                        <option value="10800">OAXACA DE JUÁREZ</option> 
                              
                  </select>
                    
                </div>
                <div class="col-md-6 form-group">
                    <label for="tel" style="text-align: justify;font-size: 20px; color: #000;">Licenciatura</label>
                    <select required name="licenciatura" id="licenciatura" class="form-control form-control-lg">
                        <option value="">Selecciona una Licenciatura</option>
                                     
                    </select>
                </div>
            </div>
            <div class="row">
               <div class="col-md-12 form-group">
                    <label for="eaddress" style="text-align: justify;font-size: 20px; color: #000;">Por que medio se entero de la Universidad Unireu</label>
                    <select  required name="fuente" class="form-control form-control-lg" required>
                        <option value="">Selecciona una opciòn</option>
                        <option value="Facebookb">Facebook</option>
                        <option value="TikTok">TikTok</option>
                        <option value="Instagram">Instagram</option>
                        <option value="Radio">Radio</option>
                        <option value="Volante">Volante</option>
                        <option value="Espectaculares">Espectaculares</option>
                        <option value="Autobuses">Autobuses</option>
                        <option value="Google">Google</option> 
                        <option value="Recomendaciòn: Amigos/Familiares">Recomendaciòn: Amigos/Familiares</option>                   
                  </select>
                    
                </div>
            </div>
             
            <br>

            <div class="row">
                
                    <input type="submit" name="guardarAdmisiones" value="ENVIAR INFORMACIÓN" class="btn btn-primary btn-lg px-5 col-lg-12">
                 
            </div>
            </form>
        </div>
    </div>