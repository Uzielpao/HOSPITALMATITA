<?php
    require_once "conexion.php";
    $conexionBD=new Conexion();
    $conn = $conexionBD -> getConexion();
    $sql="SELECT * FROM persona INNER JOIN paciente ON persona.id = paciente.id_Paciente";
    $result= $conn ->query($sql);
    if($result-> num_rows > 0){
        echo"
        <table border='1'>
        <tr>
           <th>Clave</th>
           <th>Nombre y Apellido</th>
           <th>Numero de Seguro Social</th>
           <th>Enfermedad</th>
           <th>Fecha de ingreso</th>
           <th>Habitacion</th>
           <th>Acciones</th>
        </tr>
        ";
        while($fila= $result-> fetch_assoc()){
            echo"
            <tr>
                <td>{$fila['id']}</td>
                <td>{$fila['nombre']} {$fila['Apellido']}</td>
                <td>{$fila['NSS']}</td>
                <td>{$fila['Enfermedad']}</td>
                <td>{$fila['Fecha_ingreso']}</td>
                <td>{$fila['Habitación']}</td>
                <td>
                 <a href='editarP.php?id={$fila['id_Paciente']}'>Actualizar</a>
                 <a href='eliminarP.php?id={$fila['id_Paciente']}&confirmar=1' onclick='return confirm(\"¿Estás seguro de eliminar este usuario?\");'>Eliminar</a>
                </td>
            </tr>";
        }
        echo"</table>";
    }
    else{
        echo "No Hay registros";
    }

?>