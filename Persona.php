<?php
require_once 'Conexion.php';

class Persona extends Conexion {
    protected $nombreP;
    protected $apellidosP;
    protected $edadP;
    protected $direccionP;
    protected $tipoP;

    public function __construct($nom,$ape,$e,$dire,$ti){
        parent::__construct();

        $this->nombreP=$nom;
        $this->apellidosP=$ape;
        $this->edadP=$e;
        $this->direccionP=$dire;
        $this->tipoP=$ti;
    }

    public function guardarPersona(){
        $sql="INSERT INTO persona(nombre,apellido,edad,direccion,tipo) VALUES (?,?,?,?,?)";
        $smt=$this->conexion->prepare($sql);
        $smt->bind_param("ssiss",$this->nombreP,$this->apellidosP,$this->edadP,$this->direccionP,$this->tipoP);
        $smt->execute();
        return $this->conexion->insert_id;
    }
}
?>