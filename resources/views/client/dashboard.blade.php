<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel cliente | Origen Artesano</title>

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
                            Panel del cliente
                        </h1>

                        <p class="text-stone-200 mt-3">
                            Bienvenido, {{ $user->name }}. Explora piezas artesanales certificadas, revisa tu carrito y consulta tus pedidos
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="/catalogo"
                           class="bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold px-5 py-3 rounded-xl transition text-center">
                            Ver catálogo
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
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                    <p class="text-sm text-stone-500 font-semibold">
                        Productos disponibles
                    </p>
                    <p class="text-4xl font-bold mt-2">
                        {{ $availableProducts }}
                    </p>
                    <p class="text-stone-500 text-sm mt-2">
                        Piezas publicadas
                    </p>
                </article>

                <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                    <p class="text-sm text-stone-500 font-semibold">
                        Certificadas
                    </p>
                    <p class="text-4xl font-bold mt-2">
                        {{ $certifiedProducts }}
                    </p>
                    <p class="text-stone-500 text-sm mt-2">
                        Con autenticidad digital
                    </p>
                </article>

                <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                    <p class="text-sm text-stone-500 font-semibold">
                        Carrito
                    </p>
                    <p class="text-4xl font-bold mt-2">
                        {{ $cartItems }}
                    </p>
                    <p class="text-stone-500 text-sm mt-2">
                        Productos agregados
                    </p>
                </article>

                <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                    <p class="text-sm text-stone-500 font-semibold">
                        Pedidos
                    </p>
                    <p class="text-4xl font-bold mt-2">
                        {{ $orders }}
                    </p>
                    <p class="text-stone-500 text-sm mt-2">
                        Compras generadas
                    </p>
                </article>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
                <section class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-bold">
                                Piezas recomendadas
                            </h2>

                            <p class="text-stone-600 mt-1">
                                Artesanías disponibles para explorar y verificar
                            </p>
                        </div>

                        <a href="/catalogo"
                           class="bg-amber-800 hover:bg-amber-700 text-white font-bold px-4 py-3 rounded-xl transition text-center">
                            Ver catálogo completo
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                        @forelse($latestProducts as $product)
                            <article class="border border-stone-200 rounded-2xl overflow-hidden">
                                <div class="h-36 bg-stone-200">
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

                                <div class="p-4">
                                    <p class="text-sm text-amber-800 font-semibold">
                                        {{ $product->category ?? 'Artesanía' }}
                                    </p>

                                    <h3 class="font-bold text-lg mt-1">
                                        {{ $product->name }}
                                    </h3>

                                    <p class="text-sm text-stone-500 mt-2">
                                        {{ $product->artisan->workshop_name }}
                                    </p>

                                    <p class="font-bold mt-3">
                                        ${{ number_format($product->price, 2) }}
                                    </p>

                                    <a href="{{ route('public.products.show', $product) }}"
                                       class="block text-center bg-stone-900 hover:bg-stone-800 text-white text-sm font-bold px-3 py-2 rounded-xl transition mt-4">
                                        Ver pieza
                                    </a>
                                </div>
                            </article>
                        @empty
                            <div class="md:col-span-3 text-center text-stone-500 py-8">
                                Todavía no hay productos disponibles
                            </div>
                        @endforelse
                    </div>
                </section>

                <aside class="space-y-6">
                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <h2 class="text-2xl font-bold">
                            Accesos rápidos
                        </h2>

                        <div class="mt-5 space-y-3">
                            <a href="/catalogo"
                               class="block border border-stone-200 hover:border-amber-700 rounded-xl p-4 transition">
                                <p class="font-bold">Catálogo</p>
                                <p class="text-sm text-stone-500 mt-1">Explorar artesanías</p>
                            </a>

                            <a href="/cliente/carrito"
                               class="block border border-stone-200 hover:border-amber-700 rounded-xl p-4 transition">
                                <p class="font-bold">Mi carrito</p>
                                <p class="text-sm text-stone-500 mt-1">Ver productos agregados</p>
                            </a>

                            <a href="/cliente/pedidos"
                               class="block border border-stone-200 hover:border-amber-700 rounded-xl p-4 transition">
                                <p class="font-bold">Mis pedidos</p>
                                <p class="text-sm text-stone-500 mt-1">Consultar compras</p>
                            </a>
                        </div>
                    </article>

                    <article class="bg-amber-900 text-white rounded-2xl shadow-sm p-6">
                        <h2 class="text-2xl font-bold">
                            Compra con confianza
                        </h2>

                        <p class="mt-3 text-amber-100 leading-relaxed">
                            Las piezas certificadas cuentan con folio, hash y código QR para verificar su autenticidad digital
                        </p>
                    </article>
                </aside>
            </div>
        </section>
    </main>
</body>
</html>