<?php

require_once "conexion.php";
$conexionBD = new Conexion();
$conn = $conexionBD->getConexion();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    echo $id;
    $sql = "SELECT p.nombre, p.Apellido, pac.id_Paciente, pac.NSS, pac.Enfermedad, pac.Fecha_ingreso, pac.Habitación
            FROM paciente pac
            INNER JOIN persona p ON pac.id_Paciente = p.id
            WHERE pac.id_Paciente = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $paciente = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_Paciente = $_POST['id_Paciente'];
    $nss = $_POST['nss'];
    $enfermedad = $_POST['enfermedad'];
    $fecha_ingreso = $_POST['fecha_ingreso'];
    $habitacion = $_POST['habitacion'];

    $sql = "UPDATE paciente SET NSS = ?, Enfermedad = ?, Fecha_ingreso = ?, Habitación = ? WHERE id_Paciente = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $nss, $enfermedad, $fecha_ingreso, $habitacion, $id_Paciente);
    
    if($stmt->execute()){
        echo"<script>
        alert('Registro Actualizado');
        window.location='visualizar2.php';
        </script>";
    }else{
        echo 'Error en la actualizacion';
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Paciente</title>
</head>
<body>
    <h2>Editar información del paciente</h2>
    <form method="POST">
        <input type="hidden" name="id_Paciente" value="<?php echo $paciente['id_Paciente']; ?>">

        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?php echo $paciente['nombre']; ?>" readonly><br>

        <label>Apellidos:</label><br>
        <input type="text" name="Apellido" value="<?php echo $paciente['Apellido']; ?>" readonly><br>

        <label>NSS:</label><br>
        <input type="text" name="nss" value="<?php echo $paciente['NSS']; ?>" readonly><br>

        <label>Enfermedad:</label><br>
        <input type="text" name="enfermedad" value="<?php echo $paciente['Enfermedad']; ?>" required><br>

        <label>Fecha de Ingreso:</label><br>
        <input type="date" name="fecha_ingreso" value="<?php echo $paciente['Fecha_ingreso']; ?>" required><br>

        <label>Habitación:</label><br>
        <input type="text" name="habitacion" value="<?php echo $paciente['Habitación']; ?>" required><br><br>

        <input type="submit" value="Actualizar">
        <a href="visualizar2.php"><button type="button">Cancelar</button></a>
    </form>
</body>
</html>