<?php
session_start();

$error = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['loginUsuario'] ?? '');
    $password = $_POST['loginPassword'] ?? '';

    if ($usuario === '' || trim($password) === '') {
        $error = 'Completa los campos obligatorios.';
    } elseif ($usuario === 'admin' && $password === 'MecaGest123!') {
        $_SESSION['mecagest_usuario'] = $usuario;
        $success = true;
    } else {
        $error = 'No se pudo iniciar sesión. Verifica tus datos.';
    }
} else {
    $success = false;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MecaGest | Iniciar sesión</title>
    <link rel="stylesheet" href="CSS/styles.css">
    <link rel="icon" type="image/png" href="assets/image/Logo_Sistema.jpeg">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0">
    <style>
        /* Login MecaGest: estilos basados en CSS/styles.css */
        * { box-sizing: border-box; }

        html, body { min-height: 100%; }

        body.login-page {
            margin: 0;
            min-height: 100vh;
            padding: 30px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #cbd5e1;
            background: #0f172a;
        }

        .login-container {
            width: 100%;
            max-width: 480px;
            margin: auto;
        }

        .login-card {
            width: 100%;
            padding: 38px;
            background: #1e293b;
            border: 1px solid #315b8d;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .25);
        }

        .login-logo {
            display: flex;
            justify-content: center;
            margin: 0 0 22px;
        }

        .login-logo img {
            display: block;
            width: 115px;
            height: 115px;
            object-fit: contain;
        }

        .login-heading {
            margin: 0 0 30px;
            text-align: center;
        }

        .login-tag {
            color: #38d9f5;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .login-heading h1 {
            margin: 12px 0;
            color: #f8fafc;
            font-family: inherit;
            font-size: 27px;
            font-weight: 700;
            line-height: 1.25;
        }

        .login-heading p {
            margin: 0;
            color: #cbd5e1;
            font-size: 14px;
            line-height: 1.6;
        }

        .login-field {
            width: 100%;
            margin: 0 0 21px;
        }

        .login-field label {
            display: block;
            margin: 0 0 9px;
            color: #f8fafc;
            font-size: 16px;
            font-weight: 700;
        }

        .login-input-wrapper {
            width: 100%;
            min-width: 0;
            min-height: 58px;
            padding: 0 17px;
            display: flex;
            align-items: center;
            gap: 13px;
            position: relative;
            background: #0f172a;
            border: 1px solid #38516e;
            border-radius: 11px;
            transition: border-color .2s, box-shadow .2s;
        }

        .login-input-wrapper:focus-within {
            border-color: #38d9f5;
            box-shadow: 0 0 0 3px rgba(56, 217, 245, .12);
        }

        .login-input-wrapper > .material-symbols-outlined {
            flex: 0 0 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #38d9f5;
            font-size: 21px;
        }

        .login-input-wrapper input {
            flex: 1 1 auto;
            width: 0;
            min-width: 0;
            height: 56px;
            margin: 0;
            padding: 0;
            border: 0;
            border-radius: 0;
            outline: 0;
            box-shadow: none;
            background: transparent;
            color: #f8fafc;
            font-family: inherit;
            font-size: 15px;
        }

        .login-input-wrapper input:focus {
            border: 0;
            outline: 0;
            box-shadow: none;
        }

        .login-input-wrapper input::placeholder {
            color: #8493a8;
            opacity: 1;
        }

        .login-eye {
            flex: 0 0 32px;
            width: 32px;
            height: 38px;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: #94a3b8;
            cursor: pointer;
        }

        .login-eye:hover { color: #38d9f5; }

        .login-error {
            display: block;
            margin-top: 6px;
            color: #f87171;
            font-size: 12px;
        }

        .login-message {
            margin: 5px 0 22px;
            padding: 13px;
            border: 1px solid #b45353;
            border-radius: 9px;
            color: #fecaca;
            background: rgba(220, 38, 38, .13);
            font-size: 13px;
            line-height: 1.5;
        }

        .login-actions {
            width: 100%;
            margin-top: 28px;
            display: flex;
            flex-direction: row;
            align-items: stretch;
            justify-content: space-between;
            gap: 15px;
        }

        .login-button,
        .login-clear {
            flex: 1 1 0;
            width: auto;
            min-width: 0;
            min-height: 54px;
            margin: 0;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: background .2s, transform .2s;
        }

        .login-button {
            border: 1px solid #2E5B9A;
            background: #315d9d;
            color: #fff;
        }

        .login-button:hover {
            background: #3972bd;
            transform: translateY(-1px);
        }

        .login-clear {
            flex: 0 0 90px;
            border: 1px solid #385b83;
            background: transparent;
            color: #dbeafe;
        }

        .login-clear:hover { background: #263951; }

        .login-result {
            padding: 20px 0;
            text-align: center;
        }

        .success-result .result-icon {
            color: #4ade80;
            font-size: 65px;
        }

        .login-result h2 {
            margin: 15px 0;
            color: #f8fafc;
            font-family: inherit;
        }

        .login-result p {
            margin-bottom: 25px;
            color: #cbd5e1;
            line-height: 1.6;
        }

        .login-footer {
            margin-top: 30px;
            padding-top: 18px;
            border-top: 1px solid #334155;
            text-align: center;
        }

        .login-footer p,
        .login-footer span {
            margin: 0;
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.6;
        }

        .login-page [hidden] { display: none !important; }

        @media (max-width: 520px) {
            body.login-page { padding: 18px 12px; }
            .login-card { padding: 25px 20px; }
            .login-heading h1 { font-size: 23px; }
            .login-input-wrapper { min-height: 54px; }
            .login-input-wrapper input { height: 52px; }
        }
    </style>
</head>
<body class="login-page">
    <main class="login-container">
        <section class="login-card">
            <div class="login-logo">
                <img src="assets/image/Logo_Sistema.jpeg" alt="Logo de MecaGest"
                     onerror="this.closest('.login-logo').remove()">
            </div>

            <div class="login-heading">
                <span class="login-tag">SISTEMA DE GESTIÓN AUTOMOTRIZ</span>
                <h1>Bienvenido a MecaGest</h1>
                <p>Ingresa tus credenciales para acceder al sistema.</p>
            </div>

            <?php if (!empty($success)): ?>
                <section class="login-result success-result" aria-live="polite">
                    <span class="material-symbols-outlined result-icon">check_circle</span>
                    <h2>¡Inicio de sesión exitoso!</h2>
                    <p>Hola, <?= htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8') ?>. Has ingresado correctamente a MecaGest.</p>
                    <a href="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>"
                       class="login-button" style="display:inline-flex;align-items:center;justify-content:center;text-decoration:none;">
                        Volver al inicio
                    </a>
                </section>
            <?php else: ?>
                <form id="loginForm" method="POST"
                      action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>"
                      novalidate>
                    <div class="login-field">
                        <label for="loginUsuario">Nombre de usuario</label>
                        <div class="login-input-wrapper">
                            <span class="material-symbols-outlined">person</span>
                            <input type="text" id="loginUsuario" name="loginUsuario"
                                   placeholder="Ingresa tu usuario" autocomplete="username"
                                   value="<?= htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <small class="login-error" id="errorUsuario"></small>
                    </div>

                    <div class="login-field">
                        <label for="loginPassword">Contraseña</label>
                        <div class="login-input-wrapper">
                            <span class="material-symbols-outlined">lock</span>
                            <input type="password" id="loginPassword" name="loginPassword"
                                   placeholder="Ingresa tu contraseña" autocomplete="current-password" required>
                            <button type="button" class="login-eye" id="toggleLoginPassword"
                                    aria-label="Mostrar contraseña">
                                <span class="material-symbols-outlined">visibility</span>
                            </button>
                        </div>
                        <small class="login-error" id="errorPassword"></small>
                    </div>

                    <?php if ($error !== ''): ?>
                        <div id="loginMessage" class="login-message error" role="alert" aria-live="polite">
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <div class="login-actions">
                        <button type="submit" class="login-button">Iniciar sesión</button>
                        <button type="reset" id="clearLogin" class="login-clear">Limpiar</button>
                    </div>
                </form>
            <?php endif; ?>

            <div class="login-footer">
                <p>MecaGest · Sistema de gestión de servicios automotrices</p>
                <span>251028</span>
            </div>
        </section>
    </main>

    <script>
        const passwordInput = document.getElementById('loginPassword');
        const toggleButton = document.getElementById('toggleLoginPassword');

        if (passwordInput && toggleButton) {
            toggleButton.addEventListener('click', () => {
                const show = passwordInput.type === 'password';
                passwordInput.type = show ? 'text' : 'password';
                toggleButton.querySelector('span').textContent =
                    show ? 'visibility_off' : 'visibility';
                toggleButton.setAttribute('aria-label',
                    show ? 'Ocultar contraseña' : 'Mostrar contraseña');
            });
        }
    </script>
</body>
</html>
