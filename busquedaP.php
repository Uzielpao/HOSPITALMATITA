<?php
    require_once "conexion.php";
    $conexionBD = new Conexion();
    $conn = $conexionBD->getConexion();
     
    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';

    $sql = "SELECT id FROM persona WHERE nombre = ? AND Apellido = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $nombre, $apellido);
    $stmt->execute();

    $result = $stmt->get_result();

    $response = ["encontrado" => false];
    
    if($row = $result->fetch_assoc()){
        $response["encontrado"] = true;
        $response["id"] = $row["id"];
    }

    header('Content-Type: application/json');
    echo json_encode($response);

    $stmt->close();
    $conn->close();
?>