<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Inicia Sesión – Apex Auto</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}" type="image/png" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Lato:400,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <style>
        /* ───────── Reset & Base ───────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { font-size: 16px; }
body {
    font-family: "Lato", Arial, sans-serif;
    color: #2c5f7d;
    min-height: 100vh;
    background: linear-gradient(to bottom, #e8f4f8 0%, #ffffff 50%, #e8f4f8 100%);
    overflow: auto;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        radial-gradient(circle at 20% 30%, rgba(173, 216, 230, 0.3) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(135, 206, 250, 0.2) 0%, transparent 50%),
        radial-gradient(circle at 50% 50%, rgba(176, 224, 230, 0.15) 0%, transparent 70%);
    pointer-events: none;
    z-index: 0;
}

/* ───────── Animación de entrada SIMPLIFICADA ───────── */
.transition-circle {
    display: none;
}

/* ───────── BLOBS ELIMINADOS ───────── */
.blob-container { display: none; }
.blob { display: none; }

/* ───────── Glassmorphism Card ───────── */
.login-card {
    position: relative;
    width: 100%;
    max-width: 480px;
    padding: 2.5rem 2.5rem 2rem;
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(20px);
    border: 2px solid rgba(135, 206, 250, 0.3);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(74, 144, 226, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.5) inset;
    z-index: 1;
    margin: auto;
}

.login-card .title {
    text-align: center;
    font-size: 1.75rem;
    color: #4a90e2;
    font-weight: bold;
    margin-bottom: 1.5rem;
    text-shadow: 0 2px 4px rgba(74, 144, 226, 0.1);
}

/* ───────── Burbujas de Error Mejoradas con X ───────── */
.error-bubble {
    position: relative;
    background: linear-gradient(135deg, #5dade2 0%, #4a90e2 100%);
    color: white;
    padding: 12px 40px 12px 16px;
    border-radius: 18px;
    font-size: 0.85rem;
    margin: 8px 0 16px;
    box-shadow: 0 4px 12px rgba(74, 144, 226, 0.25);
    border: 1px solid rgba(255, 255, 255, 0.2);
    display: none;
    max-width: 100%;
}

.error-bubble::before {
    content: '';
    position: absolute;
    top: -8px;
    left: 20px;
    width: 0;
    height: 0;
    border-left: 8px solid transparent;
    border-right: 8px solid transparent;
    border-bottom: 8px solid #5dade2;
}

.error-bubble.show {
    display: block;
}

.error-bubble .close-btn {
    position: absolute;
    top: 50%;
    right: 12px;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: white;
    font-size: 16px;
    cursor: pointer;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: background-color 0.2s;
}

.error-bubble .close-btn:hover {
    background-color: rgba(255, 255, 255, 0.3);
}

.error-bubble.hidden {
    display: none !important;
}

/* ───────── Input Fields con botón de mostrar contraseña ───────── */
.input-container {
    position: relative;
    margin-bottom: 1.2rem;
}

.input-field {
    width: 100%;
    padding: .85rem 1rem;
    border: 2px solid rgba(135, 206, 250, 0.4);
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.9);
    transition: border-color 0.2s, box-shadow 0.2s;
    color: #2c5f7d;
    font-size: 0.95rem;
}

.input-field.has-icon {
    padding-right: 45px;
}

.input-field:focus { 
    border-color: #4a90e2; 
    outline: none; 
    box-shadow: 0 0 0 4px rgba(74, 144, 226, 0.1);
    background: white;
}
.input-field.is-invalid { 
    border-color: #5dade2; 
    background: rgba(93, 173, 226, 0.05); 
}

.password-toggle {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #4a90e2;
    cursor: pointer;
    font-size: 1.1rem;
    padding: 4px;
    border-radius: 4px;
    transition: background-color 0.2s, color 0.2s;
}

.password-toggle:hover {
    background-color: rgba(74, 144, 226, 0.1);
    color: #2c5f7d;
}

/* ───────── Password Requirements (Estilo Burbuja) ───────── */
.password-requirements {
    background: linear-gradient(135deg, #e8f4f8 0%, #d4ebf2 100%);
    color: #2c5f7d;
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 0.75rem;
    margin: 8px 0 16px;
    box-shadow: 0 4px 12px rgba(74, 144, 226, 0.1);
    border: 1px solid rgba(135, 206, 250, 0.3);
}

.requirement {
    display: block;
    color: #5dade2;
    transition: color 0.2s;
    margin: 2px 0;
}
.requirement.valid { color: #4a90e2; font-weight: 600; }

/* ───────── User Type Indicator ───────── */
.user-type-indicator {
    position: absolute;
    top: 15px;
    right: 20px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: bold;
    opacity: 0;
    transition: opacity 0.2s;
}

.user-type-indicator.admin {
    background: linear-gradient(135deg, #4a90e2, #5dade2);
    color: white;
}

.user-type-indicator.user {
    background: linear-gradient(135deg, #87ceeb, #add8e6);
    color: #2c5f7d;
}

.user-type-indicator.show {
    opacity: 1;
}

/* ───────── Botones SIMPLIFICADOS sin animaciones complejas ───────── */
.btn-animated {
    text-transform: uppercase;
    font-weight: 700;
    border: 0;
    letter-spacing: 0.1em;
    margin: 0.6rem auto;
    padding: 0.85rem 2rem;
    background: linear-gradient(135deg, #4a90e2 0%, #5dade2 100%);
    outline: none;
    font-size: 0.95rem;
    color: white;
    transition: background 0.2s, transform 0.1s;
    cursor: pointer;
    display: block;
    width: 100%;
    max-width: 100%;
    border-radius: 12px;
    text-align: center;
    text-decoration: none;
}

.btn-animated.btn-primary {
    background: linear-gradient(135deg, #4a90e2 0%, #5dade2 100%);
}

.btn-animated.btn-primary:hover {
    background: linear-gradient(135deg, #3a7bc8 0%, #4d9dd2 100%);
}

.btn-animated.btn-secondary {
    background: linear-gradient(135deg, #87ceeb 0%, #add8e6 100%);
    color: #2c5f7d;
}

.btn-animated.btn-secondary:hover {
    background: linear-gradient(135deg, #7bbee0 0%, #9dd4e8 100%);
}

.btn-link {
    display: block;
    margin: 0.6rem auto;
    text-align: center;
    color: #2c5f7d;
    font-size: .9rem;
    text-decoration: none;
    max-width: 100%;
    padding: 8px 16px;
    border-radius: 8px;
    transition: color 0.2s, background-color 0.2s;
}
.btn-link:hover { 
    color: #4a90e2; 
    background-color: rgba(74, 144, 226, 0.08);
    text-decoration: none;
}

/* ───────── Botón WhatsApp especial ───────── */
.btn-whatsapp {
    background: linear-gradient(135deg, #4a90e2 0%, #5dade2 100%);
    color: white !important;
    border-radius: 25px;
    padding: 10px 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-weight: 600;
    transition: background 0.2s, box-shadow 0.2s;
    box-shadow: 0 4px 12px rgba(74, 144, 226, 0.25);
    width: 100%;
}

.btn-whatsapp:hover {
    color: white !important;
    background: linear-gradient(135deg, #3a7bc8 0%, #4d9dd2 100%);
    box-shadow: 0 6px 18px rgba(74, 144, 226, 0.35);
}

.btn-whatsapp i {
    font-size: 1.1rem;
}

/* ───────── Botón Google Drive especial ───────── */
.btn-drive {
    background: linear-gradient(135deg, #87ceeb 0%, #add8e6 100%);
    color: #2c5f7d !important;
    border-radius: 25px;
    padding: 10px 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-weight: 600;
    transition: background 0.2s, box-shadow 0.2s;
    box-shadow: 0 4px 12px rgba(135, 206, 235, 0.25);
    margin: 0.6rem auto;
    width: 100%;
}

.btn-drive:hover {
    color: #2c5f7d !important;
    background: linear-gradient(135deg, #7bbee0 0%, #9dd4e8 100%);
    box-shadow: 0 6px 18px rgba(135, 206, 235, 0.35);
}

.btn-drive i {
    font-size: 1.1rem;
}

/* ───────── Contenedor de botones centrado ───────── */
.button-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.4rem;
    margin-top: 1rem;
}

/* ───────── Modal Overrides ───────── */
.modal .form-control {
    background: rgba(255, 255, 255, 0.9);
    border: 2px solid rgba(135, 206, 250, 0.4);
    border-radius: 8px;
}
.modal .form-control:focus { 
    border-color: #4a90e2; 
    box-shadow: 0 0 0 4px rgba(74, 144, 226, 0.1);
    background: white;
}
.modal .form-control.is-invalid { 
    border-color: #5dade2; 
    background: rgba(93, 173, 226, 0.05); 
}
.modal-header { 
    background: linear-gradient(135deg, #87ceeb 0%, #add8e6 100%); 
    border-bottom: 2px solid #4a90e2; 
}
.modal-title { color: #2c5f7d; font-weight: bold; }
.modal .btn-primary { 
    background: linear-gradient(135deg, #4a90e2 0%, #5dade2 100%); 
    border: none; 
    border-radius: 8px; 
}
.modal .btn-primary:hover { 
    background: linear-gradient(135deg, #3a7bc8 0%, #4d9dd2 100%); 
}
.modal .btn-secondary { 
    background: linear-gradient(135deg, #87ceeb 0%, #add8e6 100%); 
    border: none; 
    border-radius: 8px; 
    color: #2c5f7d;
}
.modal .btn-secondary:hover { 
    background: linear-gradient(135deg, #7bbee0 0%, #9dd4e8 100%); 
}

.modal-content {
    border-radius: 20px;
    border: 2px solid rgba(135, 206, 250, 0.3);
    box-shadow: 0 8px 32px rgba(74, 144, 226, 0.2);
}

/* ───────── Imagen centrada ───────── */
.logo-footer {
    display: block;
    margin: 1.2rem auto 0;
    max-width: 140px;
    height: auto;
    filter: brightness(0.8) sepia(0.3) hue-rotate(180deg) saturate(1.2);
}

/* ───────── Responsive ───────── */
@media (max-width: 768px) {
    .login-card { 
        width: 95%; 
        padding: 2rem 1.8rem 1.5rem;
        max-width: 420px;
    }
    .login-card .title { font-size: 1.5rem; }
    .input-field { padding: .75rem .9rem; }
    .btn-animated { padding: .75rem 1.8rem; font-size: 0.9rem; }
}

@media (max-width: 576px) {
    html { font-size: 14px; }
    body { padding: 15px; }
    .login-card { 
        padding: 1.8rem 1.3rem 1.2rem;
        max-width: 100%;
    }
    .login-card .title { font-size: 1.3rem; margin-bottom: 1.2rem; }
    .input-field { padding: .7rem .8rem; font-size: .9rem; }
    .btn-animated { padding: .7rem 1.5rem; font-size: .85rem; }
    .btn-whatsapp, .btn-drive { padding: 9px 18px; font-size: 0.85rem; }
    .logo-footer { max-width: 120px; margin-top: 1rem; }
}

@media (min-height: 900px) {
    .login-card {
        max-width: 500px;
    }
}
    </style>
</head>

<body>
    <div class="transition-circle" id="transitionCircle"></div>

    <div class="blob-container">
        <div class="blob"></div>
        <div class="blob"></div>
        <div class="blob"></div>
        <div class="blob"></div>
        <div class="blob"></div>
    </div>

    <div class="login-card">
        <div class="user-type-indicator" id="userTypeIndicator"></div>
        <h4 class="title">Inicia Sesión</h4>
        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            <div class="input-container">
                <input id="logemail" name="correo" type="email" class="input-field" placeholder="Correo" required
                    autocomplete="off" value="{{ old('correo') }}">
            </div>
            @error('correo') 
                <div class="error-bubble show">
                    {{ $message }}
                    <button type="button" class="close-btn" onclick="closeBubble(this)">×</button>
                </div>
            @else
                <div class="error-bubble" id="emailError">
                    Solo se admiten correos con el dominio @bonafont.com o @danone.com
                    <button type="button" class="close-btn" onclick="closeBubble(this)">×</button>
                </div>
            @enderror

            <div class="input-container">
                <input id="logpass" name="password" type="password" class="input-field has-icon" placeholder="Contraseña" required
                    autocomplete="off">
                <button type="button" class="password-toggle" onclick="togglePassword('logpass', this)">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @error('password') 
                <div class="error-bubble show">
                    {{ $message }}
                    <button type="button" class="close-btn" onclick="closeBubble(this)">×</button>
                </div>
            @else
                <div class="error-bubble" id="passwordError">
                    La contraseña no cumple con los requisitos
                    <button type="button" class="close-btn" onclick="closeBubble(this)">×</button>
                </div>
            @enderror

            <div class="button-container">
                <button type="submit" class="btn-animated btn-primary">Entrar</button>
                <a href="{{ url('/') }}" class="btn-animated btn-secondary">Regresar</a>
                <a href="#" class="btn-link" data-bs-toggle="modal" data-bs-target="#modalRegistro" id="btnNuevoUsuario">Registrar</a>
                <a id="btnWhatsApp" class="btn-link btn-whatsapp" target="_blank">
                    <i class="bi bi-whatsapp"></i>
                    ¿Olvidaste tu contraseña?
                </a>
                <a href="https://drive.google.com/drive/folders/10drFBDLZxBWP1Zbyw1_cdAD0mfH1PEE2?usp=drive_link" 
                   class="btn-link btn-whatsapp" 
                   target="_blank">
                    <i class="bi bi-phone"></i>
                    App Móvil
                </a>
            </div>
            
            <img src="{{ asset('img/by.png') }}" alt="by" class="logo-footer">
        </form>
    </div>

    <!-- Modal de Registro -->
    <div class="modal fade" id="modalRegistro" tabindex="-1" aria-labelledby="modalRegistroLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="formRegistro" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="usuarioId" name="id_usuario">

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalRegistroLabel">Registrar Usuario</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre:</label>
                            <input type="text" id="nombre" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="correoRegistro" class="form-label">Correo:</label>
                            <input type="email" id="correoRegistro" name="correo" class="form-control" required>
                            <div class="error-bubble" id="emailModalError">
                                Debe ser un correo @bonafont.com o @danone.com
                                <button type="button" class="close-btn" onclick="closeBubble(this)">×</button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="passwordRegistro" class="form-label">Contraseña:</label>
                            <div class="input-container">
                                <input type="password" id="passwordRegistro" name="password" class="form-control has-icon" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('passwordRegistro', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="password-requirements">
                                <span class="requirement" id="req-uppercase">• Al menos una letra mayúscula</span>
                                <span class="requirement" id="req-number">• Al menos un número</span>
                                <span class="requirement" id="req-length">• Mínimo 6 caracteres</span>
                                <span class="requirement" id="req-sequence">• No puede ser una secuencia numérica</span>
                            </div>
                        </div>
                        <input type="hidden" id="tipo_usuario" name="tipo_usuario" value="2">
                        <div class="mb-3">
                            <label for="foto_usuario" class="form-label">Foto de Perfil:</label>
                            <input type="file" id="foto_usuario" name="foto_usuario" class="form-control" accept="image/png, image/jpeg">
                            <small class="text-muted">Si no selecciona una imagen, se usará la foto por defecto</small>
                        </div>
                        <div class="mb-3">
                            <label for="id_lugar" class="form-label">Lugar:</label>
                            <select id="id_lugar" name="id_lugar" class="form-control">
                                @foreach($lugares as $lugar)
                                    <option value="{{ $lugar->id_lugar }}">{{ $lugar->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => document.getElementById('transitionCircle').style.display = 'none', 1500);
        });

        // Función para cerrar burbujas de error
        function closeBubble(button) {
            const bubble = button.parentElement;
            bubble.classList.remove('show');
            bubble.classList.add('hidden');
            // También remover la clase is-invalid del input asociado si existe
            const inputContainer = bubble.previousElementSibling;
            if (inputContainer && inputContainer.classList.contains('input-container')) {
                const input = inputContainer.querySelector('.input-field');
                if (input) {
                    input.classList.remove('is-invalid');
                }
            }
        }

        // Función para mostrar/ocultar contraseña
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }

        function isValidEmail(email) {
            if (!email || email.trim() === '') return false;
            const emailLower = email.toLowerCase().trim();
            return emailLower.endsWith('@bonafont.com') || emailLower.endsWith('@danone.com');
        }

        function validatePassword(password) {
            const hasUppercase = /[A-Z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasMinLength = password.length >= 6;
            const isNotSequence = !isSequentialPassword(password);
            return { hasUppercase, hasNumber, hasMinLength, isNotSequence, isValid: hasUppercase && hasNumber && hasMinLength && isNotSequence };
        }

        function isSequentialPassword(password) {
            if (!/^\d+$/.test(password)) return false;
            let isAscending = true, isDescending = true;
            for (let i = 1; i < password.length; i++) {
                const current = parseInt(password[i]), previous = parseInt(password[i - 1]);
                if (current !== previous + 1) isAscending = false;
                if (current !== previous - 1) isDescending = false;
            }
            return isAscending || isDescending;
        }

        function showError(elementId) {
            const element = document.getElementById(elementId);
            if (element) {
                element.classList.remove('hidden');
                element.classList.add('show');
                element.style.display = 'block';
            }
        }

        function hideError(elementId) {
            const element = document.getElementById(elementId);
            if (element) {
                element.classList.remove('show');
                element.classList.add('hidden');
                element.style.display = 'none';
            }
        }

        // Función para mostrar indicador de tipo de usuario
        function showUserTypeIndicator(email) {
            const indicator = document.getElementById('userTypeIndicator');
            if (!indicator) return;
            
            if (isValidEmail(email)) {
                // Simular verificación de tipo de usuario basado en el email
                // En una implementación real, esto vendría del backend
                const isAdmin = email.toLowerCase().includes('admin') || 
                               email.toLowerCase().includes('supervisor') ||
                               email.toLowerCase().includes('gerente');
                
                if (isAdmin) {
                    indicator.textContent = 'ADMIN';
                    indicator.className = 'user-type-indicator admin show';
                } else {
                    indicator.textContent = '';
                    indicator.className = 'user-type-indicator user show';
                }
                
                setTimeout(() => {
                    indicator.classList.remove('show');
                }, 3000);
            } else {
                indicator.classList.remove('show');
            }
        }

        // Validación de login
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('logemail').value;
            const password = document.getElementById('logpass').value;
            let hasErrors = false;

            if (email && !isValidEmail(email)) {
                e.preventDefault();
                showError('emailError');
                document.getElementById('logemail').classList.add('is-invalid');
                hasErrors = true;
            } else {
                hideError('emailError');
                document.getElementById('logemail').classList.remove('is-invalid');
            }

            if (password) {
                const passwordValidation = validatePassword(password);
                if (!passwordValidation.isValid) {
                    e.preventDefault();
                    showError('passwordError');
                    document.getElementById('logpass').classList.add('is-invalid');
                    hasErrors = true;
                } else {
                    hideError('passwordError');
                    document.getElementById('logpass').classList.remove('is-invalid');
                }
            }
            return !hasErrors;
        });

        // Validación en tiempo real
        document.getElementById('logemail').addEventListener('input', function() {
            const email = this.value;
            if (email && !isValidEmail(email)) {
                showError('emailError');
                this.classList.add('is-invalid');
            } else {
                hideError('emailError');
                this.classList.remove('is-invalid');
                if (email) {
                    showUserTypeIndicator(email);
                }
            }
        });

        document.getElementById('logpass').addEventListener('input', function() {
            if (this.value) {
                const validation = validatePassword(this.value);
                if (!validation.isValid) {
                    showError('passwordError');
                    this.classList.add('is-invalid');
                } else {
                    hideError('passwordError');
                    this.classList.remove('is-invalid');
                }
            }
        });

        // Modal validations
        $('#correoRegistro').on('input', function() {
            const email = $(this).val();
            if (email && !isValidEmail(email)) {
                $(this).addClass('is-invalid');
                $('#emailModalError').addClass('show').show();
            } else {
                $(this).removeClass('is-invalid');
                $('#emailModalError').removeClass('show').hide();
            }
        });

        $('#passwordRegistro').on('input', function() {
            const password = $(this).val();
            const validation = validatePassword(password);
            $('#req-uppercase').toggleClass('valid', validation.hasUppercase);
            $('#req-number').toggleClass('valid', validation.hasNumber);
            $('#req-length').toggleClass('valid', validation.hasMinLength);
            $('#req-sequence').toggleClass('valid', validation.isNotSequence);
            $(this).toggleClass('is-invalid', password && !validation.isValid);
        });

        $('#formRegistro').submit(function (e) {
            e.preventDefault();
            const correoRegistro = $('#correoRegistro').val();
            const passwordRegistro = $('#passwordRegistro').val();

            if (!isValidEmail(correoRegistro)) {
                alert('El correo debe ser del dominio @bonafont.com o @danone.com');
                return false;
            }

            const passwordValidation = validatePassword(passwordRegistro);
            if (!passwordValidation.isValid) {
                alert('La contraseña debe cumplir con todos los requisitos mostrados');
                return false;
            }
            
            const id = $('#usuarioId').val();
            const url = id ? `/modal/update_user/${id}` : `/modal/register_user`;
            const method = id ? 'PUT' : 'POST';
            const data = new FormData(this);
            
            if (!$('#foto_usuario')[0].files.length) {
                data.append('foto_default', 'Sin_Foto.png');
            }

            $.ajax({
                url, method, data,
                processData: false,
                contentType: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success(res) { alert(res.message); location.reload(); },
                error(err) {
                    const msgs = err.responseJSON?.errors || {};
                    alert(Object.values(msgs).flat().join('\n'));
                }
            });
        });

        $('#btnNuevoUsuario').on('click', function () {
            $('#formRegistro')[0].reset();
            $('#usuarioId').val('');
            $('#tipo_usuario').val('2');
            $('.requirement').removeClass('valid');
            $('.form-control').removeClass('is-invalid');
            $('.error-bubble').removeClass('show').hide();
        });

        // WhatsApp functionality
        document.getElementById('btnWhatsApp').addEventListener('click', function (e) {
            const emailInput = document.getElementById('logemail');
            const correo = emailInput.value.trim();
            if (!correo) {
                e.preventDefault();
                alert('Por favor ingresa tu correo antes de solicitar ayuda por WhatsApp.');
                return;
            }
            const mensaje = encodeURIComponent(`Hola, olvidé mi contraseña. Mi correo es ${correo}`);
            const numero = '7223648734';
            const url = `https://wa.me/${numero}?text=${mensaje}`;
            this.setAttribute('href', url);
        });
    </script>
</body>
</html>