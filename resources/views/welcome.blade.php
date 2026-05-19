<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Origen Artesano</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>

    <!-- =========================
         NAVBAR
    ========================== -->

    <nav class="navbar">

        <div class="container nav-container">

            <a href="/" class="logo">
                Origen<span>Artesano</span>
            </a>

            <div class="nav-links">

                <!-- PRINCIPALES -->

                <a href="/catalogo">
                    Catálogo
                </a>

                <!-- <a href="/verificar/TRZ-2026-0001">
                    Certificado demo
                </a> -->

                <!-- PLATAFORMA -->

                <!-- INVITADO -->

                @guest

                    <a href="{{ route('login') }}" 
                    class="btn btn-secondary"
                    style="
                            padding:10px 22px;
                            font-size:14px;
                    ">
                        Iniciar sesión
                    </a>

                    <a href="{{ route('register') }}"
                    class="btn btn-primary"
                    style="
                            padding:10px 22px;
                            font-size:14px;
                    ">
                        Registrarse
                    </a>

                @endguest

                <!-- USUARIO -->

                @auth

                    @if(auth()->user()->role === 'admin')

                        <a href="{{ route('admin.dashboard') }}">
                            Dashboard
                        </a>

                    @elseif(auth()->user()->role === 'artesano')

                        <a href="{{ route('artisan.dashboard') }}">
                            Dashboard
                        </a>

                    @elseif(auth()->user()->role === 'comprador')

                        <a href="{{ route('client.dashboard') }}">
                            Dashboard
                        </a>

                        <a href="{{ route('client.cart.index') }}">
                            Carrito
                        </a>

                        <a href="{{ route('client.orders.index') }}">
                            Pedidos
                        </a>


                    @endif

                @endauth

            </div>

        </div>

    </nav>

    <!-- =========================
         HERO
    ========================== -->

    <main>

        <section class="hero">

            <div class="container hero-grid">

                <!-- TEXTO -->

                <div>

                    <span class="hero-tag">
                        Plataforma de trazabilidad artesanal
                    </span>

                    <h1 class="hero-title">
                        Donde vive la <strong>artesanía mexicana.</strong>
                    </h1>

                    <p class="hero-text">
                        Certifica el origen, proceso y autenticidad de piezas artesanales mediante registros digitales,
                        trazabilidad y verificación mediante códigos QR.
                    </p>

                    <!-- BOTONES -->

                    <div class="hero-buttons">

                        <a href="/catalogo" class="btn btn-primary">
                            Ver catálogo
                        </a>

                        @guest

                            <a href="{{ route('register') }}" class="btn btn-outline">
                                Registrarse
                            </a>

                            <a href="{{ route('login') }}" class="btn btn-outline">
                                Iniciar sesión
                            </a>

                        @endguest

                        @auth

                            @if(auth()->user()->role === 'admin')

                                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">
                                    Panel admin
                                </a>

                            @elseif(auth()->user()->role === 'artesano')

                                <a href="{{ route('artisan.dashboard') }}" class="btn btn-outline">
                                    Panel artesano
                                </a>

                            @elseif(auth()->user()->role === 'comprador')

                                <a href="{{ route('client.dashboard') }}" class="btn btn-outline">
                                    Panel cliente
                                </a>

                            @endif

                        @endauth

                        <a href="/verificar/TRZ-2026-0001" class="btn btn-outline">
                            Ver certificado demo
                        </a>

                       

                    </div>

                </div>

                <!-- IMAGEN + QR -->

                <div class="hero-image">

                    <div class="hero-image-wrapper">

                        <img
                            src="{{ asset('images/artesanias.jpg') }}"
                            alt="Artesanía mexicana">

                    </div>

                    <!-- TARJETA QR -->

                    <div class="certificate-card">

                        <div>

                            <p class="certificate-label">
                                Certificado Digital
                            </p>

                            <p class="certificate-id">
                                TRZ-2026-0001
                            </p>

                            <div style="
                                margin-top:12px;
                                color:#a3a3a3;
                                line-height:1.7;
                                font-size:14px;
                            ">

                                <p>
                                    <strong style="color:white;">
                                        Artesano:
                                    </strong>

                                    Raíces de Barro
                                </p>

                                <p>
                                    <strong style="color:white;">
                                        Origen:
                                    </strong>

                                    Dolores Hidalgo, Guanajuato
                                </p>

                                <p>
                                    <strong style="color:white;">
                                        Estado:
                                    </strong>

                                    Certificado
                                </p>

                            </div>

                        </div>

                        <!-- QR -->

                        <div style="
                            background:white;
                            padding:12px;
                            border-radius:10px;
                            min-width:120px;
                        ">

                            <img
                                src="/storage/qrs/TRZ-2026-0001.svg"
                                alt="QR certificado"
                                style="
                                    width:100px;
                                    height:100px;
                                    object-fit:contain;
                                ">

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- =========================
             TRUST BAR
        ========================== -->

        <!-- <section class="trust-bar">

            <div class="container trust-content">

                <span>CERÁMICA</span>

                <span>TALAVERA</span>

                <span>TEXTILES</span>

                <span>ALEBRIJES</span>

                <span>BARRO</span>

                <span>ARTE HUICHOL</span>

            </div>

        </section> -->

        <!-- =========================
             FEATURES
        ========================== -->

        <section id="como-funciona" class="section features">

            <div class="container">

                <h2 class="section-title">
                    Del taller artesanal al certificado digital
                </h2>

                <div class="section-line"></div>

                <div class="features-grid">

                    <!-- FEATURE 1 -->

                    <div class="feature-card">

                        <div class="feature-number">
                            01
                        </div>

                        <h3>
                            Registro
                        </h3>

                        <p>
                            El artesano registra su taller, materiales y piezas dentro de la plataforma.
                        </p>

                    </div>

                    <!-- FEATURE 2 -->

                    <div class="feature-card">

                        <div class="feature-number">
                            02
                        </div>

                        <h3>
                            Trazabilidad
                        </h3>

                        <p>
                            Se documenta el proceso de creación, técnicas tradicionales y autenticidad.
                        </p>

                    </div>

                    <!-- FEATURE 3 -->

                    <div class="feature-card">

                        <div class="feature-number">
                            03
                        </div>

                        <h3>
                            Verificación
                        </h3>

                        <p>
                            El comprador puede escanear el QR para validar el origen y certificado digital.
                        </p>

                    </div>

                </div>

            </div>

        </section>

       

    </main>

</body>

</html>