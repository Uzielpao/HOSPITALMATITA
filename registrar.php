<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Personal</title>
</head>
<body>
    <h2>Registro de Personal</h2>

    <!-- Mensaje de éxito que se mostrará después del registro -->
    <div id="mensajeExito"></div>

    <!-- Formulario de búsqueda de personas -->
    <fieldset>
        <legend>Buscar Persona</legend>
        <label>Nombre:</label>
        <input type="text" id="nombre" name="nombre" placeholder="Ingrese el nombre">
        
        <label>Apellidos:</label>
        <input type="text" id="apellido" name="apellido" placeholder="Ingrese los apellidos">

        <!-- Botón que ejecuta la función BuscarPersona() -->
        <button type="button" onclick="BuscarPersona()">Buscar</button>
    </fieldset>

    <!-- Div donde se mostrarán los resultados de la búsqueda -->
    <div id="resultadoBusqueda"></div>

    <!-- Formulario principal de registro (oculto inicialmente) -->
    <form id="formRegistro" style="display:none;">
        <fieldset>
            <legend>Datos Generales</legend>
            <!-- Campos ocultos para almacenar nombre y apellido -->
            <input type="hidden" id="nombreF" name="nombreF" required>
            <input type="hidden" id="apellidoF" name="apellidoF" required>

            <label>Edad:</label>
            <!-- Campo de edad con validación en tiempo real -->
            <input type="number" id="edadF" name="edadF" step="1" 
                   oninput="validarEdadMinima()" 
                   onblur="validarEdadDoctor()" required>
            <div id="mensajeEdad"></div> <!-- Mensaje de error para edad -->

            <label>Dirección:</label>
            <input type="text" name="direccionF" placeholder="Ingrese la dirección" required>
 
            <label>Tipo:</label>
            <!-- Selector que determina si es Paciente o Doctor -->
            <select name="tipoF" id="tipo" onchange="mostrarCamposAdicionales()" required>
                <option value="">Seleccione</option>
                <option value="Paciente">Paciente</option>
                <option value="Doctor">Doctor</option>
            </select>
        </fieldset>

        <!-- Div donde se mostrarán campos adicionales según el tipo seleccionado -->
        <div id="DatosAdicionales"></div>
        
        <!-- Botón para guardar el registro -->
        <button type="button" id="btnGuardar">Guardar</button>
    </form>





    <script>
        
        let nssValido = true;
        let cedulaValida = true;
        let edadValida = true;

        function BuscarPersona() {
          
            const nombre = document.getElementById('nombre').value.trim();
            const apellido = document.getElementById('apellido').value.trim();

            
            if (!nombre || !apellido) {
                alert('Por favor, complete ambos campos para buscar');
                return; 
            }

            // Petición AJAX
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "busquedaP.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onload = function() {
                const res = JSON.parse(this.responseText);
                const div = document.getElementById('resultadoBusqueda');
                const form = document.getElementById('formRegistro');

                // Si la persona fue encontrada
                if (res.encontrado) {
                    div.innerHTML = `<p> Registro encontrado (ID: ${res.id}). Ya existe en el sistema.</p>`;
                    form.style.display = "none"; 
                } else {
                    
                    div.innerHTML = `<p> No se encontró registro. Puede continuar con el registro.</p>`;
                    form.style.display = "block"; 
                    
                    document.getElementById('nombreF').value = nombre;
                    document.getElementById('apellidoF').value = apellido;
                }
            };
            
            // Enviar la petición
            xhr.send("nombre=" + encodeURIComponent(nombre) + "&apellido=" + encodeURIComponent(apellido));
        }

        // Validar que la edad no sea negativa
        function validarEdadMinima() {
            const edad = document.getElementById('edadF');
            if (edad.value < 0) edad.value = 0;
        }


        function validarEdadDoctor() {
            const edad = document.getElementById('edadF').value;
            const tipo = document.getElementById('tipo').value;
            const div = document.getElementById('mensajeEdad');
            const divAdicionales = document.getElementById('DatosAdicionales');

            
            if (!edad || !tipo) {
                div.innerHTML = '';
                edadValida = true;
                return;
            }

            
            if (tipo === 'Doctor' && parseInt(edad) < 30) {
                div.innerHTML = ' La edad mínima para doctores es 30 años';
                edadValida = false;
                divAdicionales.innerHTML = ''; 
            } else {
                div.innerHTML = '';
                edadValida = true;
                mostrarCamposAdicionales(); 
            }
        }

        // Validar que el NSS no esté duplicado
        function validarNSS() {
            const nss = document.getElementById('nssF').value.trim();
            const div = document.getElementById('mensajeNSS');

            if (!nss) {
                div.innerHTML = '';
                nssValido = true;
                return;
            }

            // Petición AJAX
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "busquedaNSS.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onload = function() {
                const res = JSON.parse(this.responseText);
                if (res.encontrado) {
                    div.innerHTML = ` El NSS ${nss} ya está registrado (ID: ${res.id})`;
                    nssValido = false;
                } else {
                    div.innerHTML = '';
                    nssValido = true;
                }
            };
            
            xhr.send("nss=" + encodeURIComponent(nss));
        }

        




        function validarCedula() {
            const cedula = document.getElementById('cedulaF').value.trim();
            const div = document.getElementById('mensajeCedula');

            
            if (!cedula) {
                div.innerHTML = '';
                cedulaValida = true;
                return;
            }

            // Petición AJAX
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "busquedaC.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onload = function() {
                const res = JSON.parse(this.responseText);
                if (res.encontrado) {
                    div.innerHTML = ` La cédula ${cedula} ya está registrada (ID: ${res.id})`;
                    cedulaValida = false;
                } else {
                    div.innerHTML = '';
                    cedulaValida = true;
                }
            };
            
            xhr.send("cedula=" + encodeURIComponent(cedula));
        }

        // Validar que los años de experiencia sean lógicos
        function validarExperiencia() {
            const experienciaInput = document.querySelector('input[name="aniosF"]');
            const edad = parseInt(document.getElementById('edadF').value);
            
            
            if (!experienciaInput || isNaN(edad)) return;
            
            const experiencia = parseInt(experienciaInput.value);
            
            
            if (isNaN(experiencia) || experiencia === 0) return;
            
            
            const maxExperiencia = edad - 30;
            
            
            if (experiencia > maxExperiencia) {
                experienciaInput.value = maxExperiencia;
                alert(` Ajuste automático: \n\nUn doctor de ${edad} años no puede tener más de ${maxExperiencia} años de experiencia\n(Considerando que empezó a los 30 años)`);
            }
        }









        
        // Mostrar campos adicionales según el tipo seleccionado
        function mostrarCamposAdicionales() {
            const tipo = document.getElementById('tipo').value;
            const edad = document.getElementById('edadF').value;
            const div = document.getElementById('DatosAdicionales');

        
            if (tipo === 'Doctor' && edad && parseInt(edad) < 30) {
                validarEdadDoctor();
                return;
            }

            
            div.innerHTML = "";
            nssValido = true;
            cedulaValida = true;

           
            if (tipo === "Paciente") {
                div.innerHTML = `
                <fieldset>
                    <legend>Datos del Paciente</legend>
                    <label>NSS:</label>
                    <input type="text" id="nssF" name="nssF" onblur="validarNSS()">
                    <div id="mensajeNSS"></div>

                    <label>Enfermedad:</label>
                    <input type="text" name="enfermedadF">

                    <label>No. Habitación:</label>
                    <input type="number" name="habitacionF" min="1" step="1" oninput="if(this.value < 1) this.value = 1;">

                    <label>Fecha de ingreso:</label>
                    <input type="date" name="fechaIF" id="fechaIF">
                </fieldset>`;
                
                // Configurar fecha de ingreso automáticamente a hoy
                const hoy = new Date().toISOString().split('T')[0];
                const inputFecha = document.getElementById('fechaIF');
                inputFecha.value = hoy;
                inputFecha.min = hoy; // No permitir fechas anteriores
                inputFecha.max = hoy; // No permitir fechas futuras
                
            } else if (tipo === "Doctor") {
                
                div.innerHTML = `
                <fieldset>
                    <legend>Datos del Doctor</legend>
                    <label>Especialidad:</label>
                    <input type="text" name="espF">

                    <label>Cédula Profesional:</label>
                    <input type="text" id="cedulaF" name="cedulaF" onblur="validarCedula()">
                    <div id="mensajeCedula"></div>

                    <label>Años de Experiencia:</label>
                    <input type="number" name="aniosF" min="0" max="50" step="1" 
                           oninput="if(this.value < 0) this.value = 0; if(this.value > 50) this.value = 50;"
                           onblur="validarExperiencia()">

                    <label>Turno:</label>
                    <select name="turnoF">
                        <option value="">Seleccione turno:</option>
                        <option value="Matutino">Matutino</option>
                        <option value="Vespertino">Vespertino</option>
                        <option value="Nocturno">Nocturno</option>
                    </select>
                </fieldset>`;
            }
        }

        
        function enviarFormulario() {
            const tipo = document.getElementById('tipo').value;
            const edad = document.getElementById('edadF').value;

           
            if (tipo === 'Doctor' && parseInt(edad) < 30) {
                alert(' Los doctores deben tener al menos 30 años de edad');
                return false;
            }
            if (tipo === 'Paciente' && !nssValido) {
                alert(' Corrija el NSS duplicado antes de continuar');
                return false;
            }
            if (tipo === 'Doctor' && !cedulaValida) {
                alert(' Corrija la cédula duplicada antes de continuar');
                return false;
            }

           
            const formData = new FormData(document.getElementById('formRegistro'));

            // Enviar datos con AJAX
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'guardar.php', true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    // Mostrar mensaje de éxito
                    document.getElementById('mensajeExito').textContent = xhr.responseText;
                    document.getElementById('mensajeExito').style.display = 'block';
                    
                    // Limpiar el formulario
                    document.getElementById('formRegistro').reset();
                    document.getElementById('DatosAdicionales').innerHTML = '';
                    document.getElementById('formRegistro').style.display = 'none';
                    
                    // Limpiar campos de búsqueda
                    document.getElementById('nombre').value = '';
                    document.getElementById('apellido').value = '';
                    
                    // Limpiar resultados de búsqueda
                    document.getElementById('resultadoBusqueda').innerHTML = '';
                    
                    // Ocultar mensaje de éxito después de 5 segundos
                    setTimeout(function() {
                        document.getElementById('mensajeExito').style.display = 'none';
                    }, 5000);
                } else {
                    alert('Error al guardar el registro');
                }
            };
            xhr.send(formData);
        }

       
        document.getElementById('btnGuardar').addEventListener('click', enviarFormulario);
    </script>
</body>
</html>