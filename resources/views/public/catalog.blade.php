<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo | Origen Artesano</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-900">
    <main class="min-h-screen">
        <section class="bg-gradient-to-br from-amber-900 via-stone-900 to-black text-white">
            <div class="max-w-6xl mx-auto px-6 py-12">
                <a href="/" class="text-amber-300 text-sm font-semibold hover:text-amber-200">
                    ← Volver al inicio
                </a>

                <h1 class="text-4xl md:text-5xl font-bold mt-5">
                    Catálogo artesanal
                </h1>

                <p class="mt-4 text-stone-200 max-w-2xl">
                    Explora piezas registradas en Origen Artesano y verifica su autenticidad digital
                </p>
            </div>
        </section>

        <section class="max-w-6xl mx-auto px-6 py-10">
            @if($products->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-8 text-center">
                    <h2 class="text-2xl font-bold">
                        Todavía no hay piezas publicadas
                    </h2>

                    <p class="text-stone-600 mt-2">
                        Cuando un artesano registre y publique piezas, aparecerán aquí
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <article class="bg-white rounded-2xl shadow-sm border border-stone-200 overflow-hidden">
                            <div class="h-52 bg-stone-200">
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

                            <div class="p-6">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-sm text-amber-800 font-semibold">
                                            {{ $product->category ?? 'Artesanía' }}
                                        </p>

                                        <h2 class="text-2xl font-bold mt-1">
                                            {{ $product->name }}
                                        </h2>
                                    </div>

                                    @if($product->authenticity_status === 'certificado')
                                        <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">
                                            Certificado
                                        </span>
                                    @else
                                        <span class="bg-stone-100 text-stone-700 text-xs font-bold px-3 py-1 rounded-full">
                                            Sin certificar
                                        </span>
                                    @endif
                                </div>

                                <p class="text-stone-600 mt-3 line-clamp-3">
                                    {{ $product->description }}
                                </p>

                                <div class="mt-5 border-t border-stone-200 pt-4">
                                    <p class="text-sm text-stone-500">
                                        Artesano
                                    </p>

                                    <p class="font-semibold">
                                        {{ $product->artisan->workshop_name }}
                                    </p>

                                    <p class="text-sm text-stone-500 mt-1">
                                        {{ $product->artisan->municipality }}, {{ $product->artisan->state }}
                                    </p>
                                </div>

                                <div class="mt-5 flex items-center justify-between gap-3">
                                    <p class="text-xl font-bold">
                                        ${{ number_format($product->price, 2) }}
                                    </p>

                                    <a href="{{ route('public.products.show', $product) }}"
                                       class="bg-amber-800 hover:bg-amber-700 text-white font-bold px-4 py-2 rounded-xl transition">
                                        Ver pieza
                                    </a>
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