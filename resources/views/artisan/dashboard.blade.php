<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel artesano | Origen Artesano</title>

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
                            Panel del artesano
                        </h1>

                        <p class="text-stone-200 mt-3">
                            Consulta tus piezas registradas, materiales, proceso artesanal y estado de certificación
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="/"
                        class="bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold px-5 py-3 rounded-xl transition text-center">
                            Ver sitio público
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
            @if(!$artisan)
                <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-8 text-center">
                    <h2 class="text-2xl font-bold">
                        No hay artesano registrado
                    </h2>

                    <p class="text-stone-600 mt-2">
                        Primero debe existir un perfil artesanal para mostrar este panel
                    </p>
                </div>
            @else
                <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 mb-8">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <p class="text-sm text-amber-800 font-semibold uppercase tracking-wide">
                                Taller artesanal
                            </p>

                            <h2 class="text-3xl font-bold mt-2">
                                {{ $artisan->workshop_name }}
                            </h2>

                            <p class="text-stone-600 mt-2">
                                {{ $artisan->craft_type }} · {{ $artisan->municipality }}, {{ $artisan->state }}
                            </p>

                            <p class="text-stone-600 mt-4 max-w-3xl">
                                {{ $artisan->biography }}
                            </p>
                        </div>

                        <div class="bg-green-100 text-green-800 font-bold px-4 py-3 rounded-xl text-center">
                            Estado: {{ ucfirst($artisan->verification_status) }}
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <p class="text-sm text-stone-500 font-semibold">
                            Mis piezas
                        </p>
                        <p class="text-4xl font-bold mt-2">
                            {{ $totalProducts }}
                        </p>
                        <p class="text-stone-500 text-sm mt-2">
                            Registradas en la plataforma
                        </p>
                    </article>

                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <p class="text-sm text-stone-500 font-semibold">
                            Publicadas
                        </p>
                        <p class="text-4xl font-bold mt-2">
                            {{ $publishedProducts }}
                        </p>
                        <p class="text-stone-500 text-sm mt-2">
                            Visibles en catálogo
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
                            Con certificado digital
                        </p>
                    </article>

                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <p class="text-sm text-stone-500 font-semibold">
                            Pendientes
                        </p>
                        <p class="text-4xl font-bold mt-2">
                            {{ $pendingProducts }}
                        </p>
                        <p class="text-stone-500 text-sm mt-2">
                            En espera de certificación
                        </p>
                    </article>
                </div>

                <div class="mt-8 bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-bold">
                                Mis piezas artesanales
                            </h2>

                            <p class="text-stone-600 mt-1">
                                Vista demo de las piezas registradas por el taller
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('artisan.products.create') }}"
                            class="bg-amber-800 hover:bg-amber-700 text-white font-bold px-4 py-2 rounded-xl transition text-center">
                                Registrar pieza
                            </a>

                            <span class="bg-amber-100 text-amber-800 font-bold px-4 py-2 rounded-xl text-center">
                                Beta funcional
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-stone-200">
                                    <th class="py-3 pr-4 text-sm text-stone-500">Pieza</th>
                                    <th class="py-3 pr-4 text-sm text-stone-500">Categoría</th>
                                    <th class="py-3 pr-4 text-sm text-stone-500">Precio</th>
                                    <th class="py-3 pr-4 text-sm text-stone-500">Estado</th>
                                    <th class="py-3 pr-4 text-sm text-stone-500">Certificación</th>
                                    <th class="py-3 pr-4 text-sm text-stone-500">Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($products as $product)
                                    <tr class="border-b border-stone-100">
                                        <td class="py-4 pr-4">
                                            <p class="font-bold">{{ $product->name }}</p>
                                            <p class="text-sm text-stone-500">
                                                {{ $product->technique ?? 'Técnica no especificada' }}
                                            </p>
                                        </td>

                                        <td class="py-4 pr-4">
                                            {{ $product->category ?? 'No especificada' }}
                                        </td>

                                        <td class="py-4 pr-4 font-semibold">
                                            ${{ number_format($product->price, 2) }}
                                        </td>

                                        <td class="py-4 pr-4">
                                            <span class="bg-stone-100 text-stone-700 text-xs font-bold px-3 py-1 rounded-full">
                                                {{ ucfirst($product->status) }}
                                            </span>
                                        </td>

                                        <td class="py-4 pr-4">
                                            @if($product->authenticity_status === 'certificado')
                                                <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">
                                                    Certificada
                                                </span>
                                            @elseif($product->authenticity_status === 'pendiente')
                                                <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full">
                                                    Pendiente
                                                </span>
                                            @else
                                                <span class="bg-stone-100 text-stone-700 text-xs font-bold px-3 py-1 rounded-full">
                                                    Sin certificar
                                                </span>
                                            @endif
                                        </td>

                                        <td class="py-4 pr-4">
                                            <div class="flex flex-wrap gap-2">
                                                <a href="{{ route('public.products.show', $product) }}"
                                                   class="text-sm bg-stone-900 hover:bg-stone-800 text-white font-bold px-3 py-2 rounded-lg transition">
                                                    Ver pieza
                                                </a>

                                                @if($product->certificate)
                                                    <a href="{{ route('public.verify', $product->certificate->certificate_code) }}"
                                                       class="text-sm bg-amber-800 hover:bg-amber-700 text-white font-bold px-3 py-2 rounded-lg transition">
                                                        Certificado
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-stone-500">
                                            Todavía no hay piezas registradas para este artesano
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </section>
    </main>
</body>
</html>