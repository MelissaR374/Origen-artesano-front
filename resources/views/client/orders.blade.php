<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis pedidos | Origen Artesano</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;300;400;500;600;700;800&display=swap"
          rel="stylesheet">
</head>

<body>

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

                <button type="submit"
                        class="btn btn-outline">
                    Cerrar sesión
                </button>

            </form>

        </div>

    </header>

    <!-- HERO -->

    <section style = "padding-top: 120px;">

        <div class="container">

            <span class="hero-tag">
                PANEL CLIENTE
            </span>

            <h1 class="hero-title">
                Mis <strong>Pedidos</strong>
            </h1>

            <p class="hero-text">
                Consulta todos los pedidos generados desde tu carrito y verifica la autenticidad digital de cada pieza artesanal.
            </p>

        </div>

    </section>

    <!-- CONTENT -->

    <section style="margin-bottom: 60px;">

        <div class="container">

            @if(session('success'))

                <div class="mb-8 bg-green-500/10 border border-green-500/20 text-green-300 rounded-xl p-5">
                    {{ session('success') }}
                </div>

            @endif

            @if($orders->isEmpty())

                <div class="bg-[#121212] border border-[#262626] rounded-2xl p-10 text-center">

                    <h2 class="text-3xl font-bold text-white">
                        Aún no tienes pedidos
                    </h2>

                    <p class="text-neutral-400 mt-4">
                        Agrega piezas artesanales al carrito y genera tu primer pedido.
                    </p>

                    <a href="/catalogo"
                       class="btn btn-primary mt-8">
                        Explorar catálogo
                    </a>

                </div>

            @else

                <div class="space-y-8">

                    @foreach($orders as $order)

                        <article class="bg-[#121212] border border-[#262626] rounded-2xl overflow-hidden">

                            <!-- HEADER -->

                            <div class="p-8 border-b border-[#262626]">

                                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                                    <div>

                                        <p class="text-sm text-neutral-500 uppercase tracking-[3px]">
                                            Pedido
                                        </p>

                                        <h2 class="text-4xl font-bold text-white mt-2">
                                            #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                        </h2>

                                        <p class="text-neutral-400 mt-3">
                                            Fecha:
                                            {{ optional($order->order_date)->format('d/m/Y H:i') }}
                                        </p>

                                    </div>

                                    <div class="lg:text-right">

                                        <span class="inline-block bg-[#1a1a1a] border border-[#404040] px-4 py-2 rounded-full text-sm text-white">
                                            {{ ucfirst($order->status) }}
                                        </span>

                                        <p class="text-4xl font-bold text-white mt-4">
                                            ${{ number_format($order->total, 2) }}
                                        </p>

                                        <p class="text-neutral-500 mt-2">
                                            Método:
                                            {{ $order->payment_method }}
                                        </p>

                                    </div>

                                </div>

                            </div>

                            <!-- ITEMS -->

                            <div class="p-8 space-y-5">

                                @foreach($order->items as $item)

                                    <div class="border border-[#262626] rounded-2xl p-6">

                                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-center">

                                            <div class="md:col-span-2">

                                                <h3 class="text-xl font-bold text-white">
                                                    {{ $item->product->name }}
                                                </h3>

                                                <p class="text-neutral-400 mt-2">
                                                    Artesano:
                                                    {{ $item->product->artisan->workshop_name }}
                                                </p>

                                                @if($item->product->certificate)

                                                    <a href="{{ route('public.verify', $item->product->certificate->certificate_code) }}"
                                                       class="inline-block text-sm text-[#bd1e0f] hover:text-red-400 font-semibold mt-4 transition">

                                                        Ver certificado →

                                                    </a>

                                                @endif

                                            </div>

                                            <div>

                                                <p class="text-sm text-neutral-500">
                                                    Cantidad
                                                </p>

                                                <p class="text-2xl font-bold text-white mt-2">
                                                    {{ $item->quantity }}
                                                </p>

                                            </div>

                                            <div class="md:text-right">

                                                <p class="text-sm text-neutral-500">
                                                    Subtotal
                                                </p>

                                                <p class="text-2xl font-bold text-white mt-2">
                                                    ${{ number_format($item->subtotal, 2) }}
                                                </p>

                                            </div>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        </article>

                    @endforeach

                </div>

            @endif

        </div>

    </section>

</body>
</html>