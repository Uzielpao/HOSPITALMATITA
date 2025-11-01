<?php
    require_once "conexion.php";
    $conexionBD=new Conexion();
    $conn = $conexionBD -> getConexion();
    $sql="SELECT * FROM persona INNER JOIN doctor ON persona.id = doctor.id_Doctor";
    $result= $conn ->query($sql);
    if($result-> num_rows > 0){
        echo"
        <table border='1'>
        <tr>
           <th>Clave</th>
           <th>Nombre y Apellido</th>
           <th>Especialidad</th>
           <th>Cedula</th>
           <th>Años</th>
           <th>Turno</th>
           <th>Acciones</th>
        </tr>
        ";
        while($fila= $result-> fetch_assoc()){
            echo"
            <tr>
                <td>{$fila['id']}</td>
                <td>{$fila['nombre']} {$fila['Apellido']}</td>
                <td>{$fila['especialidad']}</td>
                <td>{$fila['cedulaP']}</td>
                <td>{$fila['expAnios']}</td>
                <td>{$fila['turno']}</td>
                <td>
                 <a href='editar.php?id={$fila['id_Doctor']}'>Actualizar</a>
                 <a href='eliminar.php?id={$fila['id_Doctor']}&confirmar=1' onclick='return confirm(\"¿Estás seguro de eliminar este usuario?\");'>Eliminar</a>
                </td>
            </tr>";
        }
        echo"</table>";
    }
    else{
        echo "No Hay registros";
    }

?>