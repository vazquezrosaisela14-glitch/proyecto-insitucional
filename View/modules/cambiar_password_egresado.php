<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="p-4 p-md-5 bg-white shadow-sm"
                 style="border-radius: 15px; border: 1px solid #eee;">
                <!-- ENCABEZADO EGRESADO-->
                <div style="
                    background-color:#001B3D;
                    padding:20px;
                    border-radius:10px;
                    text-align:center;
                    margin-bottom:30px;">
                    <h2 style="
                        color:#fff;
                        margin:0;
                        font-size:30px;
                        font-weight:bold;">
                        Actualizar Contraseña
                    </h2>
                    <p style="
                        color:#ddd;
                        margin-top:10px;
                        margin-bottom:0;
                        font-size:15px;">
                        Por seguridad debes cambiar tu contraseña provisional
                    </p>
                </div>
                <!-- FORMULARIO -->
                <form method="POST">
                   <div class="form-group mb-4">
                        <label style="
                            font-weight:600;
                            color:#001B3D;">
                            Nueva Contraseña
                        </label>
                       <div class="input-group">
                        <input type="password"
                            name="nuevaPassword"
                            id="nuevaPassword"
                            class="form-control"
                            style="height:50px; border-radius:8px 0 0 8px;"
                            required>
                        <div class="input-group-append">
                            <button type="button"
                                    class="btn btn-outline-secondary d-flex align-items-center"
                                    onclick="togglePassword('nuevaPassword', this)"
                                    style="border-radius:0 8px 8px 0; height:50px;">
                                👁
                            </button>
                        </div>
                    </div>                       
                    </div>
                    <div class="form-group mb-4">
                        <label style="
                            font-weight:600;
                            color:#001B3D;">
                            Confirmar Contraseña
                        </label>
                       <div class="input-group">
                    <input type="password"
                        name="confirmarPassword"
                        id="confirmarPassword"
                        class="form-control"
                        style="height:50px; border-radius:8px 0 0 8px;"
                        required>
                    <div class="input-group-append">
                        <button type="button"
                                class="btn btn-outline-secondary"
                                onclick="togglePassword('confirmarPassword', this)"
                                style="border-radius:0 8px 8px 0;">
                            👁
                        </button>
                    </div>
                </div>
                    </div>
                    <button type="submit"
                            name="btnCambiar"
                            class="btn btn-warning btn-block"
                            style="
                                background:#f5a425;
                                border:none;
                                height:50px;
                                font-size:18px;
                                font-weight:bold;
                                border-radius:8px;">
                        Actualizar y Entrar
                    </button>
                </form>
                <?php
                    $cambio = new OficialReu();
                    $cambio->ctrActualizarPasswordEgresado();
                ?>
            </div>
        </div>
   </div>
</div>
<script>
function togglePassword(id, boton){
    let input = document.getElementById(id);
    if(input.type === "password"){
        input.type = "text";
        boton.innerHTML = "🙈";
    }else{
        input.type = "password";
        boton.innerHTML = "👁";
    }
}
</script>