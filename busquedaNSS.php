    <?php
        require_once "conexion.php";
        $conexionBD = new Conexion();
        $conn = $conexionBD->getConexion();
         
        $nss = $_POST['nss'] ?? '';

        $sql = "SELECT p.id, p.nombre, p.Apellido 
                FROM persona p 
                INNER JOIN paciente pa ON p.id = pa.id_Paciente 
                WHERE pa.NSS = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $nss);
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
