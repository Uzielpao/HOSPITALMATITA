<?php
require_once "conexion.php";
$conexionBD = new Conexion();
$conn = $conexionBD->getConexion();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET['id']) && isset($_GET['confirmar'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM paciente WHERE id_Paciente = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()){
        $sql = "DELETE FROM persona WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        echo"<script>
        window.location='visualizar2.php';
        </script>";
    }else{
        echo"<script>
        alert('Error al eliminar el doctor');
        window.location='visualizar2.php'; 
        </script>";
    }
}
?>