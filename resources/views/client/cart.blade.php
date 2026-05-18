<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi carrito | Origen Artesano</title>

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
                            Mi carrito
                        </h1>

                        <p class="text-stone-200 mt-3">
                            Revisa las piezas artesanales que agregaste antes de generar tu pedido
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="/catalogo"
                           class="bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold px-5 py-3 rounded-xl transition text-center">
                            Seguir comprando
                        </a>

                        <a href="/cliente/dashboard"
                           class="bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold px-5 py-3 rounded-xl transition text-center">
                            Panel cliente
                        </a>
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

            @if(session('error'))
                <div class="bg-red-100 text-red-800 border border-red-200 rounded-xl p-4 mb-6 font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            @if($cartItems->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-8 text-center">
                    <h2 class="text-2xl font-bold">
                        Tu carrito está vacío
                    </h2>

                    <p class="text-stone-600 mt-2">
                        Explora el catálogo y agrega piezas artesanales para iniciar un pedido
                    </p>

                    <a href="/catalogo"
                       class="inline-block bg-amber-800 hover:bg-amber-700 text-white font-bold px-5 py-3 rounded-xl transition mt-6">
                        Ver catálogo
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <section class="lg:col-span-2 space-y-4">
                        @foreach($cartItems as $item)
                            <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-5">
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
                                            <div class="w-full h-28 bg-stone-200 rounded-xl flex items-center justify-center text-stone-500 text-sm">
                                                Sin imagen
                                            </div>
                                        @endif
                                    </div>

                                    <div class="md:col-span-2">
                                        <p class="text-sm text-amber-800 font-semibold">
                                            {{ $item->product->category ?? 'Artesanía' }}
                                        </p>

                                        <h2 class="text-xl font-bold mt-1">
                                            {{ $item->product->name }}
                                        </h2>

                                        <p class="text-sm text-stone-500 mt-1">
                                            {{ $item->product->artisan->workshop_name }}
                                        </p>

                                        @if($item->product->authenticity_status === 'certificado')
                                            <span class="inline-block bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full mt-3">
                                                Certificada
                                            </span>
                                        @endif
                                    </div>

                                    <div>
                                        <p class="text-sm text-stone-500">
                                            Cantidad
                                        </p>

                                        <form method="POST" action="{{ route('client.cart.update', $item) }}" class="mt-2 flex gap-2">
                                            @csrf
                                            @method('PATCH')

                                            <input type="number"
                                                   name="quantity"
                                                   value="{{ $item->quantity }}"
                                                   min="1"
                                                   class="w-20 rounded-lg border-stone-300">

                                            <button type="submit"
                                                    class="bg-stone-900 hover:bg-stone-800 text-white font-bold px-3 py-2 rounded-lg text-sm">
                                                Actualizar
                                            </button>
                                        </form>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-sm text-stone-500">
                                            Subtotal
                                        </p>

                                        <p class="text-xl font-bold mt-1">
                                            ${{ number_format($item->product->price * $item->quantity, 2) }}
                                        </p>

                                        <form method="POST" action="{{ route('client.cart.destroy', $item) }}" class="mt-3">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-700 font-bold text-sm">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </section>

                    <aside class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 h-fit">
                        <h2 class="text-2xl font-bold">
                            Resumen del pedido
                        </h2>

                        <div class="mt-5 space-y-3">
                            <div class="flex justify-between border-b border-stone-200 pb-3">
                                <span class="text-stone-600">Productos</span>
                                <span class="font-bold">{{ $cartItems->count() }}</span>
                            </div>

                            <div class="flex justify-between border-b border-stone-200 pb-3">
                                <span class="text-stone-600">Total</span>
                                <span class="font-bold text-xl">${{ number_format($total, 2) }}</span>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('client.orders.store') }}" class="mt-6">
                            @csrf

                            <button type="submit"
                                    class="w-full bg-amber-800 hover:bg-amber-700 text-white font-bold px-5 py-3 rounded-xl transition">
                                Generar pedido
                            </button>
                        </form>

                        <p class="text-sm text-stone-500 mt-3">
                            El pago real se integrará en una fase posterior. En esta beta se genera un pedido pendiente
                        </p>
                    </aside>
                </div>
            @endif
        </section>
    </main>
</body>
</html>