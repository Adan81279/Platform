<!DOCTYPE html>
<!--
    FONTTRACK - PÁGINA DE BIENVENIDA
    
    Página principal del sistema FontTrack para gestión de inventario.
    Incluye animaciones fluidas, efectos visuales modernos y transiciones suaves.
    
    Características principales:
    - Diseño responsivo con burbujas animadas de fondo
    - Efecto de transición circular al navegar
    - Botones interactivos con hover effects
    - Glassmorphism design pattern
    - Optimizado para dispositivos móviles y desktop
    
    @version 2.0.0
-->
<html lang="es">

<head>
    <!-- METADATOS BÁSICOS -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Apex - Bienvenido</title>
    <link rel="icon" href="img/logo.png" type="image/png" />
    
    <!-- BIBLIOTECA DE ICONOS IONICOS -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" />

    <style>
        /* =====================================
   RESET & BASE
===================================== */
*, *::before, *::after { 
    box-sizing: border-box; 
    margin: 0; 
    padding: 0; 
}

html { 
    font-size: 16px; 
}

body {
    font-family: "Lato", Arial, sans-serif;
    color: #2c5f7d;
    min-height: 100vh;
    background: linear-gradient(to bottom, #e8f4f8 0%, #ffffff 50%, #e8f4f8 100%);
    overflow: auto;
    position: relative;
    display: flex;
    flex-direction: column;
    padding: 0;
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

/* =====================================
   TRANSICIÓN CIRCULAR (SIMPLIFICADA)
===================================== */
.transition-circle {
    position: fixed;
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #4a90e2 0%, #5dade2 100%);
    border-radius: 50%;
    z-index: 9998;
    transform: scale(0);
    transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.transition-circle.expanding {
    transform: scale(30);
}

/* =====================================
   HEADER
===================================== */
header {
    background: linear-gradient(135deg, #87ceeb 0%, #add8e6 100%);
    padding: 1.5rem 1rem;
    text-align: center;
    border-bottom: 3px solid #4a90e2;
    box-shadow: 0 4px 12px rgba(74, 144, 226, 0.15);
    position: relative;
    z-index: 1;
}

header h1 {
    font-size: 2.3rem;
    font-weight: bold;
    color: #2c5f7d;
    text-shadow: 0 2px 4px rgba(74, 144, 226, 0.1);
    margin-bottom: 0.5rem;
}

header p {
    color: #2c5f7d;
    font-size: 1rem;
    opacity: 0.9;
}

/* =====================================
   MAIN CONTENT
===================================== */
main {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 2rem 1rem;
    position: relative;
    z-index: 1;
}

/* =====================================
   WELCOME CARD (GLASSMORPHISM)
===================================== */
.welcome-card {
    position: relative;
    width: 100%;
    max-width: 600px;
    padding: 2.5rem 2rem;
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(20px);
    border: 2px solid rgba(135, 206, 250, 0.3);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(74, 144, 226, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.5) inset;
    text-align: center;
}

.welcome-card h2 {
    font-size: 2rem;
    color: #4a90e2;
    font-weight: bold;
    margin-bottom: 1.5rem;
    text-shadow: 0 2px 4px rgba(74, 144, 226, 0.1);
}

.welcome-card p {
    font-size: 1.1rem;
    color: #2c5f7d;
    margin-bottom: 1.5rem;
    line-height: 1.6;
    opacity: 0.9;
}

.welcome-card img {
    display: block;
    margin: 1.5rem auto;
    max-width: 350px;
    height: auto;
    filter: brightness(0.8) sepia(0.3) hue-rotate(180deg) saturate(1.2);
}

/* =====================================
   BOTONES CIRCULARES
===================================== */
.btn-list ul {
    display: flex;
    justify-content: center;
    list-style: none;
    padding: 0;
    margin: 1.5rem 0;
    flex-wrap: wrap;
    gap: 1.5rem;
}

.btn-list li {
    margin: 0;
}

.btn-list a {
    position: relative;
    width: 100px;
    height: 100px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 50%;
    border: 3px solid rgba(135, 206, 250, 0.4);
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(74, 144, 226, 0.2);
}

.btn-list a:hover {
    box-shadow: 0 6px 20px rgba(74, 144, 226, 0.4);
    transform: translateY(-2px);
}

.btn-list a i {
    font-size: 2em;
    color: #4a90e2;
    z-index: 2;
    transition: all 0.3s ease;
}

.btn-list a .label {
    position: absolute;
    z-index: 2;
    color: #fff;
    font-size: 1.1rem;
    font-weight: 600;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.btn-list a::after {
    content: "";
    position: absolute;
    top: -100%;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #4a90e2 0%, #5dade2 100%);
    border-radius: 50%;
    transition: top 0.4s ease;
    z-index: 1;
}

.btn-list a:hover::after {
    top: 0;
}

.btn-list a:hover i {
    color: transparent;
}

.btn-list a:hover .label {
    opacity: 1;
}

/* =====================================
   FOOTER
===================================== */
footer {
    background: linear-gradient(135deg, #87ceeb 0%, #add8e6 100%);
    padding: 1.5rem 1rem;
    text-align: center;
    border-top: 3px solid #4a90e2;
    box-shadow: 0 -4px 12px rgba(74, 144, 226, 0.15);
    position: relative;
    z-index: 1;
}

footer p {
    margin: 0;
    font-size: 0.95rem;
    color: #2c5f7d;
}

/* =====================================
   RESPONSIVE - TABLETS
===================================== */
@media (max-width: 768px) {
    header h1 {
        font-size: 2rem;
    }

    header p {
        font-size: 0.9rem;
    }

    .welcome-card {
        padding: 2rem 1.5rem;
        max-width: 500px;
    }

    .welcome-card h2 {
        font-size: 1.75rem;
    }

    .welcome-card p {
        font-size: 1rem;
    }

    .welcome-card img {
        max-width: 280px;
    }
}

/* =====================================
   RESPONSIVE - MÓVILES
===================================== */
@media (max-width: 500px) {
    html {
        font-size: 14px;
    }

    header {
        padding: 1rem;
    }

    header h1 {
        font-size: 1.5rem;
    }

    header p {
        font-size: 0.85rem;
    }

    main {
        padding: 1rem;
    }

    .welcome-card {
        padding: 1.8rem 1.2rem;
        max-width: 100%;
    }

    .welcome-card h2 {
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .welcome-card p {
        font-size: 0.95rem;
        margin-bottom: 1rem;
    }

    .welcome-card img {
        max-width: 220px;
        margin: 1rem auto;
    }

    .btn-list a {
        width: 80px;
        height: 80px;
    }

    .btn-list a i {
        font-size: 1.6em;
    }

    .btn-list a .label {
        font-size: 1rem;
    }

    footer {
        padding: 1rem;
    }

    footer p {
        font-size: 0.85rem;
    }
}

@media (min-height: 900px) {
    .welcome-card {
        max-width: 650px;
        padding: 3rem 2.5rem;
    }
}
    </style>
</head>

<body>
    <!-- =====================================
         ELEMENTOS DE FONDO Y EFECTOS
    ===================================== -->
    
    <!-- Contenedor de burbujas animadas que actúan como fondo decorativo -->
    <div class="blob-container">
        <div class="blob"></div>  <!-- Burbuja 1: Superior izquierda -->
        <div class="blob"></div>  <!-- Burbuja 2: Inferior izquierda -->
        <div class="blob"></div>  <!-- Burbuja 3: Superior derecha -->
        <div class="blob"></div>  <!-- Burbuja 4: Centro derecha -->
        <div class="blob"></div>  <!-- Burbuja 5: Centro superior -->
    </div>

    <!-- Círculo de transición para navegación suave entre páginas -->
    <div class="transition-circle" id="transitionCircle"></div>

    <!-- =====================================
         ESTRUCTURA PRINCIPAL DE LA PÁGINA
    ===================================== -->
    
    <!-- Encabezado con título y descripción del sistema -->
    <header>
        <h1>Apex Auto Systems</h1>
        <p>Gestión de inventario inspirada en la frescura de Bonafont</p>
    </header>

    <!-- Contenido principal de la página de bienvenida -->
    <main>
        <div class="welcome-card">
            <!-- Título de bienvenida -->
            <h2>Optimiza tu inventario con facilidad</h2>
            
            <!-- Imagen corporativa del sistema -->
            <img src="img/by.png" alt="by" style="display: block; margin: 1rem auto; max-width: 350px;">
            
            <!-- Descripción del propósito del sistema -->
            <p>Apex te ayuda a administrar tu stock de manera inteligente, eficiente y sencilla.</p>

            <!-- Lista de botones de navegación -->
            <div class="btn-list">
                <ul>
                    <li>
                        <!-- Botón principal para acceder al sistema -->
                        <a href="login" id="loginBtn">
                            <i class="ion-wrench"></i>           <!-- Icono de herramienta -->
                            <span class="label">Ingresar</span>  <!-- Texto que aparece en hover -->
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </main>

    <!-- Pie de página con información de copyright -->
    <footer>
        <p>&copy; 2026 Apex Auto System | Todos los derechos reservados</p>
    </footer>

    <!-- =====================================
         FUNCIONALIDAD JAVASCRIPT
    ===================================== -->
    
    <script>
        /**
         * SISTEMA DE TRANSICIONES CIRCULARES
         * 
         * Implementa un efecto visual donde un círculo se expande desde el botón
         * clicado para crear una transición suave entre páginas.
         * 
         * Funcionamiento:
         * 1. Detecta el clic en el botón de login
         * 2. Previene la navegación inmediata
         * 3. Posiciona un círculo en el centro del botón
         * 4. Expande el círculo para cubrir toda la pantalla
         * 5. Navega a la nueva página una vez completada la animación
         */
        document.addEventListener('DOMContentLoaded', function() {
            // Referencias a los elementos del DOM
            const loginBtn = document.getElementById('loginBtn');
            const circle = document.getElementById('transitionCircle');

            // Event listener para el botón de login
            loginBtn.addEventListener('click', function(e) {
                // Prevenir la navegación inmediata
                e.preventDefault();
                
                // Calcular la posición del centro del botón
                const btnRect = this.getBoundingClientRect();
                const btnCenterX = btnRect.left + btnRect.width / 2;
                const btnCenterY = btnRect.top + btnRect.height / 2;
                
                // Posicionar el círculo de transición en el centro del botón
                // Se resta 50 porque el círculo tiene 100px de ancho/alto
                circle.style.left = (btnCenterX - 50) + 'px';
                circle.style.top = (btnCenterY - 50) + 'px';
                
                // Activar la animación de expansión
                circle.classList.add('expanding');
                
                // Redirigir después de completar la transición (400ms)
                setTimeout(function() {
                    window.location.href = loginBtn.href;
                }, 400);
            });
        });
    </script>

</body>

</html>