<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel cliente | Origen Artesano</title>

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>

    <!-- NAVBAR -->

    <nav class="navbar">

        <div class="container nav-container">

            <a href="{{ route('client.dashboard') }}"
               class="logo">

                Origen <span>Artesano</span>

            </a>

            <div class="nav-links">

                <a href="/cliente/dashboard">
                    Home
                </a>

                <a href="/catalogo">
                    Catálogo
                </a>

                <a href="/cliente/carrito">
                    Carrito
                </a>

                <a href="/cliente/pedidos">
                    Pedidos
                </a>

                <!-- <a href="/verificar/TRZ-2026-0001">
                    Certificados
                </a> -->

            </div>

            <form method="POST"
                  action="{{ route('logout') }}">

                @csrf

                <button type="submit"
                        class="btn btn-outline">

                    Cerrar sesión

                </button>

            </form>

        </div>

    </nav>

    <!-- HERO -->

    <section class="hero">

        <div class="container hero-grid">

            <div>

                <span class="hero-tag">
                    Panel del cliente
                </span>

                <h1 class="hero-title">

                    Bienvenido
                    <strong>{{ $user->name }}</strong>

                </h1>

                <p class="hero-text">

                    Explora piezas artesanales certificadas,
                    consulta pedidos, administra tu carrito y
                    verifica autenticidad digital mediante
                    certificados y códigos QR.

                </p>

                <div class="hero-buttons">

                    <a href="/catalogo"
                       class="btn btn-primary">

                        Explorar catálogo

                    </a>

                    <a href="/cliente/pedidos"
                       class="btn btn-outline">

                        Mis pedidos

                    </a>

                </div>

            </div>

            <!-- STATS -->

            <div class="features-grid">

                <div class="feature-card">

                    <div class="feature-number">
                        𐃢
                    </div>

                    <h3 style= "font-weight:bold;">
                        Productos
                    </h3>

                    <p>

                        {{ $availableProducts }}
                        piezas artesanales disponibles.

                    </p>

                </div>

                <div class="feature-card">

                    <div class="feature-number">
                        𐃡
                    </div>

                    <h3 style= "font-weight:bold;">
                        Certificadas
                    </h3>

                    <p>

                        {{ $certifiedProducts }}
                        piezas con autenticidad digital.

                    </p>

                </div>

                <div class="feature-card">

                    <div class="feature-number">
                        𐃢
                    </div>

                    <h3 style= "font-weight:bold;">
                        Carrito
                    </h3>

                    <p>

                        {{ $cartItems }}
                        productos agregados.

                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- PRODUCTOS -->

    <section>

        <div class="container">

            <div style="
                display:flex;
                justify-content:space-between;
                align-items:end;
                gap:20px;
                margin-bottom:64px;
                flex-wrap:wrap;
            ">

                <div>

                    <h2 class="section-title">
                        Piezas recomendadas
                    </h2>

                    <p style="
                        color:#737373;
                        margin-top:10px;
                    ">
                        Artesanías certificadas disponibles
                        para explorar y verificar
                    </p>

                </div>

                <a href="/catalogo"
                   class="btn btn-outline">

                    Ver catálogo completo

                </a>

            </div>

            <div class="products-grid">

                @forelse($latestProducts as $product)

                    <div class="product-card">

                        <div class="product-image">

                            @php
                                $mainImage = $product->images->first();
                            @endphp

                            @if($mainImage)

                                <img src="{{ $mainImage->image_url }}"
                                     alt="{{ $product->name }}"
                                     style = "border-radius:8px;
                                     margin-bottom:18px;">

                            @else

                                <div style="
                                    width:100%;
                                    height:100%;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    background:#1a1a1a;
                                    color:#737373;
                                ">

                                    Sin imagen

                                </div>

                            @endif

                            <div class="product-badge">

                                Certificado

                            </div>

                        </div>

                        <div class="product-info">

                            <div>

                                <h4>

                                    {{ $product->name }}

                                </h4>

                                <p style="
                                    color:#737373;
                                    margin-top:8px;
                                    font-size:14px;
                                ">

                                    {{ $product->artisan->workshop_name }}

                                </p>

                            </div>

                            <p style="
                                color:white;
                                font-weight:700;
                            ">

                                ${{ number_format($product->price, 2) }}

                            </p>

                        </div>

                        <a href="{{ route('public.products.show', $product) }}"
                           class="btn btn-outline"
                           style="
                                width:100%;
                                margin-top:20px;
                                text-align:center;
                           ">

                            Ver pieza

                        </a>

                    </div>

                @empty

                    <div style="
                        color:#737373;
                    ">

                        Todavía no hay productos disponibles

                    </div>

                @endforelse

            </div>

        </div>

    </section>

    <!-- CTA -->

    <section class="newsletter">

        <div class="container" style = "margin-top:30px;">

            <div class="newsletter-box">

                <h2 class="section-title">

                    Compra con confianza

                </h2>

                <p class="hero-text"
                   style="
                        margin:auto;
                        margin-bottom:40px;
                        margin-left:0;
                   ">

                    Las piezas certificadas cuentan con
                    folio, hash y código QR para verificar
                    su autenticidad digital.

                </p>

                </div>

            </div>

        </div>

    </section>

</body>
</html>