<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'Paciente.php';
require_once 'Doctor.php';
 
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nombre = $_POST['nombreF'];
    $apellido = $_POST['apellidoF'];
    $edad = $_POST['edadF'];
    $direccion = $_POST['direccionF'];
    $tipo = $_POST['tipoF'];

    if($tipo === "Paciente"){
        $noSS = $_POST['nssF'];
        $enfermedad = $_POST['enfermedadF'];
        $fechaI = $_POST['fechaIF'];
        $habitacion = $_POST['habitacionF'];

        $paciente = new Paciente($nombre, $apellido, $edad, $direccion, $noSS, $enfermedad, $fechaI, $habitacion);
        $paciente->guardar();
        echo "Paciente registrado exitosamente";
    }
    else if($tipo === "Doctor"){
        $especialidad = $_POST['espF'];
        $cedula = $_POST['cedulaF'];
        $experiencia = $_POST['aniosF'];
        $turno = $_POST['turnoF'];

        $Doctor = new Doctor($nombre, $apellido, $edad, $direccion, $especialidad, $cedula, $experiencia, $turno);
        $Doctor->guardar();
        echo "Doctor registrado exitosamente";
    }
}
?>