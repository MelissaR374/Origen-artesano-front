<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $product->name }} | Origen Artesano</title>

    <!-- FONT -->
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


                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">

                    <div>

                        <h1 class="hero-title"
                            style="
                                margin-top:20px;
                                max-width:700px;
                            ">

                            <strong>{{ $product->name }}</strong>

                        </h1>

                        <p class="hero-text"
                           style="
                                margin-top:24px;
                                max-width:620px;
                           ">

                            {{ $product->description }}

                        </p>

                        <div class="flex flex-wrap gap-3 mt-8">

                            @if($product->authenticity_status === 'certificado')

                                <span style="
                                    background:#1f3a2b;
                                    color:#8ff0b3;
                                    padding:10px 18px;
                                    border-radius:999px;
                                    font-size:14px;
                                    font-weight:700;
                                    border:1px solid rgba(255,255,255,.08);
                                ">

                                    Pieza certificada

                                </span>

                            @else

                                <span style="
                                    background:#1a1a1a;
                                    color:#d4d4d4;
                                    padding:10px 18px;
                                    border-radius:999px;
                                    font-size:14px;
                                    font-weight:700;
                                    border:1px solid rgba(255,255,255,.08);
                                ">

                                    Sin certificar

                                </span>

                            @endif

                            <span style="
                                background:rgba(255,255,255,.05);
                                border:1px solid rgba(255,255,255,.08);
                                color:white;
                                padding:10px 18px;
                                border-radius:999px;
                                font-size:14px;
                                font-weight:700;
                            ">

                                {{ $product->technique ?? 'Técnica no especificada' }}

                            </span>

                        </div>

                    </div>

                    <div style="
                        background:#181818;
                        border:1px solid rgba(255,255,255,.06);
                        border-radius:32px;
                        padding:18px;
                    ">

                        @php
                            $mainImage = $product->images->first();
                        @endphp

                        @if($mainImage)

                            <img src="{{ $mainImage->image_url }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-80 object-cover rounded-2xl">

                        @else

                            <div class="w-full h-80 rounded-2xl flex items-center justify-center"
                                 style="
                                    background:#1a1a1a;
                                    color:#737373;
                                 ">

                                Sin imagen registrada

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </section>

        <!-- CONTENIDO -->

        <section>

            <div class="container">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <div class="lg:col-span-2 space-y-6">

                        <!-- INFO -->

                        <article class="feature-card" style="margin-bottom:80px;">

                            <h2 class="section-title"
                                style="font-size:30px;">

                                Información de la pieza

                            </h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">

                                <div>
                                    <p style="color:#737373; font-size:14px;">Categoría</p>
                                    <p style="font-weight:700; margin-top:6px;">
                                        {{ $product->category ?? 'No especificada' }}
                                    </p>
                                </div>

                                <div>
                                    <p style="color:#737373; font-size:14px;">Técnica</p>
                                    <p style="font-weight:700; margin-top:6px;">
                                        {{ $product->technique ?? 'No especificada' }}
                                    </p>
                                </div>

                                <div>
                                    <p style="color:#737373; font-size:14px;">Tiempo de elaboración</p>
                                    <p style="font-weight:700; margin-top:6px;">
                                        {{ $product->estimated_time ?? 'No especificado' }}
                                    </p>
                                </div>

                                <div>
                                    <p style="color:#737373; font-size:14px;">Precio registrado</p>
                                    <p style="font-weight:700; margin-top:6px;">
                                        ${{ number_format($product->price, 2) }}
                                    </p>
                                </div>

                                <div>
                                    <p style="color:#737373; font-size:14px;">Disponibilidad</p>
                                    <p style="font-weight:700; margin-top:6px;">
                                        {{ $product->stock }} pieza(s)
                                    </p>
                                </div>

                                <div>
                                    <p style="color:#737373; font-size:14px;">Estado</p>
                                    <p style="font-weight:700; margin-top:6px;">
                                        {{ ucfirst($product->status) }}
                                    </p>
                                </div>

                            </div>

                        </article>

                        <!-- MATERIALES -->

                        <article class="feature-card" style="margin-bottom:50px;">

                            <h2 style="font-size:30px;">

                                Materiales

                            </h2>

                            <div class="space-y-4">

                                @forelse($product->materials as $material)

                                    <div style="
                                        border:1px solid rgba(255,255,255,.06);
                                        background:#181818;
                                        border-radius:20px;
                                        padding:20px;
                                    ">

                                        <div class="flex flex-col md:flex-row md:justify-between gap-3">

                                            <div>

                                                <p style="font-weight:700;">
                                                    {{ $material->name }}
                                                </p>

                                                <p style="
                                                    color:#b3b3b3;
                                                    font-size:14px;
                                                    margin-top:8px;
                                                ">

                                                    {{ $material->description }}

                                                </p>

                                            </div>

                                            <span style="
                                                background:#2c2116;
                                                color:#d6a063;
                                                padding:8px 14px;
                                                border-radius:999px;
                                                font-size:13px;
                                                height:fit-content;
                                            ">

                                                {{ $material->sustainable_status }}

                                            </span>

                                        </div>

                                        <p style="
                                            color:#737373;
                                            font-size:14px;
                                            margin-top:16px;
                                        ">

                                            Origen: {{ $material->origin ?? 'No especificado' }}

                                        </p>

                                        <p style="
                                            color:#737373;
                                            font-size:14px;
                                            margin-top:8px;
                                        ">

                                            Uso: {{ $material->pivot->quantity_description ?? 'No especificado' }}

                                        </p>

                                    </div>

                                @empty

                                    <p style="color:#737373;">
                                        No hay materiales registrados
                                    </p>

                                @endforelse

                            </div>

                        </article>

                        <!-- PROCESO -->

                        <article class="feature-card">

                            <h2 style="font-size:30px;">

                                Proceso artesanal

                            </h2>

                            <div>

                                @forelse($product->productionSteps as $step)

                                    <div class="flex gap-4">

                                        <div style="
                                            width:42px;
                                            height:42px;
                                            border-radius:999px;
                                            background:#d6a063;
                                            color:black;
                                            font-weight:800;
                                            display:flex;
                                            align-items:center;
                                            justify-content:center;
                                            flex-shrink:0;
                                        ">

                                            {{ $step->step_order }}

                                        </div>

                                        <div style="
                                            width:100%;
                                            border-bottom:1px solid rgba(255,255,255,.06);
                                            padding-bottom:18px;
                                        ">

                                            <p style="font-weight:700;">
                                                {{ $step->step_name }}
                                            </p>

                                            <p style="
                                                color:#b3b3b3;
                                                margin-top:8px;
                                            ">

                                                {{ $step->description }}

                                            </p>

                                            @if($step->step_date)

                                                <p style="
                                                    color:#737373;
                                                    font-size:14px;
                                                    margin-top:12px;
                                                ">

                                                    Fecha:
                                                    {{ $step->step_date->format('d/m/Y') }}

                                                </p>

                                            @endif

                                        </div>

                                    </div>

                                @empty

                                    <p style="color:#737373;">
                                        No hay etapas registradas
                                    </p>

                                @endforelse

                            </div>

                        </article>

                    </div>

                    <!-- SIDEBAR -->

                    <!-- SIDEBAR -->

                    <aside class="space-y-6">

                        <!-- ARTESANO -->

                        <article class="bg-[#0f0f0f] border border-[#262626] rounded-3xl p-8 shadow-xl">

                            <h2 class="text-4xl font-bold text-white">
                                Artesano
                            </h2>

                            <div class="space-y-5 mt-8">

                                <p class="text-3xl font-light text-white">
                                    {{ $artisan->workshop_name }}
                                </p>

                                <p class="text-[#d6d3d1] text-lg">
                                    {{ $artisan->craft_type }}
                                </p>

                                <p class="text-[#a3a3a3]">
                                    {{ $artisan->municipality }},
                                    {{ $artisan->state }}
                                </p>

                                <p class="text-[#a3a3a3] leading-8">
                                    {{ $artisan->biography }}
                                </p>

                            </div>

                        </article>

                        <!-- COMPRAR PIEZA -->

                        <article class="bg-[#0f0f0f] border border-[#262626] rounded-3xl p-8 shadow-xl">

                            <h2 class="section-title"
                                style="font-size:28px;">

                                Comprar pieza

                            </h2>

                            <p style="
                                color:#b3b3b3;
                                margin-top:18px;
                                line-height:1.7;
                            ">

                                Agrega esta artesanía a tu carrito
                                para generar un pedido.

                            </p>

                            <p style="
                                font-size:40px;
                                font-weight:800;
                                margin-top:30px;
                                color:white;
                            ">

                                ${{ number_format($product->price, 2) }}

                            </p>

                            @auth

                                @if(auth()->user()->role === 'comprador')

                                    <form method="POST"
                                        action="{{ route('client.cart.store', $product) }}"
                                        class="mt-6">

                                        @csrf

                                        <button type="submit"
                                                class="btn btn-primary"
                                                style="
                                                    width:100%;
                                                    justify-content:center;
                                                ">

                                            Agregar al carrito

                                        </button>

                                    </form>

                                @else

                                    <div style="
                                        background:#1c1c1c;
                                        border:1px solid rgba(255,255,255,.06);
                                        border-radius:18px;
                                        padding:18px;
                                        margin-top:24px;
                                        color:#b3b3b3;
                                        font-size:14px;
                                        line-height:1.7;
                                    ">

                                        Solo los usuarios compradores
                                        pueden agregar productos al carrito.

                                    </div>

                                @endif

                            @else

                                <a href="{{ route('login') }}"
                                class="btn btn-primary"
                                style="
                                        width:100%;
                                        justify-content:center;
                                        margin-top:24px;
                                ">

                                    Iniciar sesión para comprar

                                </a>

                            @endauth

                            <a href="/cliente/carrito"
                            class="btn btn-outline"
                            style="
                                    width:100%;
                                    justify-content:center;
                                    margin-top:14px;
                            ">

                                Ver carrito

                            </a>

                        </article>

                        <!-- CERTIFICADO -->

                        @if($certificate)

                            <article class="bg-[#0f0f0f] border border-[#262626] rounded-3xl p-8 shadow-xl">

                                <h2 class="section-title"
                                    style="font-size:28px;">

                                    Certificado

                                </h2>

                                <p style="
                                    color:#737373;
                                    font-size:14px;
                                    margin-top:28px;
                                ">

                                    Folio

                                </p>

                                <p style="
                                    font-weight:800;
                                    margin-top:8px;
                                    word-break:break-word;
                                ">

                                    {{ $certificate->certificate_code }}

                                </p>

                                <p style="
                                    color:#737373;
                                    font-size:14px;
                                    margin-top:24px;
                                ">

                                    Estado

                                </p>

                                <p style="
                                    color:#8ff0b3;
                                    font-weight:700;
                                    margin-top:8px;
                                ">

                                    {{ ucfirst($certificate->status) }}

                                </p>

                                @if($product->qr_code_url)

                                    <img src="{{ $product->qr_code_url }}"
                                        alt="QR de verificación"
                                        class="w-40 h-40 mx-auto rounded-2xl"
                                        style="
                                            margin-top:28px;
                                            background:white;
                                            padding:10px;
                                        ">

                                @endif

                                <a href="{{ route('public.verify', $certificate->certificate_code) }}"
                                class="btn btn-primary"
                                style="
                                        width:100%;
                                        justify-content:center;
                                        margin-top:28px;
                                ">

                                    Ver certificado

                                </a>

                            </article>

                        @endif

                    </aside>

                </div>

            </div>

        </section>

    </main>

</body>
</html>