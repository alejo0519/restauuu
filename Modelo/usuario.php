<?php
require_once __DIR__ . "/../config/conexion.php";
class Usuario{

     private $db;  

    public function __construct(){
      $this->db=Database::connect();

    }

    public function obtenerUsuario($email)
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
        $consul = $this->db->prepare($sql);
        $consul->execute([":email"=>$email]);

        return $consul->fetch();

    }
    public function login($email,$pass){
        $usuario = $this->obtenerUsuario($email);
        if($usuario && password_verify($pass,$usuario['contraseña'])){
              return $usuario;
        }
        return false;

    }

    public function listarusuarios(){
        $stmt = $this->db_>query("SELECT * FROM usuario");
    return $stmt->fetchAll(); // esto siempre devuelve el array

    }
    public function crearUsuarios($nombre,$apelllido){
        $pass = password_hash($pass, PASSWORD_BCRYPT);
        $sql= "INSERT INTO usuario(nombre)values(:nombre, :apellido, :email, pass, :rol, :telefono)";
        $consul = $this->db->prepare($sql);
        return $consul->execute([ ':nombre'=>$nombre,':apellido'=>$apellido,':email'=>$email,':contraseña'=>$hash,':rolusu'=>$rol,'telefono'=>$telefono]);

    }






}



?>

