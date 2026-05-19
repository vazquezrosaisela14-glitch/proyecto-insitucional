<?php
// Esta es la estructura base que viste en tu captura
$html_base = '
<div style="font-family: sans-serif; text-align: center; color: #333;">
    <img src="https://tu-dominio.com/logo_unireu.png" width="300" style="margin-bottom: 20px;">
    
    <div style="background: #002147; color: white; padding: 15px; font-weight: bold; font-size: 20px;">
        {{TITULO_AZUL}}
    </div>

    <h2 style="margin-top: 30px;">Hola!! <span style="color: #444;">{{NOMBRE}}</span></h2>
    
    <div style="font-size: 18px; line-height: 1.6;">
        {{CONTENIDO_DINAMICO}}
    </div>

    <p style="color: #888; font-size: 14px; margin-top: 40px;">
        Estamos felices de acompañarte en tu proceso profesional. <br>
        <b>Siempre estaremos a un mensaje de distancia para ayudarte.</b>
    </p>
</div>';