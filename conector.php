<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class claseConexionCRUD {

    private $host = "localhost";
    private $usuario = "root";
    private $password = "NuevaContraseña";
    private $bd = "ask_db";
    private $puerto = 3306;
    private $conexion;

 
    public function __construct()
    {
        $this->conexion = new mysqli(
            $this->host,
            $this->usuario,
            $this->password,
            $this->bd,
            $this->puerto
        );

        if ($this->conexion->connect_error) {
            die("Error de conexión: " . $this->conexion->connect_error);
        }
    }
public function login($usuario, $password){

    // Consulta SQL que busca un usuario en la base de datos
    // Compara el nombre y la contraseña ingresados
    $sql = "SELECT * FROM users 
            WHERE nombre='$usuario' AND contrasena='$password'";

    // Ejecuta la consulta en la base de datos
    // $this->conexion es la conexión (MySQLi o PDO)
    // query() ejecuta el SQL y devuelve el resultado
    return $this->conexion->query($sql);
}
  
    public function obtenerTodo($tabla)
    {
        return $this->conexion->query("select*from $tabla");
    }


    public function insertarDato($tabla, $campos,  $valores)
    {
        $campos = implode(", ", $campos);   //implode une los elementos del array en una sola cadena de carac.
        $valores = "'" . implode("','", $valores) . "'";    //formato texto en sql
        $datos = "insert into $tabla ($campos) values ($valores)";
        return $this->conexion->query($datos);
    }


    public function eliminarDato($tabla, $campoId, $valorId)
    {
        return $this->conexion->query(
            "delete from $tabla where $campoId = $valorId"
        );
    }

 
    public function seleccionarDato($tabla, $campoId, $valorId)
    {
        return $this->conexion->query(
            "select * from $tabla where $campoId = $valorId"
        );
    }

     public function modificarDato($tabla, $camValo, $campoId, $valorId )
        {
        $set="";
        foreach($camValo as $camp =>$valor){
            $set .= "$camp = '$valor',";
        }

        $set= rtrim($set, ",");

        $datos = "update $tabla set $set where $campoId = $valorId";
        
            return $this ->conexion->query($datos);
        }

    public function lupa($busqueda)
        {
            return $this->conexion->query($busqueda);
        }

}

?>