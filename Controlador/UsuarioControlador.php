<?php
require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../modelo/usuario.php";

class UsuarioController{

    private $modelusuario;

    public function __construct(){
       $this->modelusuario = new Usuario();
    }


    public function validarusu(){
        if($_SERVER['REQUEST_METHOD']==='POST'){
           
            $usuario = $this->modelusuario->login($_POST['email'],$_POST['contraseña']);

            if($usuario){
                session_start();
                $_SESSION['usuario']=$usuario;
                header("Location: ../vista/perfil.php");
            }else{
                echo "credencial no validas";
                header("Location: ../vista/login.php");
            }

        }else{
            header("Location: ../vista/view/login.php");
        }
    }

    public function cerrarsesion(){
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $nombre = $_POST['nombre'];
            $apellido = $_POST['APELLIDO'];
            $email = $_POST['email'];
            $password = $_POST['contraseña'];
            $rol = $_POST['rolusu'];
            $telefono = $_POST['telefono'];

            $usuario = new Usuario();
            $usuario->crearusuarios($nombre,$apellido,$email,$password,$rol,$telefono);

            header("location: ../vista/view/perfil.php");
        }

    }
}
$objeto = new UsuarioController();
$objeto->validarusu();

?>