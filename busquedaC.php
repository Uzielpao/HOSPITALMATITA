<?php
    require_once "conexion.php";
    $conexionBD = new Conexion();
    $conn = $conexionBD->getConexion();
     
    $cedula = $_POST['cedula'] ?? '';

    $sql = "SELECT p.id, p.nombre, p.Apellido 
            FROM persona p 
            INNER JOIN doctor d ON p.id = d.id_Doctor 
            WHERE d.cedulaP = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $cedula);
    $stmt->execute();

    $result = $stmt->get_result();

    $response = ["encontrado" => false];
    
    if($row = $result->fetch_assoc()){
        $response["encontrado"] = true;
        $response["id"] = $row["id"];
        $response["nombre"] = $row["nombre"];
        $response["apellido"] = $row["Apellido"];
    }

    header('Content-Type: application/json');
    echo json_encode($response);

    $stmt->close();
    $conn->close();
?>
