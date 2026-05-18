<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administrador | Origen Artesano</title>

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
                            Panel administrador
                        </h1>

                        <p class="text-stone-200 mt-3">
                            Vista general de usuarios, artesanos, productos y certificaciones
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
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                    <p class="text-sm text-stone-500 font-semibold">
                        Usuarios
                    </p>
                    <p class="text-4xl font-bold mt-2">
                        {{ $totalUsers }}
                    </p>
                    <p class="text-stone-500 mt-2 text-sm">
                        Registrados en la plataforma
                    </p>
                </article>

                <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                    <p class="text-sm text-stone-500 font-semibold">
                        Artesanos
                    </p>
                    <p class="text-4xl font-bold mt-2">
                        {{ $totalArtisans }}
                    </p>
                    <p class="text-stone-500 mt-2 text-sm">
                        Talleres o perfiles artesanales
                    </p>
                </article>

                <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                    <p class="text-sm text-stone-500 font-semibold">
                        Productos
                    </p>
                    <p class="text-4xl font-bold mt-2">
                        {{ $totalProducts }}
                    </p>
                    <p class="text-stone-500 mt-2 text-sm">
                        Piezas registradas
                    </p>
                </article>

                <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                    <p class="text-sm text-stone-500 font-semibold">
                        Certificados
                    </p>
                    <p class="text-4xl font-bold mt-2">
                        {{ $totalCertificates }}
                    </p>
                    <p class="text-stone-500 mt-2 text-sm">
                        Certificaciones digitales
                    </p>
                </article>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
                <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                    <h2 class="text-2xl font-bold">
                        Estado de artesanos
                    </h2>

                    <div class="mt-5 space-y-4">
                        <div class="flex justify-between items-center border-b border-stone-200 pb-3">
                            <span class="text-stone-600">Artesanos totales</span>
                            <span class="font-bold">{{ $totalArtisans }}</span>
                        </div>

                        <div class="flex justify-between items-center border-b border-stone-200 pb-3">
                            <span class="text-stone-600">Pendientes de aprobación</span>
                            <span class="font-bold text-amber-700">{{ $pendingArtisans }}</span>
                        </div>
                    </div>
                </article>

                <article class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                    <h2 class="text-2xl font-bold">
                        Estado de productos
                    </h2>

                    <div class="mt-5 space-y-4">
                        <div class="flex justify-between items-center border-b border-stone-200 pb-3">
                            <span class="text-stone-600">Productos registrados</span>
                            <span class="font-bold">{{ $totalProducts }}</span>
                        </div>

                        <div class="flex justify-between items-center border-b border-stone-200 pb-3">
                            <span class="text-stone-600">Productos publicados</span>
                            <span class="font-bold text-green-700">{{ $publishedProducts }}</span>
                        </div>

                        <div class="flex justify-between items-center border-b border-stone-200 pb-3">
                            <span class="text-stone-600">Productos certificados</span>
                            <span class="font-bold text-green-700">{{ $certifiedProducts }}</span>
                        </div>
                    </div>
                </article>

                <article class="bg-amber-900 text-white rounded-2xl shadow-sm p-6">
                    <h2 class="text-2xl font-bold">
                        Flujo beta
                    </h2>

                    <ol class="mt-5 space-y-3 text-amber-100">
                        <li>1. Registrar artesano</li>
                        <li>2. Registrar pieza artesanal</li>
                        <li>3. Documentar materiales y proceso</li>
                        <li>4. Generar certificado digital</li>
                        <li>5. Verificar mediante QR</li>
                    </ol>
                </article>
            </div>

            <div class="mt-8 bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                <h2 class="text-2xl font-bold">
                    Accesos rápidos de la beta
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mt-5">
                    <a href="{{ route('admin.artisans.create') }}"
                        class="block border border-stone-200 hover:border-amber-700 rounded-xl p-4 transition bg-white">
                            <p class="font-bold">Registrar artesano</p>
                            <p class="text-sm text-stone-500 mt-1">Crear usuario y perfil artesanal</p>
                        </a>

                    <a href="{{ route('admin.products.pending') }}"
                    class="block border border-stone-200 hover:border-amber-700 rounded-xl p-4 transition bg-white">
                        <p class="font-bold">Certificar productos</p>
                        <p class="text-sm text-stone-500 mt-1">Revisar piezas pendientes y generar QR</p>
                    </a>

                    <a href="/catalogo"
                    class="block border border-stone-200 hover:border-amber-700 rounded-xl p-4 transition bg-white">
                        <p class="font-bold">Catálogo público</p>
                        <p class="text-sm text-stone-500 mt-1">Ver piezas publicadas</p>
                    </a>

                    <a href="/productos/1"
                    class="block border border-stone-200 hover:border-amber-700 rounded-xl p-4 transition bg-white">
                        <p class="font-bold">Detalle demo</p>
                        <p class="text-sm text-stone-500 mt-1">Ver pieza artesanal registrada</p>
                    </a>

                    <a href="/verificar/TRZ-2026-0001"
                    class="block border border-stone-200 hover:border-amber-700 rounded-xl p-4 transition bg-white">
                        <p class="font-bold">Certificado demo</p>
                        <p class="text-sm text-stone-500 mt-1">Ver autenticidad por QR</p>
                    </a>
                </div>
            </div>
        </section>
    </main>
</body>
</html>