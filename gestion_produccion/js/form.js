// form.js — Validación interactiva del formulario de contacto

// Espera a que el HTML esté cargado antes de habilitar los listeners del formulario.
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contacto-form'); // Busca el formulario por su ID en el HTML.

    if (form) {
        // Escucha cuando el usuario presiona el botón para enviar el formulario ("submit").
        form.addEventListener('submit', function (e) {
            e.preventDefault(); // Evita que la página se recargue (comportamiento normal de los formularios).
            limpiarErrores();   // Llama a limpiar alertas de errores previos antes de volver a validar.

            // Captura los valores que el usuario ingresó en cada campo de texto del formulario y les quita espacios sobrantes (.trim()).
            const nombre = document.getElementById('nombre').value.trim();
            const empresa = document.getElementById('empresa').value.trim();
            const email = document.getElementById('email').value.trim();
            const telefono = document.getElementById('telefono').value.trim();
            const servicio = document.getElementById('servicio').value;
            const mensaje = document.getElementById('mensaje').value.trim();

            let valido = true; // Variable bandera. Si algún campo está mal, cambiará a false.

            // 1. VALIDACIÓN DEL NOMBRE: Debe tener por lo menos 3 caracteres.
            if (nombre.length < 3) {
                mostrarError('nombre', 'Ingrese su nombre completo (mínimo 3 caracteres)');
                valido = false;
            }

            // 2. VALIDACIÓN DEL CORREO: Verifica que cumpla con una estructura válida (ej. usuario@dominio.com).
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                mostrarError('email', 'Ingrese un correo electrónico válido');
                valido = false;
            }

            // 3. VALIDACIÓN DEL SERVICIO: Debe seleccionar obligatoriamente una opción de la lista desplegable.
            if (servicio === '') {
                mostrarError('servicio', 'Seleccione el tipo de servicio que necesita');
                valido = false;
            }

            // 4. VALIDACIÓN DEL MENSAJE: Exige una explicación descriptiva del proyecto (mínimo 20 caracteres).
            if (mensaje.length < 20) {
                mostrarError('mensaje', 'El mensaje debe tener al menos 20 caracteres');
                valido = false;
            }

            // SI TODAS LAS VALIDACIONES SON CORRECTAS:
            if (valido) {
                // Desactiva el botón de envío y le cambia el texto a "Enviando..." para evitar doble clic.
                const btn = form.querySelector('button[type="submit"]');
                btn.disabled = true;
                btn.textContent = 'Enviando...';


                // En un sistema real, aquí enviaríamos los datos al servidor para guardarlos para siempre.
                // Reemplazaríamos el 'setTimeout' por una petición HTTP POST usando 'fetch'. Ejemplo:
                //
                // fetch('http://mi-servidor-backend.com/api/contacto', {
                //     method: 'POST',
                //     headers: { 'Content-Type': 'application/json' },
                //     body: JSON.stringify({ nombre, empresa, email, telefono, servicio, mensaje })
                // })
                // .then(response => response.json())
                // .then(data => {
                //     // Aquí adentro pintaríamos el cuadro verde de éxito usando los datos del servidor
                // })
                // .catch(error => console.error("Error al conectar con el servidor:", error));


                // Simula una espera de red de 1.5 segundos (1500 ms) antes de dar respuesta exitosa.
                setTimeout(() => {
                    const container = form.parentElement; // El contenedor de la sección de contacto.
                    // Remplaza el formulario completo por un mensaje animado de éxito en pantalla.
                    container.innerHTML = `
                        <div class="form-success">
                            <span class="success-icon">✅</span>
                            <h3>¡Mensaje enviado!</h3>
                            <p>Gracias <strong>${nombre}</strong>, nos contactaremos 
                               a <strong>${email}</strong> dentro de 24 horas hábiles.</p>
                            <!-- Simula un código de transacción único en base a la hora del sistema -->
                            <p class="success-ref">Referencia: MSG-${Date.now()}</p>
                        </div>
                    `;
                }, 1500);
            }
        });
    }

    // FUNCIÓN PARA MOSTRAR UN ERROR EN UN CAMPO ESPECÍFICO
    function mostrarError(campo, mensaje) {
        const input = document.getElementById(campo); // Campo de entrada que causó el error.
        if (input) {
            input.classList.add('input-error'); // Le agrega un borde rojo al cuadro mediante CSS.
            const errorDiv = document.createElement('span'); // Crea una pequeña etiqueta HTML de texto.
            errorDiv.className = 'error-msg'; // Clase CSS para pintar la letra de rojo.
            errorDiv.textContent = mensaje;  // Escribe el mensaje de error.
            input.parentNode.appendChild(errorDiv); // Agrega la etiqueta debajo del cuadro de texto.
        }
    }

    // FUNCIÓN PARA LIMPIAR LOS ERRORES DEL FORMULARIO
    function limpiarErrores() {
        // Busca y remueve de la pantalla todos los textos de error rojos.
        document.querySelectorAll('.error-msg').forEach(e => e.remove());
        // Quita el borde rojo a todos los cuadros del formulario.
        document.querySelectorAll('.input-error').forEach(e =>
            e.classList.remove('input-error'));
    }
});
