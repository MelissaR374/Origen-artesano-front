<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} | Origen Artesano</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-900">
    <main class="min-h-screen">
        <section class="bg-gradient-to-br from-amber-900 via-stone-900 to-black text-white">
            <div class="max-w-6xl mx-auto px-6 py-10">
                <a href="/catalogo" class="text-amber-300 text-sm font-semibold hover:text-amber-200">
                    ← Volver al catálogo
                </a>

                <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <p class="text-amber-300 text-sm font-semibold tracking-wide uppercase">
                            {{ $product->category ?? 'Artesanía' }}
                        </p>

                        <h1 class="text-4xl md:text-5xl font-bold mt-3">
                            {{ $product->name }}
                        </h1>

                        <p class="mt-4 text-stone-200 leading-relaxed">
                            {{ $product->description }}
                        </p>

                        <div class="mt-6 flex flex-wrap gap-3">
                            @if($product->authenticity_status === 'certificado')
                                <span class="bg-green-100 text-green-800 text-sm font-bold px-4 py-2 rounded-full">
                                    Pieza certificada
                                </span>
                            @else
                                <span class="bg-stone-100 text-stone-800 text-sm font-bold px-4 py-2 rounded-full">
                                    Sin certificar
                                </span>
                            @endif

                            <span class="bg-white/10 border border-white/20 text-white text-sm font-bold px-4 py-2 rounded-full">
                                {{ $product->technique ?? 'Técnica no especificada' }}
                            </span>
                        </div>
                    </div>

                    <div class="bg-white/10 backdrop-blur rounded-3xl p-4 border border-white/20">
                        @php
                            $mainImage = $product->images->first();
                        @endphp

                        @if($mainImage)
                            <img src="{{ $mainImage->image_url }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-80 object-cover rounded-2xl">
                        @else
                            <div class="w-full h-80 bg-white/10 rounded-2xl flex items-center justify-center text-stone-300">
                                Sin imagen registrada
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-6xl mx-auto px-6 py-10">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <h2 class="text-2xl font-bold">
                            Información de la pieza
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">
                            <div>
                                <p class="text-sm text-stone-500">Categoría</p>
                                <p class="font-semibold">{{ $product->category ?? 'No especificada' }}</p>
                            </div>

                            <div>
                                <p class="text-sm text-stone-500">Técnica</p>
                                <p class="font-semibold">{{ $product->technique ?? 'No especificada' }}</p>
                            </div>

                            <div>
                                <p class="text-sm text-stone-500">Tiempo de elaboración</p>
                                <p class="font-semibold">{{ $product->estimated_time ?? 'No especificado' }}</p>
                            </div>

                            <div>
                                <p class="text-sm text-stone-500">Precio registrado</p>
                                <p class="font-semibold">${{ number_format($product->price, 2) }}</p>
                            </div>

                            <div>
                                <p class="text-sm text-stone-500">Disponibilidad</p>
                                <p class="font-semibold">{{ $product->stock }} pieza(s)</p>
                            </div>

                            <div>
                                <p class="text-sm text-stone-500">Estado</p>
                                <p class="font-semibold">{{ ucfirst($product->status) }}</p>
                            </div>
                        </div>
                    </article>

                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <h2 class="text-2xl font-bold">
                            Materiales
                        </h2>

                        <div class="mt-5 space-y-4">
                            @forelse($product->materials as $material)
                                <div class="border border-stone-200 rounded-xl p-4">
                                    <div class="flex flex-col md:flex-row md:justify-between gap-2">
                                        <div>
                                            <p class="font-bold">{{ $material->name }}</p>
                                            <p class="text-stone-600 text-sm mt-1">
                                                {{ $material->description }}
                                            </p>
                                        </div>

                                        <span class="text-sm bg-amber-100 text-amber-800 px-3 py-1 rounded-full h-fit">
                                            {{ $material->sustainable_status }}
                                        </span>
                                    </div>

                                    <p class="text-sm text-stone-500 mt-3">
                                        Origen: {{ $material->origin ?? 'No especificado' }}
                                    </p>

                                    <p class="text-sm text-stone-500 mt-1">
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

                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <h2 class="text-2xl font-bold">
                            Proceso artesanal
                        </h2>

                        <div class="mt-5 space-y-4">
                            @forelse($product->productionSteps as $step)
                                <div class="flex gap-4">
                                    <div class="w-10 h-10 rounded-full bg-amber-800 text-white flex items-center justify-center font-bold shrink-0">
                                        {{ $step->step_order }}
                                    </div>

                                    <div class="border-b border-stone-200 pb-4 w-full">
                                        <p class="font-bold">{{ $step->step_name }}</p>
                                        <p class="text-stone-600 mt-1">{{ $step->description }}</p>

                                        @if($step->step_date)
                                            <p class="text-sm text-stone-500 mt-2">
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

                <aside class="space-y-6">
                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <h2 class="text-2xl font-bold">
                            Artesano
                        </h2>

                        <p class="text-xl font-bold mt-5">
                            {{ $artisan->workshop_name }}
                        </p>

                        <p class="text-stone-600 mt-2">
                            {{ $artisan->craft_type }}
                        </p>

                        <p class="text-stone-500 mt-2">
                            {{ $artisan->municipality }}, {{ $artisan->state }}
                        </p>

                        <p class="mt-4 text-stone-600 leading-relaxed">
                            {{ $artisan->biography }}
                        </p>
                    </article>

                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <h2 class="text-2xl font-bold">
                            Comprar pieza
                        </h2>

                        <p class="text-stone-600 mt-3">
                            Agrega esta artesanía a tu carrito para generar un pedido
                        </p>

                        <p class="text-3xl font-bold mt-5">
                            ${{ number_format($product->price, 2) }}
                        </p>

                        @auth
                            @if(auth()->user()->role === 'comprador')
                                <form method="POST" action="{{ route('client.cart.store', $product) }}" class="mt-5">
                                    @csrf

                                    <button type="submit"
                                            class="w-full bg-amber-800 hover:bg-amber-700 text-white font-bold px-5 py-3 rounded-xl transition">
                                        Agregar al carrito
                                    </button>
                                </form>
                            @else
                                <p class="bg-stone-100 text-stone-700 rounded-xl p-4 mt-5 text-sm">
                                    Solo los usuarios compradores pueden agregar productos al carrito
                                </p>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                            class="block text-center bg-amber-800 hover:bg-amber-700 text-white font-bold px-5 py-3 rounded-xl transition mt-5">
                                Iniciar sesión para comprar
                            </a>
                        @endauth

                        <a href="/cliente/carrito"
                        class="block text-center border border-stone-300 hover:border-amber-700 text-stone-800 font-bold px-5 py-3 rounded-xl transition mt-3">
                            Ver carrito
                        </a>
                    </article>

                    @if($certificate)
                        <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                            <h2 class="text-2xl font-bold">
                                Certificado
                            </h2>

                            <p class="text-sm text-stone-500 mt-5">
                                Folio
                            </p>

                            <p class="font-bold">
                                {{ $certificate->certificate_code }}
                            </p>

                            <p class="text-sm text-stone-500 mt-4">
                                Estado
                            </p>

                            <p class="font-bold text-green-700">
                                {{ ucfirst($certificate->status) }}
                            </p>

                            @if($product->qr_code_url)
                                <img src="{{ $product->qr_code_url }}"
                                     alt="QR de verificación"
                                     class="w-40 h-40 mx-auto mt-5 rounded-xl">
                            @endif

                            <a href="{{ route('public.verify', $certificate->certificate_code) }}"
                               class="block text-center bg-amber-800 hover:bg-amber-700 text-white font-bold px-4 py-3 rounded-xl transition mt-5">
                                Ver certificado
                            </a>
                        </article>
                    @endif
                </aside>
            </div>
        </section>
    </main>
</body>
</html>