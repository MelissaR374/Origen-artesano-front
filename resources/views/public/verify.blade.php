<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificado de Autenticidad | Origen Artesano</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-900">
    <main class="min-h-screen">
        <section class="bg-gradient-to-br from-amber-900 via-stone-900 to-black text-white">
            <div class="max-w-6xl mx-auto px-6 py-12">
                <p class="text-amber-300 text-sm font-semibold tracking-wide uppercase">
                    Origen Artesano
                </p>

                <h1 class="text-4xl md:text-5xl font-bold mt-3">
                    Certificado de autenticidad
                </h1>

                <p class="mt-4 text-stone-200 max-w-2xl">
                    Esta pieza cuenta con un registro digital de origen, proceso artesanal y verificación de autenticidad
                </p>
            </div>
        </section>

        <section class="max-w-6xl mx-auto px-6 py-10">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                            <div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                    {{ ucfirst($certificate->status) }}
                                </span>

                                <h2 class="text-3xl font-bold mt-4">
                                    {{ $product->name }}
                                </h2>

                                <p class="mt-3 text-stone-600 leading-relaxed">
                                    {{ $product->description }}
                                </p>
                            </div>

                            <div class="bg-stone-100 rounded-xl p-4 min-w-52">
                                <p class="text-xs uppercase font-semibold text-stone-500">
                                    Folio
                                </p>
                                <p class="font-bold text-stone-900 mt-1">
                                    {{ $certificate->certificate_code }}
                                </p>

                                <p class="text-xs uppercase font-semibold text-stone-500 mt-4">
                                    Red
                                </p>
                                <p class="font-semibold text-stone-900 mt-1">
                                    {{ $certificate->blockchain_network }}
                                </p>
                            </div>
                        </div>
                    </article>

                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <h3 class="text-xl font-bold">
                            Datos de la pieza
                        </h3>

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
                        </div>
                    </article>

                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <h3 class="text-xl font-bold">
                            Materiales registrados
                        </h3>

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
                                <p class="text-stone-500">No hay materiales registrados</p>
                            @endforelse
                        </div>
                    </article>

                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <h3 class="text-xl font-bold">
                            Proceso de elaboración
                        </h3>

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
                                <p class="text-stone-500">No hay etapas registradas</p>
                            @endforelse
                        </div>
                    </article>
                </div>

                <aside class="space-y-6">
                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <h3 class="text-xl font-bold">
                            Artesano
                        </h3>

                        <div class="mt-5">
                            <p class="text-2xl font-bold">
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
                        </div>
                    </article>
                    
                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 text-center">

                        <h3 class="text-xl font-bold">
                            Código QR
                        </h3>

                        @if($product->qr_code_url)
                            <img src="{{ $product->qr_code_url }}"
                                alt="QR de verificación"
                                class="w-44 h-44 mx-auto mt-5 rounded-xl">

                            <p class="text-sm text-stone-500 mt-3">
                                Escanea este código para verificar la autenticidad de la pieza
                            </p>
                        @else
                            <p class="text-stone-500 mt-3">
                                Esta pieza todavía no tiene QR registrado
                            </p>
                        @endif
                    </article>

                    <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                        <h3 class="text-xl font-bold">
                            Verificación digital
                        </h3>

                        <div class="mt-5 space-y-4">
                            <div>
                                <p class="text-sm text-stone-500">Estado</p>
                                <p class="font-bold text-green-700">
                                    {{ ucfirst($certificate->status) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-stone-500">Fecha de certificación</p>
                                <p class="font-semibold">
                                    {{ optional($certificate->minted_at)->format('d/m/Y H:i') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-stone-500">Hash del certificado</p>
                                <p class="font-mono text-xs break-all bg-stone-100 p-3 rounded-xl mt-1">
                                    {{ $certificate->certificate_hash }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-stone-500">Hash de transacción beta</p>
                                <p class="font-mono text-xs break-all bg-stone-100 p-3 rounded-xl mt-1">
                                    {{ $certificate->transaction_hash }}
                                </p>
                            </div>
                        </div>
                    </article>

                    <article class="bg-amber-900 text-white rounded-2xl shadow-sm p-6">
                        <h3 class="text-xl font-bold">
                            ¿Qué significa esto?
                        </h3>

                        <p class="mt-3 text-amber-100 leading-relaxed">
                            Este certificado permite verificar el origen, materiales y proceso de elaboración de la pieza artesanal registrada en Origen Artesano
                        </p>
                    </article>
                </aside>
            </div>
        </section>
    </main>
</body>
</html>