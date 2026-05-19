<?php
$options="";
if ($_POST["elegido"]=="10300") {
    $options= '
    <option value="10">ADMINISTRACIÓN</option>
    <option value="10">GASTRONOMÍA</option>
    <option value="16">DERECHO</option>
    <option value="15">CULTURA FÍSICA Y DEPORTES</option>
    <option value="18">INFORMÁTICA</option>
    <option value="22">ING. SISTEMAS COMPUTACIONALES</option>
    <option value="20">PEDAGOGÍA</option>
   
    ';    
}
if ($_POST["elegido"]=="10100") {
    $options= '
    <option value="10">ADMINISTRACIÓN</option>
    <option value="11">ARQUITECTURA</option>
    <option value="16">DERECHO</option>
    <option value="17">DISEÑO GRÁFICO</option>
    <option value="14">CRIMINOLOGÍA Y CRIMINALÍSTICA</option>
    <option value="20">PEDAGOGÍA</option>
    <option value="21">PSICOLOGÍA</option>
    ';    
}
if ($_POST["elegido"]=="10200") {
    $options= '
    <option value="10">ADMINISTRACIÓN</option>
    <option value="11">ARQUITECTURA</option>
    <option value="14">CRIMINOLOGÍA Y CRIMINALÍSTICA</option>
    <option value="16">DERECHO</option>
    <option value="12">COMUNICACIÓN</option>
    <option value="20">PEDAGOGÍA</option>
    <option value="18">INFORMÁTICA</option>
    
    
    ';    
}
if ($_POST["elegido"]=="10400") {
    $options= '
    <option value="10">ADMINISTRACIÓN</option>
    <option value="11">ARQUITECTURA</option>
    <option value="16">DERECHO</option>
    <option value="20">PEDAGOGÍA</option>
    <option value="18">INFORMÁTICA</option>
    ';    
}
if ($_POST["elegido"]=="10500") {
    $options= '
    <option value="10">ADMINISTRACIÓN</option>
    <option value="11">ARQUITECTURA</option>
    <option value="16">DERECHO</option>
    <option value="20">PEDAGOGÍA</option>
    <option value="22">ING. SISTEMAS COMPUTACIONALES</option>
    ';    
}
if ($_POST["elegido"]=="10600") {
    $options= '
    <option value="10">ADMINISTRACIÓN</option>
    <option value="11">ARQUITECTURA</option>
    <option value="13">CONTADURÍA</option>
    <option value="14">CRIMINOLOGÍA Y CRIMINALÍSTICA</option>
    <option value="16">DERECHO</option>
    <option value="20">PEDAGOGÍA</option>
    <option value="18">INFORMÁTICA</option>
    ';    
}
if ($_POST["elegido"]=="10700") {
    $options= '
    <option value="10">ADMINISTRACIÓN</option>
    <option value="11">ARQUITECTURA</option>
    <option value="16">DERECHO</option>
    <option value="20">PEDAGOGÍA</option>
    <option value="22">ING. SISTEMAS COMPUTACIONALES</option>

    ';    
}
if ($_POST["elegido"]=="10900") {
    $options= '
    <option value="10">ADMINISTRACIÓN</option>
    <option value="17">DISEÑO GRÁFICO</option>
    <option value="11">ARQUITECTURA</option>
    <option value="16">DERECHO</option>
    <option value="20">PEDAGOGÍA</option>
    <option value="22">ING. SISTEMAS COMPUTACIONALES</option>

    ';    
}
if ($_POST["elegido"]=="10800") {
    $options= '
    <option value="23">CRIMINOLOGÍA Y CRIMINALÍSTICA</option>
    <option value="24">SEGURIDAD PÚBLICA</option>
    <option value="10">ADMINISTRACIÓN</option>
    <option value="11">ARQUITECTURA</option>
    <option value="12">COMUNICACIÓN</option>
    <option value="16">DERECHO</option>
    <option value="20">PEDAGOGÍA</option>
    <option value="19">LENGUA INGLESA</option>
    <option value="25">MAESTRÍA EN DEFENSA FISCAL</option>
    
    ';    
}

echo $options;    
?>