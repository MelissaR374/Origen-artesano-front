<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Certificado de Autenticidad | Origen Artesano</title>

    <!-- FUENTE -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0f0f0f] text-white" style="font-family: 'Manrope', sans-serif;">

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

        <section class="hero">

            <div class="container">


                <h1 class="hero-title"
                    style="
                        margin-top:20px;
                        max-width:800px;
                    ">

                    Certificado de 
                    <strong>autenticidad</strong>

                </h1>

                <p class="hero-text"
                   style="
                        margin-top:24px;
                        max-width:700px;
                   ">

                    Esta pieza cuenta con un registro digital
                    de origen, proceso artesanal y verificación
                    de autenticidad.

                </p>

            </div>

        </section>
        <!-- CONTENIDO -->

        <section class="max-w-6xl mx-auto px-6 py-12">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- IZQUIERDA -->

                <div class="lg:col-span-2 space-y-8">

                    <article class="bg-[#0d0d0d] border border-white/10 rounded-3xl p-8">

                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6">

                            <div>

                                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-emerald-500/10 text-emerald-300 border border-emerald-500/20">

                                    {{ ucfirst($certificate->status) }}

                                </span>

                                <h2 class="text-4xl font-light mt-6 text-white">
                                    {{ $product->name }}
                                </h2>

                                <p class="mt-5 text-stone-400 leading-relaxed text-lg">
                                    {{ $product->description }}
                                </p>

                            </div>

                            <div class="bg-black border border-white/10 rounded-2xl p-5 min-w-52">

                                <p class="text-xs uppercase font-semibold tracking-widest text-stone-500">
                                    Folio
                                </p>

                                <p class="font-bold text-white mt-2 break-all">
                                    {{ $certificate->certificate_code }}
                                </p>

                                <p class="text-xs uppercase font-semibold tracking-widest text-stone-500 mt-6">
                                    Red
                                </p>

                                <p class="font-semibold text-stone-200 mt-2">
                                    {{ $certificate->blockchain_network }}
                                </p>

                            </div>

                        </div>

                    </article>

                    <article class="bg-[#0d0d0d] border border-white/10 rounded-3xl p-8">

                        <h3 class="text-3xl font-light text-white">
                            Datos de la pieza
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">

                            <div>
                                <p class="text-sm text-stone-500">Categoría</p>
                                <p class="font-semibold text-white mt-1">
                                    {{ $product->category ?? 'No especificada' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-stone-500">Técnica</p>
                                <p class="font-semibold text-white mt-1">
                                    {{ $product->technique ?? 'No especificada' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-stone-500">Tiempo de elaboración</p>
                                <p class="font-semibold text-white mt-1">
                                    {{ $product->estimated_time ?? 'No especificado' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-stone-500">Precio registrado</p>
                                <p class="font-semibold text-white mt-1">
                                    ${{ number_format($product->price, 2) }}
                                </p>
                            </div>

                        </div>

                    </article>

                    <article class="bg-[#0d0d0d] border border-white/10 rounded-3xl p-8">

                        <h3 class="text-3xl font-light text-white">
                            Materiales registrados
                        </h3>

                        <div class="mt-8 space-y-5">

                            @forelse($product->materials as $material)

                                <div class="border border-white/10 rounded-2xl p-5 bg-black/40">

                                    <div class="flex flex-col md:flex-row md:justify-between gap-3">

                                        <div>

                                            <p class="font-bold text-white">
                                                {{ $material->name }}
                                            </p>

                                            <p class="text-stone-400 text-sm mt-2 leading-relaxed">
                                                {{ $material->description }}
                                            </p>

                                        </div>

                                        <span class="text-sm bg-amber-500/10 text-amber-300 border border-amber-500/20 px-4 py-2 rounded-full h-fit">

                                            {{ $material->sustainable_status }}

                                        </span>

                                    </div>

                                    <p class="text-sm text-stone-500 mt-4">
                                        Origen: {{ $material->origin ?? 'No especificado' }}
                                    </p>

                                    <p class="text-sm text-stone-500 mt-2">
                                        Uso: {{ $material->pivot->quantity_description ?? 'No especificado' }}
                                    </p>

                                </div>

                            @empty

                                <p class="text-stone-500">
                                    No hay materiales registrados
                                </p>

                            @endforelse

                        </div>

                    </article>

                    <article class="bg-[#0d0d0d] border border-white/10 rounded-3xl p-8">

                        <h3 class="text-3xl font-light text-white">
                            Proceso de elaboración
                        </h3>

                        <div class="mt-8 space-y-6">

                            @forelse($product->productionSteps as $step)

                                <div class="flex gap-5">

                                    <div class="w-11 h-11 rounded-full bg-amber-500 text-black flex items-center justify-center font-bold shrink-0">

                                        {{ $step->step_order }}

                                    </div>

                                    <div class="border-b border-white/10 pb-5 w-full">

                                        <p class="font-bold text-white">
                                            {{ $step->step_name }}
                                        </p>

                                        <p class="text-stone-400 mt-2 leading-relaxed">
                                            {{ $step->description }}
                                        </p>

                                        @if($step->step_date)

                                            <p class="text-sm text-stone-500 mt-3">
                                                Fecha: {{ $step->step_date->format('d/m/Y') }}
                                            </p>

                                        @endif

                                    </div>

                                </div>

                            @empty

                                <p class="text-stone-500">
                                    No hay etapas registradas
                                </p>

                            @endforelse

                        </div>

                    </article>

                </div>

                <!-- SIDEBAR -->

                <aside class="space-y-8">

                    <article class="bg-[#0d0d0d] border border-white/10 rounded-3xl p-8">

                        <h3 class="text-3xl font-light text-white">
                            Artesano
                        </h3>

                        <div class="mt-6">

                            <p class="text-3xl font-semibold text-white">
                                {{ $artisan->workshop_name }}
                            </p>

                            <p class="text-stone-300 mt-3 text-lg">
                                {{ $artisan->craft_type }}
                            </p>

                            <p class="text-stone-500 mt-3">
                                {{ $artisan->municipality }},
                                {{ $artisan->state }}
                            </p>

                            <p class="mt-6 text-stone-400 leading-relaxed">
                                {{ $artisan->biography }}
                            </p>

                        </div>

                    </article>

                    <article class="bg-[#0d0d0d] border border-white/10 rounded-3xl p-8 text-center">

                        <h3 class="text-3xl font-light text-white">
                            Código QR
                        </h3>

                        @if($product->qr_code_url)

                            <img src="{{ $product->qr_code_url }}"
                                 alt="QR de verificación"
                                 class="w-44 h-44 mx-auto mt-8 rounded-2xl border border-white/10 bg-white p-2">

                            <p class="text-sm text-stone-500 mt-5 leading-relaxed">
                                Escanea este código para verificar la autenticidad de la pieza
                            </p>

                        @else

                            <p class="text-stone-500 mt-5">
                                Esta pieza todavía no tiene QR registrado
                            </p>

                        @endif

                    </article>

                    <article class="bg-[#0d0d0d] border border-white/10 rounded-3xl p-8">

                        <h3 class="text-3xl font-light text-white">
                            Verificación digital
                        </h3>

                        <div class="mt-8 space-y-6">

                            <div>

                                <p class="text-sm text-stone-500">
                                    Estado
                                </p>

                                <p class="font-bold text-emerald-300 mt-2">
                                    {{ ucfirst($certificate->status) }}
                                </p>

                            </div>

                            <div>

                                <p class="text-sm text-stone-500">
                                    Fecha de certificación
                                </p>

                                <p class="font-semibold text-white mt-2">
                                    {{ optional($certificate->minted_at)->format('d/m/Y H:i') }}
                                </p>

                            </div>

                            <div>

                                <p class="text-sm text-stone-500">
                                    Hash del certificado
                                </p>

                                <p class="font-mono text-xs break-all bg-black border border-white/10 p-4 rounded-2xl mt-2 text-stone-300">
                                    {{ $certificate->certificate_hash }}
                                </p>

                            </div>

                            <div>

                                <p class="text-sm text-stone-500">
                                    Hash de transacción beta
                                </p>

                                <p class="font-mono text-xs break-all bg-black border border-white/10 p-4 rounded-2xl mt-2 text-stone-300">
                                    {{ $certificate->transaction_hash }}
                                </p>

                            </div>

                        </div>

                    </article>

                    <article class="bg-gradient-to-br from-amber-500 to-amber-700 text-black rounded-3xl p-8">

                        <h3 class="text-3xl font-semibold">
                            ¿Qué significa esto?
                        </h3>

                        <p class="mt-5 leading-relaxed text-black/80">

                            Este certificado permite verificar el origen,
                            materiales y proceso de elaboración de la pieza
                            artesanal registrada en Origen Artesano.

                        </p>

                    </article>

                </aside>

            </div>

        </section>

    </main>

</body>
</html>