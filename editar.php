<?php

require_once "conexion.php";
$conexionBD = new Conexion();
$conn = $conexionBD->getConexion();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    echo $id;
    $sql = "SELECT p.nombre, p.Apellido, d.id_Doctor, d.especialidad, d.cedulaP, d.expAnios, d.turno
            FROM doctor d
            INNER JOIN persona p ON d.id_Doctor = p.id
            WHERE d.id_Doctor = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $doctor = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_Doctor = $_POST['id_Doctor'];
    $nombre = $_POST['nombre'];
    $Apellido = $_POST['Apellido'];
    $especialidad = $_POST['esp'];
    $cedula = $_POST['ced'];
    $experiencia = $_POST['exp'];
    $turno = $_POST['tur'];

    $sql = "UPDATE doctor SET especialidad = ?, expAnios = ?, turno = ? WHERE id_Doctor = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sisi", $especialidad, $experiencia, $turno, $id_Doctor);
    $stmt->execute();
    if($stmt->execute()){
        echo"<script>
        alert('Registro Actualizado');
        window.location='visualizar.php';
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
    <title>Editar Datos de persona</title>
</head>
<body>
    <h2>Editar información del doctor</h2>
    <form method="POST">
        <input type="hidden" name="id_Doctor" value="<?php echo $doctor['id_Doctor']; ?>"readonly>

        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?php echo $doctor['nombre']; ?>"readonly><br>

        <label>Apellidos:</label><br>
        <input type="text" name="Apellido" value="<?php echo $doctor['Apellido']; ?>"readonly><br>

        <label>Especialidad:</label><br>
        <input type="text" name="esp" value="<?php echo $doctor['especialidad']; ?>"require><br>

        <label>Cédula:</label><br>
        <input type="text" name="ced" value="<?php echo $doctor['cedulaP']; ?>"readonly><br>

        <label>Años de Experiencia:</label><br>
        <input type="text" name="exp" value="<?php echo $doctor['expAnios']; ?>"require><br>

        <label>Turno:</label><br>
        <select name="tur" required>
            <option value="Matutino" <?php if($doctor['turno']=="Matutino") echo "selected"; ?>>Matutino</option>
            <option value="Vespertino" <?php if($doctor['turno']=="Vespertino") echo "selected"; ?>>Vespertino</option>
            <option value="Nocturno" <?php if($doctor['turno']=="Nocturno") echo "selected"; ?>>Nocturno</option>
        </select><br><br>

        <input type="submit" value="Actualizar">
        <a href="visualizar.php"><button type="button">Cancelar</button></a>
    </form>
</body>
</html>