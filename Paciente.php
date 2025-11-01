<?php
require_once 'Persona.php';

class Paciente extends Persona {
    private $nssP; 
    private $enfermedadP;
    private $fechaIngresoP;
    private $habitacionP; 

    public function __construct($nom, $ape, $e, $dire, $noS, $enf, $fIng, $hab)
    {
        parent::__construct($nom, $ape, $e, $dire, "Paciente");
        $this->nssP = $noS;
        $this->enfermedadP = $enf;
        $this->fechaIngresoP = $fIng;
        $this->habitacionP = $hab;
    }
    
    public function guardar(){
        $id_Persona = $this->guardarPersona();
        $sql = "INSERT INTO paciente(id_Paciente, NSS, Enfermedad, Fecha_ingreso, Habitación) VALUES (?,?,?,?,?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("iissi", $id_Persona, $this->nssP, $this->enfermedadP, $this->fechaIngresoP, $this->habitacionP);
        return $stmt->execute();
    }
}
?>