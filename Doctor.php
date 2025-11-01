<?php
require_once 'Persona.php';

class Doctor extends Persona {
    private $especialidadD; 
    private $ceduladD;
    private $experienciaD;
    private $turnoD;

    public function __construct($nom, $ape, $e, $dire, $esp, $ced, $exp, $tur)
    {
        parent::__construct($nom, $ape, $e, $dire, "Doctor");
        $this->especialidadD = $esp;
        $this->ceduladD = $ced;
        $this->experienciaD = $exp;
        $this->turnoD = $tur;
    }
    
    public function guardar(){
        $id_Persona = $this->guardarPersona();
        $sql = "INSERT INTO doctor(id_Doctor, especialidad, cedulaP, expAnios, turno) VALUES (?,?,?,?,?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("issis", $id_Persona, $this->especialidadD, $this->ceduladD, $this->experienciaD, $this->turnoD);
        return $stmt->execute();
    }
}
?>