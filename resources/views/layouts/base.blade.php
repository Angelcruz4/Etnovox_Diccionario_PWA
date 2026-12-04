<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#ffffff">
    <title>@yield('title', 'EtnoVox')</title>

    <!-- Manifest.json -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <script src="{{ asset('js/register-sw.js') }}" defer></script>
    <script src="{{ asset('js/offline-dictionary.js') }}" defer></script>

    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Montserrat:wght@700;800;900&display=swap"
        rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <!-- Estilos principales -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Estilos adicionales del layout -->
    <style>
        /* ============================================
        HEADER MODERNO CON GLASSMORPHISM
        ============================================ */
        .header-modern {
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 16px 40px;
            background: rgba(10, 10, 10, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .header-modern.scrolled {
            background: rgba(10, 10, 10, 0.92);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
        }

        .logo-container {
            display: flex;
            align-items: center;
            text-decoration: none;
            gap: 12px;
        }

        .logo-img-modern {
            height: 55px;
            width: auto;
            display: block;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .logo-img-modern:hover {
            transform: scale(1.05) rotate(-2deg);
        }

        .logo-text {
            font-family: 'Montserrat', sans-serif;
            font-size: 22px;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }

        .logo-text span {
            background: linear-gradient(135deg, var(--text-main), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ============================================
        NAVEGACIÓN MODERNA
        ============================================ */
        .main-nav-modern {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .main-nav-modern a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }

        .main-nav-modern a:hover {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.04);
        }

        .main-nav-modern a::after {
            content: '';
            position: absolute;
            bottom: 4px;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 60%;
            height: 2px;
            background: var(--primary);
            border-radius: 2px;
            transition: transform 0.3s ease;
        }

        .main-nav-modern a:hover::after {
            transform: translateX(-50%) scaleX(1);
        }

        .main-nav-modern .nav-divider {
            width: 1px;
            height: 24px;
            background: var(--border-color);
            opacity: 0.3;
            margin: 0 6px;
        }

        /* ============================================
        BOTÓN HAMBURGUESA MODERNO
        ============================================ */
        .menu-toggle-modern {
            display: none;
            background: none;
            border: none;
            color: var(--text-main);
            font-size: 24px;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1001;
        }

        .menu-toggle-modern:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--primary);
        }

        .menu-toggle-modern .menu-icon {
            display: block;
            transition: transform 0.3s ease;
        }

        .menu-toggle-modern.open .menu-icon {
            transform: rotate(90deg);
        }

        /* ============================================
        DROPDOWN MODERNO
        ============================================ */
        .profile-dropdown-modern {
            position: relative;
            display: inline-block;
        }

        .profile-toggle-modern {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            background: transparent;
            border: none;
            color: var(--text-main);
            padding: 6px 12px 6px 6px;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }

        .profile-toggle-modern:hover {
            background: rgba(255, 255, 255, 0.04);
        }

        .profile-avatar-modern {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--primary);
            color: var(--bg-base);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            overflow: hidden;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .profile-toggle-modern:hover .profile-avatar-modern {
            transform: scale(1.05);
        }

        .profile-avatar-modern img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-caret-modern {
            font-size: 12px;
            color: var(--text-muted);
            transition: transform 0.3s ease;
        }

        .profile-dropdown-modern.open .profile-caret-modern {
            transform: rotate(180deg);
        }

        /* ✅ CORREGIDO: El menú se muestra con la clase 'open' en el contenedor */
        .dropdown-menu-modern {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 12px);
            min-width: 220px;
            background: var(--bg-card);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 12px;
            padding: 8px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            z-index: 1002;
        }

        /* ✅ Cuando el contenedor tiene la clase 'open', mostramos el menú */
        .profile-dropdown-modern.open .dropdown-menu-modern {
            display: block;
            animation: dropdownFade 0.25s ease;
        }

        @keyframes dropdownFade {
            from {
                opacity: 0;
                transform: translateY(-8px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .dropdown-item-modern {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            color: var(--text-main);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.2s ease;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }

        .dropdown-item-modern:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(4px);
        }

        .dropdown-item-modern i {
            font-size: 18px;
            width: 24px;
            color: var(--text-muted);
            transition: color 0.2s ease;
        }

        .dropdown-item-modern:hover i {
            color: var(--text-main);
        }

        .dropdown-item-modern.danger {
            color: #f87171;
        }

        .dropdown-item-modern.danger i {
            color: #f87171;
        }

        .dropdown-item-modern.danger:hover {
            background: rgba(248, 113, 113, 0.08);
            color: #fca5a5;
        }

        .dropdown-item-modern.danger:hover i {
            color: #fca5a5;
        }

        .dropdown-divider-modern {
            height: 1px;
            background: rgba(255, 255, 255, 0.06);
            margin: 4px 8px;
        }

        /* ============================================
        MOBILE NAV
        ============================================ */
        @media (max-width: 768px) {
            .header-modern {
                padding: 12px 16px;
                min-height: 64px;
            }

            .logo-img-modern {
                height: 40px;
            }

            .logo-text {
                font-size: 18px;
            }

            .menu-toggle-modern {
                display: block;
            }

            .main-nav-modern {
                display: none;
                flex-direction: column;
                align-items: stretch;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: rgba(10, 10, 10, 0.98);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                padding: 16px 20px 24px;
                border-top: 1px solid rgba(255, 255, 255, 0.04);
                gap: 2px;
                animation: mobileMenuSlide 0.3s ease;
            }

            .main-nav-modern.open {
                display: flex;
            }

            @keyframes mobileMenuSlide {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .main-nav-modern a {
                padding: 12px 16px;
                font-size: 15px;
                border-radius: 8px;
                width: 100%;
            }

            .main-nav-modern a::after {
                display: none;
            }

            .main-nav-modern .nav-divider {
                display: none;
            }

            .profile-dropdown-modern {
                width: 100%;
                margin-top: 2px;
            }

            .profile-toggle-modern {
                padding: 12px 16px;
                width: 100%;
                border-radius: 8px;
                justify-content: flex-start;
            }

            .profile-name-modern {
                flex: 1;
                text-align: left;
            }

            .dropdown-menu-modern {
                position: static;
                width: 100%;
                margin-top: 4px;
                box-shadow: none;
                border: none;
                background: rgba(255, 255, 255, 0.02);
                padding: 4px 0;
                border-radius: 8px;
            }

            .dropdown-item-modern {
                padding: 10px 16px;
            }

            .dropdown-item-modern:hover {
                transform: none;
            }
        }

        @media (max-width: 480px) {
            .header-modern {
                padding: 8px 12px;
                min-height: 56px;
            }

            .logo-img-modern {
                height: 32px;
            }

            .logo-text {
                font-size: 16px;
            }

            .menu-toggle-modern {
                font-size: 20px;
                padding: 6px;
            }

            .main-nav-modern a {
                font-size: 14px;
                padding: 10px 14px;
            }
        }

        /* ============================================
        FOOTER MODERNO
        ============================================ */
        .footer-modern {
            background: var(--bg-card);
            border-top: 1px solid rgba(255, 255, 255, 0.04);
            padding: 60px 40px 24px;
            margin-top: 80px;
        }

        .footer-modern-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 48px;
            padding-bottom: 40px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        }

        .footer-modern-brand {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .footer-modern-logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
            display: block;
            filter: brightness(0) invert(1);
            transition: transform 0.3s ease;
        }

        .footer-modern-logo:hover {
            transform: scale(1.05) rotate(-2deg);
        }

        .footer-modern-tagline {
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 500;
            line-height: 1.6;
        }

        .footer-modern-links {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .footer-modern-column h4 {
            color: var(--text-main);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 16px;
            font-family: 'Montserrat', sans-serif;
        }

        .footer-modern-column a {
            color: var(--text-muted);
            text-decoration: none;
            display: block;
            padding: 6px 0;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .footer-modern-column a:hover {
            color: var(--text-main);
            transform: translateX(4px);
        }

        .footer-modern-column a::before {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 1px;
            background: var(--primary);
            transition: width 0.3s ease;
        }

        .footer-modern-column a:hover::before {
            width: 20px;
        }

        .footer-modern-bottom {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .footer-modern-social {
            display: flex;
            gap: 12px;
        }

        .footer-modern-social a {
            color: var(--text-muted);
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.04);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .footer-modern-social a:hover {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-3px);
        }

        .footer-modern-copy {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
        }

        /* Responsive Footer */
        @media (max-width: 1024px) {
            .footer-modern {
                padding: 40px 24px 20px;
            }

            .footer-modern-content {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .footer-modern-brand {
                align-items: center;
                text-align: center;
            }

            .footer-modern-logo {
                width: 60px;
                height: 60px;
            }

            .footer-modern-links {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .footer-modern-links {
                grid-template-columns: repeat(2, 1fr);
                gap: 24px;
            }

            .footer-modern-bottom {
                flex-direction: column;
                text-align: center;
                gap: 16px;
            }

            .footer-modern-social a {
                width: 36px;
                height: 36px;
                font-size: 17px;
            }
        }

        @media (max-width: 480px) {
            .footer-modern {
                padding: 30px 16px 16px;
                margin-top: 40px;
            }

            .footer-modern-links {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .footer-modern-column h4 {
                margin-bottom: 8px;
            }

            .footer-modern-copy {
                font-size: 12px;
            }

            .footer-modern-logo {
                width: 50px;
                height: 50px;
            }
        }
    </style>
</head>

<body>

    {{-- ============================================
    HEADER MODERNO
    ============================================ --}}
    <header class="header-modern" id="headerModern">
        <a href="{{ route('inicio') }}" class="logo-container">
            <img src="{{ asset('img/Icono_Aplicacion.png') }}" alt="Logotipo EtnoVox" class="logo-img-modern">
            <span class="logo-text">Etno<span>Vox</span></span>
        </a>

        <!-- Botón hamburguesa -->
        <button class="menu-toggle-modern" id="menuToggleModern" aria-label="Abrir menú">
            <i class="bi bi-list menu-icon"></i>
        </button>

        <!-- Navegación -->
        <nav class="main-nav-modern" id="mainNavModern">
            <a href="{{ route('inicio') }}">Inicio</a>
            <a href="{{ route('nosotros') }}">Proyecto</a>
            <a href="{{ route('equipo') }}">Equipo</a>
            <a href="{{ route('descargar') }}">Descargar</a>
            @auth
                @if (!Auth::user()->isAdmin())
                    <a href="{{ route('dashboard') }}" class="nav-dictionary-link">Diccionario</a>
                @endif
            @endauth
            <a href="{{ route('ayuda') }}">Ayuda</a>
            <span class="nav-divider"></span>

            @guest
                <a href="{{ route('register') }}" class="nav-light">Registrarse</a>
                <a href="{{ route('login') }}" class="nav-light">Iniciar sesión</a>
            @endguest

            @auth
                <!-- Menú de Perfil -->
                <div class="profile-dropdown-modern" id="profileDropdown">
                    <button class="profile-toggle-modern" type="button" id="profileToggle">
                        <span class="profile-avatar-modern">
                            @if (Auth::user()->avatar)
                                <img src="{{ Auth::user()->avatar }}" alt="Foto de perfil">
                            @else
                                <span class="profile-initials">{{ Auth::user()->initials }}</span>
                            @endif
                        </span>
                        <span class="profile-name-modern">{{ Auth::user()->name }}</span>
                        <i class="bi bi-chevron-down profile-caret-modern"></i>
                    </button>
                    <div class="dropdown-menu-modern" id="profileMenu">
                        <a href="{{ route('admin_cuenta') }}" class="dropdown-item-modern">
                            <i class="bi bi-person-circle"></i> Administrar cuenta
                        </a>
                        <div class="dropdown-divider-modern"></div>
                        <form method="POST" action="{{ route('logout') }}" class="dropdown-form">
                            @csrf
                            <button type="submit" class="dropdown-item-modern danger">
                                <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </nav>
    </header>

    {{-- CONTENIDO PRINCIPAL --}}
    <main>
        @yield('contenido')
    </main>

    {{-- ============================================
    FOOTER MODERNO
    ============================================ --}}
    <footer class="footer-modern">
        <div class="footer-modern-content">
            <div class="footer-modern-brand">
                <img src="{{ asset('img/Icono_Aplicacion.png') }}" alt="EtnoVox" class="footer-modern-logo">
                <p class="footer-modern-tagline">Rompiendo barreras lingüísticas en la salud</p>
            </div>

            <div class="footer-modern-links">
                <div class="footer-modern-column">
                    <h4>Producto</h4>
                    <a href="{{ route('inicio') }}">Inicio</a>
                    <a href="{{ route('inicio') }}#planes">Planes</a>
                    <a href="{{ route('descargar') }}">Descargar</a>
                    <a href="{{ route('ayuda') }}">Ayuda</a>
                </div>

                <div class="footer-modern-column">
                    <h4>Compañía</h4>
                    <a href="{{ route('nosotros') }}">Sobre nosotros</a>
                    <a href="{{ route('equipo') }}">Equipo desarrollador</a>
                </div>

                <div class="footer-modern-column">
                    <h4>Legal</h4>
                    <a href="{{ route('terminos') }}">Términos de servicio</a>
                    <a href="{{ route('privacidad') }}">Aviso de privacidad</a>
                </div>

                <div class="footer-modern-column">
                    <h4>Síguenos</h4>
                    <a href="https://www.facebook.com/share/1JRmskiv2S/" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-facebook"></i> Facebook
                    </a>
                    <a href="https://www.instagram.com/etnovoxai?igsh=aGRzenk4dnJqd2Q3" target="_blank"
                        rel="noopener noreferrer">
                        <i class="bi bi-instagram"></i> Instagram
                    </a>
                    <a href="https://x.com/ETNOVOX" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-twitter-x"></i> Twitter/X
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-modern-bottom">
            <div class="footer-modern-social">
                <a href="https://www.facebook.com/share/1JRmskiv2S/" target="_blank" rel="noopener noreferrer"
                    aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="https://www.instagram.com/etnovoxai?igsh=aGRzenk4dnJqd2Q3" target="_blank"
                    rel="noopener noreferrer" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="https://x.com/ETNOVOX" target="_blank" rel="noopener noreferrer" aria-label="Twitter/X"><i
                        class="bi bi-twitter-x"></i></a>
            </div>
            <p class="footer-modern-copy">
                &copy; {{ date('Y') }} EtnoVox. Todos los derechos reservados.
            </p>
        </div>
    </footer>

    {{-- ============================================
    SCRIPTS
    ============================================ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ============================================
            // 1. HEADER SCROLL EFFECT
            // ============================================
            const header = document.getElementById('headerModern');
            let lastScroll = 0;

            window.addEventListener('scroll', function() {
                const currentScroll = window.pageYOffset;
                if (currentScroll > 20) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
                lastScroll = currentScroll;
            });

            // ============================================
            // 2. MENÚ HAMBURGUESA
            // ============================================
            const menuToggle = document.getElementById('menuToggleModern');
            const mainNav = document.getElementById('mainNavModern');

            if (menuToggle && mainNav) {
                menuToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    this.classList.toggle('open');
                    mainNav.classList.toggle('open');
                });
            }

            // ============================================
            // 3. DROPDOWN DEL PERFIL (CORREGIDO)
            // ============================================
            const profileToggle = document.getElementById('profileToggle');
            const profileDropdown = document.getElementById('profileDropdown');

            if (profileToggle && profileDropdown) {
                // Abrir/cerrar al hacer clic en el botón
                profileToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    profileDropdown.classList.toggle('open');
                });

                // Cerrar al hacer clic fuera
                document.addEventListener('click', function(e) {
                    if (!profileDropdown.contains(e.target)) {
                        profileDropdown.classList.remove('open');
                    }
                });

                // ✅ Cerrar al hacer clic en un enlace del menú
                const profileMenu = document.getElementById('profileMenu');
                if (profileMenu) {
                    profileMenu.addEventListener('click', function(e) {
                        // Si el clic es en un enlace (no en un botón de formulario)
                        if (e.target.tagName === 'A' || e.target.closest('a')) {
                            profileDropdown.classList.remove('open');
                        }
                    });
                }
            }

            // ============================================
            // 4. CERRAR MENÚ AL HACER CLIC EN UN ENLACE
            // ============================================
            const navLinks = document.querySelectorAll('.main-nav-modern a:not(.profile-toggle-modern)');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        mainNav.classList.remove('open');
                        menuToggle.classList.remove('open');
                    }
                });
            });

            // ============================================
            // 5. CERRAR MENÚ AL HACER CLIC FUERA
            // ============================================
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    if (!mainNav?.contains(e.target) && !menuToggle?.contains(e.target)) {
                        mainNav?.classList.remove('open');
                        menuToggle?.classList.remove('open');
                    }
                }
            });

            // ============================================
            // 6. FAQ (si existe en la página)
            // ============================================
            document.querySelectorAll('.faq-item').forEach(item => {
                const question = item.querySelector('.faq-question');
                if (question) {
                    question.addEventListener('click', () => {
                        item.classList.toggle('active');
                    });
                }
            });

        });
    </script>
</body>

</html>
