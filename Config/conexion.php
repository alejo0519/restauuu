<?php
//definimos una clase 
class Database{
//definimos unos tributos
   private static $host = "localhost";
   private static $dbname = "restau";
   private static $username="admin1";
   private static $password="123456789";
   private static $charset = "utf8mb4";
   private static $pdo = null;
 
   private function __construct()
   {

   }
   public static function connect(){
    if(self::$pdo === null){
        try{
          $dn = "mysql:host=".self::$host. ";dbname=". self::$dbname . ";charset=".self::$charset;
          self::$pdo = new PDO($dn,self::$username,self::$password);
          self::$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
          
        }catch(PDOException $e){
          die("Motherfuckin die".$e->getMessage());
          
 
        }
    }
    return self::$pdo;
   }
}
?>