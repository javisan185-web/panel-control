<?php
session_start();

if($_POST['usuario']=='pepe' && $_POST['password']=='1234'){
    $_SESSION['usuario']=$_POST['usuario'];
    // Guardamos el momento del login (hora de España) para mostrarlo en la página principal
    date_default_timezone_set('Europe/Madrid');
    $_SESSION['inicio_sesion']=date('d/m/Y H:i:s');
    header('Location: principal.php');
}else{
    $_SESSION['mensaje']='El usuario y/o la contraseña no son correctos';
    header('Location: index.php');
}
