
// ==========================================
// MECAGEST - INICIO DE SESIÓN
// ==========================================

document.addEventListener("DOMContentLoaded", () => {

    // Credenciales de prueba
    const usuarioCorrecto = "admin";
    const passwordCorrecta = "MecaGest123!";

    // Elementos
    const loginForm = document.getElementById("loginForm");
    const loginUsuario = document.getElementById("loginUsuario");
    const loginPassword = document.getElementById("loginPassword");

    const errorUsuario = document.getElementById("errorUsuario");
    const errorPassword = document.getElementById("errorPassword");
    const loginMessage = document.getElementById("loginMessage");

    const successScreen = document.getElementById("successScreen");
    const welcomeMessage = document.getElementById("welcomeMessage");

    const togglePassword = document.getElementById("toggleLoginPassword");
    const clearButton = document.getElementById("clearLogin");
    const backButton = document.getElementById("backLogin");

    // ==========================================
    // MOSTRAR / OCULTAR CONTRASEÑA
    // ==========================================

    togglePassword.addEventListener("click", () => {

        const mostrar = loginPassword.type === "password";

        loginPassword.type = mostrar ? "text" : "password";

        togglePassword.querySelector("span").textContent =
            mostrar ? "visibility_off" : "visibility";

        togglePassword.setAttribute(
            "aria-label",
            mostrar ? "Ocultar contraseña" : "Mostrar contraseña"
        );

    });

    // ==========================================
    // LIMPIAR MENSAJES
    // ==========================================

    function limpiarErrores() {

        errorUsuario.textContent = "";
        errorPassword.textContent = "";

        loginUsuario.classList.remove("input-error");
        loginPassword.classList.remove("input-error");

        loginMessage.textContent = "";
        loginMessage.className = "login-message";
        loginMessage.hidden = true;

    }

    // ==========================================
    // MOSTRAR MENSAJES
    // ==========================================

    function mostrarMensaje(tipo, mensaje) {

        loginMessage.textContent = mensaje;
        loginMessage.className = `login-message ${tipo}`;
        loginMessage.hidden = false;

    }

    // ==========================================
    // VALIDAR INICIO DE SESIÓN
    // ==========================================

    loginForm.addEventListener("submit", (event) => {

        event.preventDefault();

        limpiarErrores();

        const usuario = loginUsuario.value.trim();
        const password = loginPassword.value;

        let valido = true;

        // Campos vacíos
        if (!usuario) {

            errorUsuario.textContent = "Ingresa tu nombre de usuario.";
            loginUsuario.classList.add("input-error");

            valido = false;

        }

        if (!password.trim()) {

            errorPassword.textContent = "Ingresa tu contraseña.";
            loginPassword.classList.add("input-error");

            valido = false;

        }

        if (!valido) {

            mostrarMensaje("error", "Completa los campos obligatorios.");
            return;

        }

        // Usuario incorrecto
        if (usuario !== usuarioCorrecto) {

            errorUsuario.textContent = "El usuario no existe.";
            loginUsuario.classList.add("input-error");

            mostrarMensaje("error", "No se pudo iniciar sesión. Verifica tus datos.");

            loginUsuario.focus();
            return;

        }

        // Contraseña incorrecta
        if (password !== passwordCorrecta) {

            errorPassword.textContent = "La contraseña es incorrecta.";
            loginPassword.classList.add("input-error");

            mostrarMensaje("error", "No se pudo iniciar sesión. Verifica tus datos.");

            loginPassword.focus();
            return;

        }

        // ======================================
        // INICIO DE SESIÓN EXITOSO
        // ======================================

        loginForm.hidden = true;
        loginMessage.hidden = true;

        successScreen.hidden = false;

        welcomeMessage.textContent =
            `Hola, ${usuario}. Has ingresado correctamente a MecaGest.`;

    });

    // ==========================================
    // BOTÓN LIMPIAR
    // ==========================================

    clearButton.addEventListener("click", () => {

        loginForm.reset();

        limpiarErrores();

        loginPassword.type = "password";

        togglePassword.querySelector("span").textContent = "visibility";

        togglePassword.setAttribute(
            "aria-label",
            "Mostrar contraseña"
        );

        loginUsuario.focus();

    });

    // ==========================================
    // VOLVER AL INICIO
    // ==========================================

    backButton.addEventListener("click", () => {

        successScreen.hidden = true;
        loginForm.hidden = false;

        loginForm.reset();

        limpiarErrores();

        loginPassword.type = "password";

        togglePassword.querySelector("span").textContent = "visibility";

        loginUsuario.focus();

    });

});
