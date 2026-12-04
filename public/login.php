<?php
session_start();

if($_POST['usuario']=='pepe' && $_POST['password']=='1234'){
    $_SESSION['usuario']=$_POST['usuario'];
    header('Location: principal.php');
}else{
    $_SESSION['mensaje']='El usuario y/o la contraseña no son correctos';
    header('Location: index.php');
}
