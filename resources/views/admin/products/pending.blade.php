<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos pendientes | Origen Artesano</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-900">
    <main class="min-h-screen">
        <section class="bg-gradient-to-br from-stone-950 via-amber-950 to-stone-900 text-white">
            <div class="max-w-6xl mx-auto px-6 py-10">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <p class="text-amber-300 text-sm font-semibold tracking-wide uppercase">
                            Origen Artesano
                        </p>

                        <h1 class="text-4xl font-bold mt-2">
                            Productos pendientes
                        </h1>

                        <p class="text-stone-200 mt-3">
                            Revisa las piezas registradas por artesanos y genera su certificado digital
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('admin.dashboard') }}"
                           class="bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold px-5 py-3 rounded-xl transition text-center">
                            Panel admin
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

            @if(session('error'))
                <div class="bg-red-100 text-red-800 border border-red-200 rounded-xl p-4 mb-6 font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            @if($products->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-8 text-center">
                    <h2 class="text-2xl font-bold">
                        No hay productos pendientes
                    </h2>

                    <p class="text-stone-600 mt-2">
                        Cuando un artesano registre una nueva pieza, aparecerá aquí para su certificación
                    </p>

                    <a href="{{ route('admin.dashboard') }}"
                       class="inline-block bg-amber-800 hover:bg-amber-700 text-white font-bold px-5 py-3 rounded-xl transition mt-6">
                        Volver al panel
                    </a>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($products as $product)
                        <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                                <div>
                                    @php
                                        $mainImage = $product->images->first();
                                    @endphp

                                    @if($mainImage)
                                        <img src="{{ $mainImage->image_url }}"
                                             alt="{{ $product->name }}"
                                             class="w-full h-44 object-cover rounded-xl">
                                    @else
                                        <div class="w-full h-44 bg-stone-200 rounded-xl flex items-center justify-center text-stone-500">
                                            Sin imagen
                                        </div>
                                    @endif
                                </div>

                                <div class="lg:col-span-2">
                                    <div class="flex flex-wrap gap-2">
                                        <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full">
                                            {{ ucfirst($product->status) }}
                                        </span>

                                        <span class="bg-stone-100 text-stone-700 text-xs font-bold px-3 py-1 rounded-full">
                                            {{ $product->authenticity_status }}
                                        </span>
                                    </div>

                                    <h2 class="text-2xl font-bold mt-3">
                                        {{ $product->name }}
                                    </h2>

                                    <p class="text-stone-600 mt-2">
                                        {{ $product->description }}
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">
                                        <div>
                                            <p class="text-sm text-stone-500">Artesano</p>
                                            <p class="font-semibold">{{ $product->artisan->workshop_name }}</p>
                                        </div>

                                        <div>
                                            <p class="text-sm text-stone-500">Origen</p>
                                            <p class="font-semibold">
                                                {{ $product->artisan->municipality }}, {{ $product->artisan->state }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-sm text-stone-500">Categoría</p>
                                            <p class="font-semibold">{{ $product->category }}</p>
                                        </div>

                                        <div>
                                            <p class="text-sm text-stone-500">Precio</p>
                                            <p class="font-semibold">${{ number_format($product->price, 2) }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <a href="{{ route('public.products.show', $product) }}"
                                       class="block text-center border border-stone-300 hover:border-amber-700 text-stone-800 font-bold px-4 py-3 rounded-xl transition">
                                        Ver detalle
                                    </a>

                                    <form method="POST" action="{{ route('admin.products.certify', $product) }}">
                                        @csrf

                                        <button type="submit"
                                                onclick="return confirm('¿Certificar esta pieza y generar QR?')"
                                                class="w-full bg-amber-800 hover:bg-amber-700 text-white font-bold px-4 py-3 rounded-xl transition">
                                            Certificar pieza
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
</body>
</html>
