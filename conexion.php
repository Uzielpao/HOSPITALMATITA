<?php
class Conexion {
    private $host = "localhost";
    private $usuario = "Admin";
    private $password = "MARKUSIANO";
    private $bd = "HOSPITAL";
    protected $conexion;
    public function __construct() {
        $this->conexion = new mysqli($this->host, $this->usuario, $this->password, $this->bd);
        if ($this->conexion->connect_error) {
            die("Error en la conexión" . $this->conexion->connect_error);
        }
            /*else{
                echo "Conexion exitosa"
            }*/
    }
    public function getConexion() {
        return $this->conexion;
    }
}
?>