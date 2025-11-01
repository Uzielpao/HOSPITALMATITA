<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
</head>
<body style="background-color: blue">
    <h2>Registro de personal</h2>
    <form action="guardar.php" method="POST">
        <fieldset>
            <legend>Datos Generales</legend><br>
            
            <label>Nombre:</label><br>
            <input type="text" name="nombreF" required><br>
            
            <label>Apellidos:</label><br>
            <input type="text" name="apellidoF" required><br>
            
            <label>Edad:</label><br>
            <input type="number" name="edadF" required><br>
            
            <label>Dirección:</label><br>
            <input type="text" name="direccionF" required><br><br>

            <label>Tipo:</label>
            <select name="tipoF" id="tipo" onchange="mostrarCampos()" required>
                <option value="">Seleccione</option>
                <option value="Paciente">Paciente</option>
                <option value="Doctor">Doctor</option>
            </select>
        </fieldset>
        <div id="DatosAdicionales"></div>

        <br>
        <button type="submit">Guardar</button>
    </form>

    <script>
        function mostrarCampos() {
            const tipo = document.getElementById('tipo').value;
            const div = document.getElementById('DatosAdicionales');
            div.innerHTML = "";

            if (tipo == "Paciente") {
                div.innerHTML = `
                <fieldset>
                    <legend>Datos del Paciente</legend>
                    <label>NSS:</label><br>
                    <input type="text" name="nssF"><br>
                    <label>Enfermedad:</label><br>
                    <input type="text" name="enfermedadF"><br>
                    <label>No. Habitación:</label><br>
                    <input type="number" name="habitacionF"><br>
                    <label>Fecha de ingreso:</label><br>
                    <input type="date" name="fechaIF">
                </fieldset>`;
            } 
            else if (tipo == "Doctor") {
                div.innerHTML = `
                <fieldset>
                    <legend>Datos del Doctor</legend>
                    <label>Especialidad:</label><br>
                    <input type="text" name="espF"><br>
                    <label>Cédula Profesional:</label><br>
                    <input type="text" name="cedulaF"><br>
                    <label>Años de Experiencia:</label><br>
                    <input type="number" name="aniosF"><br>
                    <label>Turno:</label><br>
                    <select name="turnoF">
                        <option value="">Seleccione turno:</option>
                        <option value="Matutino">Matutino</option>
                        <option value="Vespertino">Vespertino</option>
                        <option value="Nocturno">Nocturno</option>
                    </select>
                </fieldset>`;
            }
        }
    </script>
</body>
</html>