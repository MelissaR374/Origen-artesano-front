<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi carrito | Origen Artesano</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;300;400;500;600;700;800&display=swap"
          rel="stylesheet">
</head>

<body class="bg-[#0a0a0a] text-[#e5e5e5]">

    <!-- NAVBAR -->

    <header class="navbar">

        <div class="container nav-container">

            <div class="flex items-center gap-6">

                <a href="/cliente/dashboard" class="logo">
                    ORIGEN <span>ARTESANO</span>
                </a>

            </div>

            <nav class="nav-links">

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

            </nav>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="btn btn-outline">
                    Cerrar sesión
                </button>

            </form>

        </div>

    </header>

    <main class="min-h-screen">

        <!-- HERO -->

        <section style = "padding-top: 120px;">

            <div class="container">

                <span class="hero-tag">
                    PANEL CLIENTE
                </span>

                <h1 class="hero-title">
                    Mi <strong>Carrito</strong>
                </h1>

                <p class="hero-text">
                    Revisa las piezas artesanales que agregaste antes de generar tu pedido.
                </p>

                <!-- BOTON NUEVO -->

                <div class="hero-buttons">

                    <a href="/catalogo"
                       class="btn btn-primary">
                        Seguir comprando
                    </a>

                </div>

            </div>

        </section>

        <!-- CONTENT -->

        <section style="padding: 60px 0;">

            <div class="container">

                @if(session('success'))

                    <div class="bg-green-500/10 border border-green-500/20 text-green-300 rounded-2xl p-4 mb-6">
                        {{ session('success') }}
                    </div>

                @endif

                @if(session('error'))

                    <div class="bg-red-500/10 border border-red-500/20 text-red-300 rounded-2xl p-4 mb-6">
                        {{ session('error') }}
                    </div>

                @endif

                @if($cartItems->isEmpty())

                    <div class="bg-[#121212] border border-[#262626] rounded-2xl p-10 text-center">

                        <h2 class="text-2xl font-bold text-white">
                            Tu carrito está vacío
                        </h2>

                        <p class="text-neutral-400 mt-3">
                            Explora el catálogo y agrega piezas artesanales para iniciar un pedido.
                        </p>

                        <a href="/catalogo"
                           class="inline-block btn btn-primary mt-8">
                            Ver catálogo
                        </a>

                    </div>

                @else

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                        <!-- PRODUCTOS -->

                        <section class="lg:col-span-2 space-y-4">

                            @foreach($cartItems as $item)

                                <article class="bg-[#121212] border border-[#262626] rounded-2xl p-5">

                                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-center">

                                        <div class="md:col-span-1">

                                            @php
                                                $mainImage = $item->product->images->first();
                                            @endphp

                                            @if($mainImage)

                                                <img src="{{ $mainImage->image_url }}"
                                                     alt="{{ $item->product->name }}"
                                                     class="w-full h-28 object-cover rounded-xl">

                                            @else

                                                <div class="w-full h-28 bg-[#1a1a1a] rounded-xl flex items-center justify-center text-neutral-500 text-sm">
                                                    Sin imagen
                                                </div>

                                            @endif

                                        </div>

                                        <div class="md:col-span-2">

                                            <p class="text-sm text-[#bd1e0f] font-semibold">
                                                {{ $item->product->category ?? 'Artesanía' }}
                                            </p>

                                            <h2 class="text-xl font-bold mt-1 text-white">
                                                {{ $item->product->name }}
                                            </h2>

                                            <p class="text-sm text-neutral-400 mt-1">
                                                {{ $item->product->artisan->workshop_name }}
                                            </p>

                                            @if($item->product->authenticity_status === 'certificado')

                                                <span class="inline-block bg-green-500/10 border border-green-500/20 text-green-300 text-xs font-bold px-3 py-1 rounded-full mt-3">
                                                    Certificada
                                                </span>

                                            @endif

                                        </div>

                                        <div>

                                            <p class="text-sm text-neutral-500">
                                                Cantidad
                                            </p>

                                            <form method="POST"
                                                  action="{{ route('client.cart.update', $item) }}"
                                                  class="mt-2 flex gap-2">

                                                @csrf
                                                @method('PATCH')

                                                <input type="number"
                                                       name="quantity"
                                                       value="{{ $item->quantity }}"
                                                       min="1"
                                                       class="w-20 bg-[#1a1a1a] border border-[#404040] text-white rounded-lg">

                                                <button type="submit"
                                                        class="bg-[#bd1e0f] hover:brightness-110 text-white font-bold px-3 py-2 rounded-lg text-sm transition">
                                                    Actualizar
                                                </button>

                                            </form>

                                        </div>

                                        <div class="text-right">

                                            <p class="text-sm text-neutral-500">
                                                Subtotal
                                            </p>

                                            <p class="text-xl font-bold mt-1 text-white">
                                                ${{ number_format($item->product->price * $item->quantity, 2) }}
                                            </p>

                                            <form method="POST"
                                                  action="{{ route('client.cart.destroy', $item) }}"
                                                  class="mt-3">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-400 hover:text-red-300 font-bold text-sm transition">
                                                    Eliminar
                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </article>

                            @endforeach

                        </section>

                        <!-- RESUMEN -->

                        <aside class="bg-[#121212] border border-[#262626] rounded-2xl p-6 h-fit">

                            <h2 class="text-2xl font-bold text-white">
                                Resumen del pedido
                            </h2>

                            <div class="mt-5 space-y-3">

                                <div class="flex justify-between border-b border-[#262626] pb-3">

                                    <span class="text-neutral-400">
                                        Productos
                                    </span>

                                    <span class="font-bold text-white">
                                        {{ $cartItems->count() }}
                                    </span>

                                </div>

                                <div class="flex justify-between border-b border-[#262626] pb-3">

                                    <span class="text-neutral-400">
                                        Total
                                    </span>

                                    <span class="font-bold text-2xl text-white">
                                        ${{ number_format($total, 2) }}
                                    </span>

                                </div>

                            </div>

                            <form method="POST"
                                  action="{{ route('client.orders.store') }}"
                                  class="mt-6">

                                @csrf

                                <button type="submit"
                                        class="w-full btn btn-primary">
                                    Generar pedido
                                </button>

                            </form>

                            <p class="text-sm text-neutral-500 mt-4 leading-relaxed">
                                El pago real se integrará en una fase posterior.
                                En esta beta se genera un pedido pendiente.
                            </p>

                        </aside>

                    </div>

                @endif

            </div>

        </section>

    </main>

</body>
</html>