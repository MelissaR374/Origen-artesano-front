<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Catálogo | Origen Artesano</title>

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>

    <!-- NAVBAR -->
    @php
        $homeRoute = url('/');

        if(auth()->check()) {
            if(auth()->user()->role === 'admin') {
                $homeRoute = route('admin.dashboard');
            } elseif(auth()->user()->role === 'artesano') {
                $homeRoute = route('artisan.dashboard');
            } elseif(auth()->user()->role === 'comprador') {
                $homeRoute = route('client.dashboard');
            }
        }
    @endphp

    <nav class="navbar">

        <div class="container nav-container">

            <a href="{{ $homeRoute }}" class="logo">
                Origen <span>Artesano</span>
            </a>

            <div class="nav-links">

                <a href="
                    @auth
                        @if(auth()->user()->role === 'admin')
                            /
                        @elseif(auth()->user()->role === 'artesano')
                            /
                        @elseif(auth()->user()->role === 'comprador')
                            {{ route('client.dashboard') }}
                        @else
                            /
                        @endif
                    @else
                        /
                    @endauth">
                Home
                </a>

                <a href="/catalogo">
                    Catálogo
                </a>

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

                        <!-- <a href="{{ route('client.dashboard') }}">
                            Dashboard
                        </a> -->

                        <a href="{{ route('client.cart.index') }}">
                            Carrito
                        </a>

                        <a href="{{ route('client.orders.index') }}">
                            Pedidos
                        </a>
                        
                        <!-- <a href="/cliente/dashboard">
                            Home
                        </a> -->

                    @endif

                @endauth

                <!-- <a href="/verificar/TRZ-2026-0001">
                    Certificados
                </a> -->

            </div>

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="btn btn-outline">
                        Cerrar sesión
                    </button>
                </form>
            @endauth

            @guest
                <div style="display:flex; gap:10px;">
                    <a href="{{ route('login') }}" class="btn btn-secondary"
                    style="padding:10px 22px; font-size:14px;">
                        Iniciar sesión
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-primary"
                    style="padding:10px 22px; font-size:14px;">
                        Registrarse
                    </a>
                </div>
            @endguest

        </div>

    </nav>

    <main class="min-h-screen">

        <!-- HERO -->

        <section class="hero"
                 style="
                    min-height:45vh;
                    padding-bottom:40px;
                 ">

            <div class="container">

                <span class="hero-tag" style="margin-top:20px;">
                    Catálogo artesanal
                </span>

                <h1 class="hero-title"
                    style="
                        max-width:850px;
                    ">

                    Explora piezas
                    <strong>certificadas</strong>

                </h1>

                <p class="hero-text">

                    Descubre artesanías registradas dentro
                    de Origen Artesano y verifica su
                    autenticidad digital mediante
                    certificados y códigos QR.

                </p>

            </div>

        </section>

        <!-- PRODUCTOS -->

        <section style="padding-bottom:100px;">

            <div class="container">

                @if($products->isEmpty())

                    <div class="newsletter-box">

                        <h2 class="section-title">

                            Todavía no hay piezas publicadas

                        </h2>

                        <p class="hero-text"
                           style="
                                margin:auto;
                                margin-top:20px;
                           ">

                            Cuando un artesano registre
                            y publique piezas aparecerán aquí.

                        </p>

                    </div>

                @else

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 place-items-center">

                        @foreach($products as $product)

                        <article class="bg-stone-950 rounded-2xl border border-white/10 overflow-hidden shadow-lg hover:border-amber-700/40 transition w-full max-w-sm">

                            <div class="h-52 bg-stone-900">
                                @php
                                    $mainImage = $product->images->first();
                                @endphp

                                @if($mainImage)
                                    <img src="{{ $mainImage->image_url }}"
                                        alt="{{ $product->name }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-stone-500">
                                        Sin imagen
                                    </div>
                                @endif
                            </div>

                            <div class="p-5">

                                <div class="flex items-start justify-between gap-3">

                                    <div>
                                        <p class="text-sm text-amber-400 font-semibold">
                                            {{ $product->category ?? 'Artesanía' }}
                                        </p>

                                        <h2 class="text-xl font-bold mt-1 text-white">
                                            {{ $product->name }}
                                        </h2>
                                    </div>

                                    @if($product->authenticity_status === 'certificado')
                                        <span class="bg-emerald-500/20 text-emerald-300 text-xs font-bold px-3 py-1 rounded-full border border-emerald-500/20">
                                            Certificado
                                        </span>
                                    @else
                                        <span class="bg-white/10 text-stone-300 text-xs font-bold px-3 py-1 rounded-full border border-white/10">
                                            Sin certificar
                                        </span>
                                    @endif

                                </div>

                                <p class="text-stone-400 mt-3 line-clamp-3 text-sm leading-relaxed">
                                    {{ $product->description }}
                                </p>

                                <div class="mt-5 border-t border-white/10 pt-4">

                                    <p class="text-sm text-stone-500">
                                        Artesano
                                    </p>

                                    <p class="font-semibold text-white">
                                        {{ $product->artisan->workshop_name }}
                                    </p>

                                    <p class="text-sm text-stone-500 mt-1">
                                        {{ $product->artisan->municipality }},
                                        {{ $product->artisan->state }}
                                    </p>

                                </div>

                                <div class="mt-5 flex flex-col gap-2">

                                    <p class="text-lg font-bold text-white flex-1">
                                        ${{ number_format($product->price, 2) }}
                                    </p>

                                    <a href="{{ route('public.products.show', $product) }}"
                                    class="w-full text-center bg-white/10 hover:bg-white/20 border border-white/10 text-white font-bold px-4 py-2 rounded-xl transition text-sm">
                                        Ver pieza
                                    </a>

                                    <form method="POST"
                                        action="{{ route('client.cart.store', $product) }}">
                                        @csrf

                                        <button type="submit"
                                                class="w-full bg-amber-700 hover:bg-amber-600 text-white font-bold px-4 py-2 rounded-xl transition text-sm">
                                            Agregar al carrito
                                        </button>
                                    </form>

                                </div>

                            </div>

                        </article>

                        @endforeach

                    </div>

                @endif

            </div>

        </section>

    </main>

</body>
</html>