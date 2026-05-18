<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis pedidos | Origen Artesano</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-900">
    <main class="min-h-screen">
        <section class="bg-gradient-to-br from-amber-900 via-stone-900 to-black text-white">
            <div class="max-w-6xl mx-auto px-6 py-10">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <p class="text-amber-300 text-sm font-semibold tracking-wide uppercase">
                            Origen Artesano
                        </p>

                        <h1 class="text-4xl font-bold mt-2">
                            Mis pedidos
                        </h1>

                        <p class="text-stone-200 mt-3">
                            Consulta los pedidos generados desde tu carrito
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="/catalogo"
                           class="bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold px-5 py-3 rounded-xl transition text-center">
                            Ver catálogo
                        </a>

                        <a href="/cliente/dashboard"
                           class="bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold px-5 py-3 rounded-xl transition text-center">
                            Panel cliente
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full bg-red-600 hover:bg-red-500 text-white font-bold px-5 py-3 rounded-xl transition">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-6xl mx-auto px-6 py-10">
            @if(session('success'))
                <div class="bg-green-100 text-green-800 border border-green-200 rounded-xl p-4 mb-6 font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if($orders->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-8 text-center">
                    <h2 class="text-2xl font-bold">
                        Aún no tienes pedidos
                    </h2>

                    <p class="text-stone-600 mt-2">
                        Agrega piezas artesanales al carrito y genera tu primer pedido
                    </p>

                    <a href="/catalogo"
                       class="inline-block bg-amber-800 hover:bg-amber-700 text-white font-bold px-5 py-3 rounded-xl transition mt-6">
                        Explorar catálogo
                    </a>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($orders as $order)
                        <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 border-b border-stone-200 pb-5">
                                <div>
                                    <p class="text-sm text-stone-500">
                                        Pedido
                                    </p>

                                    <h2 class="text-2xl font-bold">
                                        #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                    </h2>

                                    <p class="text-stone-500 mt-1">
                                        Fecha: {{ optional($order->order_date)->format('d/m/Y H:i') }}
                                    </p>
                                </div>

                                <div class="text-left md:text-right">
                                    <span class="inline-block bg-amber-100 text-amber-800 text-sm font-bold px-4 py-2 rounded-full">
                                        {{ ucfirst($order->status) }}
                                    </span>

                                    <p class="text-3xl font-bold mt-3">
                                        ${{ number_format($order->total, 2) }}
                                    </p>

                                    <p class="text-sm text-stone-500 mt-1">
                                        Método: {{ $order->payment_method }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-5 space-y-4">
                                @foreach($order->items as $item)
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-center border border-stone-200 rounded-xl p-4">
                                        <div class="md:col-span-2">
                                            <p class="font-bold">
                                                {{ $item->product->name }}
                                            </p>

                                            <p class="text-sm text-stone-500 mt-1">
                                                Artesano: {{ $item->product->artisan->workshop_name }}
                                            </p>

                                            @if($item->product->certificate)
                                                <a href="{{ route('public.verify', $item->product->certificate->certificate_code) }}"
                                                   class="inline-block text-sm text-amber-800 hover:text-amber-700 font-bold mt-2">
                                                    Ver certificado
                                                </a>
                                            @endif
                                        </div>

                                        <div>
                                            <p class="text-sm text-stone-500">Cantidad</p>
                                            <p class="font-bold">{{ $item->quantity }}</p>
                                        </div>

                                        <div class="text-left md:text-right">
                                            <p class="text-sm text-stone-500">Subtotal</p>
                                            <p class="font-bold">${{ number_format($item->subtotal, 2) }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
</body>
</html>