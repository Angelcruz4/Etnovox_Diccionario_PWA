<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <title>@yield('title', 'EtnoVox Admin')</title>

    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <script src="{{ asset('js/register-sw.js') }}" defer></script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Montserrat:wght@700;800;900&display=swap"
        rel="stylesheet">

    {{-- FAVICON --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <!-- Estilos principales -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Estilos adicionales del admin moderno -->
    <style>
        /* ============================================
        HEADER ADMIN MODERNO CON GLASSMORPHISM
        ============================================ */
        .header-admin-modern {
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 12px 30px;
            background: rgba(10, 10, 10, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .header-admin-modern.scrolled {
            background: rgba(10, 10, 10, 0.92);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
        }

        .logo-container-admin {
            display: flex;
            align-items: center;
            text-decoration: none;
            gap: 12px;
        }

        .logo-img-admin-modern {
            height: 45px;
            width: auto;
            display: block;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .logo-img-admin-modern:hover {
            transform: scale(1.05) rotate(-2deg);
        }

        .logo-text-admin {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }

        .logo-text-admin span {
            background: linear-gradient(135deg, var(--text-main), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .logo-text-admin .admin-badge {
            font-size: 10px;
            font-weight: 700;
            color: var(--primary);
            background: rgba(166, 166, 166, 0.12);
            padding: 2px 10px;
            border-radius: 12px;
            margin-left: 6px;
            font-family: 'Inter', sans-serif;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            -webkit-text-fill-color: var(--primary);
        }

        /* ============================================
        NAVEGACIÓN ADMIN MODERNA
        ============================================ */
        .main-nav-admin-modern {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .main-nav-admin-modern a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            padding: 6px 14px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }

        .main-nav-admin-modern a:hover {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.04);
        }

        .main-nav-admin-modern a::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 50%;
            height: 2px;
            background: var(--primary);
            border-radius: 2px;
            transition: transform 0.3s ease;
        }

        .main-nav-admin-modern a:hover::after {
            transform: translateX(-50%) scaleX(1);
        }

        .main-nav-admin-modern .nav-divider {
            width: 1px;
            height: 20px;
            background: var(--border-color);
            opacity: 0.3;
            margin: 0 4px;
        }

        /* ============================================
        DROPDOWN ADMIN MODERNO
        ============================================ */
        .profile-dropdown-admin-modern {
            position: relative;
            display: inline-block;
        }

        .profile-toggle-admin-modern {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            background: transparent;
            border: none;
            color: var(--text-main);
            padding: 4px 12px 4px 4px;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-size: 13px;
            font-weight: 500;
        }

        .profile-toggle-admin-modern:hover {
            background: rgba(255, 255, 255, 0.04);
        }

        .profile-avatar-admin-modern {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--primary);
            color: var(--bg-base);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            overflow: hidden;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .profile-toggle-admin-modern:hover .profile-avatar-admin-modern {
            transform: scale(1.05);
        }

        .profile-avatar-admin-modern img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-caret-admin-modern {
            font-size: 12px;
            color: var(--text-muted);
            transition: transform 0.3s ease;
        }

        .profile-dropdown-admin-modern.open .profile-caret-admin-modern {
            transform: rotate(180deg);
        }

        .dropdown-menu-admin-modern {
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

        .profile-dropdown-admin-modern.open .dropdown-menu-admin-modern {
            display: block;
            animation: dropdownFadeAdmin 0.25s ease;
        }

        @keyframes dropdownFadeAdmin {
            from {
                opacity: 0;
                transform: translateY(-8px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .dropdown-item-admin-modern {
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

        .dropdown-item-admin-modern:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(4px);
        }

        .dropdown-item-admin-modern i {
            font-size: 18px;
            width: 24px;
            color: var(--text-muted);
            transition: color 0.2s ease;
        }

        .dropdown-item-admin-modern:hover i {
            color: var(--text-main);
        }

        .dropdown-item-admin-modern.danger {
            color: #f87171;
        }

        .dropdown-item-admin-modern.danger i {
            color: #f87171;
        }

        .dropdown-item-admin-modern.danger:hover {
            background: rgba(248, 113, 113, 0.08);
            color: #fca5a5;
        }

        .dropdown-item-admin-modern.danger:hover i {
            color: #fca5a5;
        }

        .dropdown-divider-admin-modern {
            height: 1px;
            background: rgba(255, 255, 255, 0.06);
            margin: 4px 8px;
        }

        /* ============================================
        RESPONSIVE ADMIN
        ============================================ */
        @media (max-width: 1024px) {
            .header-admin-modern {
                padding: 10px 20px;
            }

            .main-nav-admin-modern a {
                font-size: 12px;
                padding: 5px 10px;
            }

            .logo-text-admin {
                font-size: 18px;
            }
        }

        @media (max-width: 768px) {
            .header-admin-modern {
                padding: 8px 16px;
                min-height: 60px;
                flex-wrap: wrap;
            }

            .logo-img-admin-modern {
                height: 35px;
            }

            .logo-text-admin {
                font-size: 16px;
            }

            .logo-text-admin .admin-badge {
                font-size: 8px;
                padding: 1px 8px;
            }

            .main-nav-admin-modern {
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
                padding: 12px 16px 20px;
                border-top: 1px solid rgba(255, 255, 255, 0.04);
                gap: 2px;
                animation: mobileMenuSlideAdmin 0.3s ease;
            }

            .main-nav-admin-modern.open {
                display: flex;
            }

            @keyframes mobileMenuSlideAdmin {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .main-nav-admin-modern a {
                padding: 10px 14px;
                font-size: 14px;
                border-radius: 8px;
                width: 100%;
            }

            .main-nav-admin-modern a::after {
                display: none;
            }

            .main-nav-admin-modern .nav-divider {
                display: none;
            }

            .profile-dropdown-admin-modern {
                width: 100%;
                margin-top: 2px;
            }

            .profile-toggle-admin-modern {
                padding: 10px 14px;
                width: 100%;
                border-radius: 8px;
                justify-content: flex-start;
            }

            .profile-name-admin-modern {
                flex: 1;
                text-align: left;
            }

            .dropdown-menu-admin-modern {
                position: static;
                width: 100%;
                margin-top: 4px;
                box-shadow: none;
                border: none;
                background: rgba(255, 255, 255, 0.02);
                padding: 4px 0;
                border-radius: 8px;
            }

            .dropdown-item-admin-modern {
                padding: 10px 14px;
            }

            .dropdown-item-admin-modern:hover {
                transform: none;
            }

            /* Menú hamburguesa admin */
            .menu-toggle-admin-modern {
                display: block !important;
            }
        }

        @media (max-width: 480px) {
            .header-admin-modern {
                padding: 6px 12px;
                min-height: 52px;
            }

            .logo-img-admin-modern {
                height: 28px;
            }

            .logo-text-admin {
                font-size: 14px;
            }

            .logo-text-admin .admin-badge {
                font-size: 7px;
                padding: 1px 6px;
            }

            .menu-toggle-admin-modern {
                font-size: 20px !important;
                padding: 4px !important;
            }

            .main-nav-admin-modern a {
                font-size: 13px;
                padding: 8px 12px;
            }
        }

        /* ============================================
        BOTÓN HAMBURGUESA ADMIN
        ============================================ */
        .menu-toggle-admin-modern {
            display: none;
            background: none;
            border: none;
            color: var(--text-main);
            font-size: 22px;
            cursor: pointer;
            padding: 6px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1001;
        }

        .menu-toggle-admin-modern:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--primary);
        }

        .menu-toggle-admin-modern .menu-icon {
            display: block;
            transition: transform 0.3s ease;
        }

        .menu-toggle-admin-modern.open .menu-icon {
            transform: rotate(90deg);
        }

        /* ============================================
        ADMIN WRAPPER MEJORADO
        ============================================ */
        .admin-wrapper {
            max-width: 1200px;
            margin: 30px auto 60px;
            padding: 0 20px;
        }

        .admin-intro h1 {
            font-size: 36px;
            margin-bottom: 8px;
            font-family: 'Montserrat', sans-serif;
        }

        .admin-intro p {
            color: var(--text-muted);
            margin-bottom: 28px;
        }

        .admin-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }

        .admin-stat-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 16px;
            transition: all 0.3s ease;
        }

        .admin-stat-card:hover {
            transform: translateY(-2px);
            border-color: var(--text-muted);
        }

        .admin-stat-card p {
            color: var(--text-muted);
            font-size: 13px;
            margin-bottom: 8px;
        }

        .admin-stat-card strong {
            font-size: 28px;
            font-family: 'Montserrat', sans-serif;
        }

        .admin-stat-highlight {
            background: linear-gradient(145deg, #2D2D2D, #1A1A1A);
            border-color: #8A8A8A;
        }

        .admin-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        .admin-card:hover {
            border-color: rgba(255, 255, 255, 0.06);
        }

        .admin-filters {
            display: grid;
            grid-template-columns: minmax(220px, 2fr) minmax(180px, 1fr) minmax(160px, 220px);
            gap: 14px;
            margin-bottom: 16px;
        }

        .admin-table-wrap {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            overflow: auto;
            background-color: var(--bg-card);
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .admin-table th,
        .admin-table td {
            text-align: left;
            padding: 14px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 14px;
        }

        .admin-table th {
            color: var(--text-muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .admin-table-btn {
            border: 1px solid var(--border-color);
            background: transparent;
            color: var(--text-main);
            border-radius: 999px;
            padding: 7px 12px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            font-size: 13px;
            transition: all 0.2s ease;
        }

        .admin-table-btn:hover {
            border-color: var(--text-main);
            background: rgba(255, 255, 255, 0.05);
        }

        .admin-pagination {
            margin-top: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .admin-pagination-summary {
            color: var(--text-muted);
            font-size: 13px;
        }

        .admin-pagination-controls {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .admin-page-btn {
            border: 1px solid var(--border-color);
            background-color: transparent;
            color: var(--text-main);
            border-radius: 999px;
            padding: 6px 11px;
            font-size: 13px;
            cursor: pointer;
        }

        .admin-page-btn:hover:not(:disabled) {
            border-color: var(--text-main);
        }

        .admin-page-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .admin-page-btn.is-active {
            background-color: var(--text-main);
            color: var(--bg-base);
            border-color: var(--text-main);
        }

        @media (max-width: 768px) {
            .admin-filters {
                grid-template-columns: 1fr;
            }

            .admin-stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .admin-intro h1 {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .admin-stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    {{-- ============================================
    HEADER ADMIN MODERNO
    ============================================ --}}
    <header class="header-admin-modern" id="headerAdminModern">
        <a href="{{ route('admin.dashboard') }}" class="logo-container-admin">
            <img src="{{ asset('img/Icono_Aplicacion.png') }}" alt="EtnoVox" class="logo-img-admin-modern">
            <span class="logo-text-admin">
                Etno<span>Vox</span>
                <span class="admin-badge">Admin</span>
            </span>
        </a>

        <!-- Botón hamburguesa admin -->
        <button class="menu-toggle-admin-modern" id="menuToggleAdmin" aria-label="Abrir menú">
            <i class="bi bi-list menu-icon"></i>
        </button>

        <!-- Navegación admin -->
        <nav class="main-nav-admin-modern" id="mainNavAdmin">
            <a href="{{ route('admin.dashboard') }}" style="margin-left: 0;">Dashboard</a>
            <a href="{{ route('admin.usuarios.index') }}">Usuarios</a>
            <a href="{{ route('admin.planes.index') }}">Planes</a>
            <a href="{{ route('admin.suscripciones.index') }}">Suscripciones</a>
            <a href="{{ route('admin.transacciones.index') }}">Transacciones</a>
            <span class="nav-divider"></span>

            <!-- Menú de Perfil Admin -->
            <div class="profile-dropdown-admin-modern" id="profileDropdownAdmin">
                <button class="profile-toggle-admin-modern" type="button" id="profileToggleAdmin">
                    <span class="profile-avatar-admin-modern">
                        @if (Auth::user()->avatar)
                            <img src="{{ Auth::user()->avatar }}" alt="Foto de perfil">
                        @else
                            <span class="profile-initials">{{ Auth::user()->initials }}</span>
                        @endif
                    </span>
                    <span class="profile-name-admin-modern">{{ Auth::user()->name }}</span>
                    <i class="bi bi-chevron-down profile-caret-admin-modern"></i>
                </button>
                <div class="dropdown-menu-admin-modern" id="profileMenuAdmin">
                    <a href="{{ route('profile.edit') }}" class="dropdown-item-admin-modern">
                        <i class="bi bi-person-circle"></i> Editar Perfil
                    </a>
                    <div class="dropdown-divider-admin-modern"></div>
                    <form method="POST" action="{{ route('logout') }}" class="dropdown-form">
                        @csrf
                        <button type="submit" class="dropdown-item-admin-modern danger">
                            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                        </button>
                    </form>
                </div>
            </div>
        </nav>
    </header>

    {{-- CONTENIDO PRINCIPAL --}}
    <main>
        @yield('content')
    </main>

    {{-- ============================================
    SCRIPTS
    ============================================ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ============================================
            // 1. HEADER SCROLL EFFECT
            // ============================================
            const header = document.getElementById('headerAdminModern');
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
            // 2. MENÚ HAMBURGUESA ADMIN
            // ============================================
            const menuToggle = document.getElementById('menuToggleAdmin');
            const mainNav = document.getElementById('mainNavAdmin');

            if (menuToggle && mainNav) {
                menuToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    this.classList.toggle('open');
                    mainNav.classList.toggle('open');
                });
            }

            // ============================================
            // 3. DROPDOWN DEL PERFIL ADMIN
            // ============================================
            const profileToggle = document.getElementById('profileToggleAdmin');
            const profileDropdown = document.getElementById('profileDropdownAdmin');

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

                // Cerrar al hacer clic en un enlace del menú
                const profileMenu = document.getElementById('profileMenuAdmin');
                if (profileMenu) {
                    profileMenu.addEventListener('click', function(e) {
                        if (e.target.tagName === 'A' || e.target.closest('a')) {
                            profileDropdown.classList.remove('open');
                        }
                    });
                }
            }

            // ============================================
            // 4. CERRAR MENÚ AL HACER CLIC EN UN ENLACE
            // ============================================
            const navLinks = document.querySelectorAll('.main-nav-admin-modern a:not(.profile-toggle-admin-modern)');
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

        });
    </script>
</body>

</html>