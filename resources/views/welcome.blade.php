<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Origen Artesano</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-900">
    <main>
        <section class="min-h-screen bg-gradient-to-br from-amber-900 via-stone-900 to-black text-white flex items-center">
            <div class="max-w-6xl mx-auto px-6 py-16 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                
                <div>
                    <p class="text-amber-300 text-sm font-semibold tracking-wide uppercase">
                        Plataforma de trazabilidad artesanal
                    </p>

                    <h1 class="text-5xl md:text-6xl font-bold mt-4 leading-tight">
                        Origen Artesano
                    </h1>

                    <p class="mt-6 text-xl text-stone-200 leading-relaxed">
                        Certifica el origen, proceso y autenticidad de piezas artesanales mediante registros digitales, trazabilidad y verificación por código QR
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row gap-4 flex-wrap">
                        <a href="/catalogo"
                           class="bg-amber-500 hover:bg-amber-400 text-stone-950 font-bold px-6 py-3 rounded-xl transition text-center">
                            Ver catálogo
                        </a>

                        @guest
                            <a href="{{ route('register') }}"
                               class="bg-white hover:bg-stone-100 text-stone-950 font-bold px-6 py-3 rounded-xl transition text-center">
                                Registrarse
                            </a>

                            <a href="{{ route('login') }}"
                               class="border border-white/30 hover:bg-white/10 text-white font-bold px-6 py-3 rounded-xl transition text-center">
                                Iniciar sesión
                            </a>
                        @endguest

                        @auth
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}"
                                   class="border border-white/30 hover:bg-white/10 text-white font-bold px-6 py-3 rounded-xl transition text-center">
                                    Panel admin
                                </a>
                            @elseif(auth()->user()->role === 'artesano')
                                <a href="{{ route('artisan.dashboard') }}"
                                   class="border border-white/30 hover:bg-white/10 text-white font-bold px-6 py-3 rounded-xl transition text-center">
                                    Panel artesano
                                </a>
                            @elseif(auth()->user()->role === 'comprador')
                                <a href="{{ route('client.dashboard') }}"
                                   class="border border-white/30 hover:bg-white/10 text-white font-bold px-6 py-3 rounded-xl transition text-center">
                                    Panel cliente
                                </a>
                            @endif
                        @endauth

                        <a href="/verificar/TRZ-2026-0001"
                           class="border border-white/30 hover:bg-white/10 text-white font-bold px-6 py-3 rounded-xl transition text-center">
                            Ver certificado demo
                        </a>

                        <a href="#como-funciona"
                           class="border border-white/30 hover:bg-white/10 text-white font-bold px-6 py-3 rounded-xl transition text-center">
                            Cómo funciona
                        </a>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur rounded-3xl p-6 border border-white/20">
                    <div class="bg-stone-950 rounded-2xl p-6 border border-white/10">
                        <p class="text-sm text-amber-300 font-semibold">
                            Certificado digital
                        </p>

                        <h2 class="text-2xl font-bold mt-3">
                            Jarrón de barro tradicional
                        </h2>

                        <div class="mt-5 space-y-3 text-stone-200">
                            <p><span class="text-stone-400">Folio:</span> TRZ-2026-0001</p>
                            <p><span class="text-stone-400">Artesano:</span> Raíces de Barro</p>
                            <p><span class="text-stone-400">Origen:</span> Dolores Hidalgo, Guanajuato</p>
                            <p><span class="text-stone-400">Estado:</span> Certificado</p>
                        </div>

                        <div class="mt-6 bg-white text-stone-900 rounded-xl p-5 text-center">
                            <img src="/storage/qrs/TRZ-2026-0001.svg"
                                 alt="QR de verificación del certificado demo"
                                 class="w-32 h-32 mx-auto rounded-xl">

                            <p class="text-sm mt-3">
                                Escanea para verificar autenticidad
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section id="como-funciona" class="max-w-6xl mx-auto px-6 py-16">
            <div class="text-center max-w-3xl mx-auto">
                <p class="text-amber-800 text-sm font-semibold tracking-wide uppercase">
                    Cómo funciona
                </p>

                <h2 class="text-4xl font-bold mt-3">
                    De la pieza artesanal al certificado digital
                </h2>

                <p class="mt-4 text-stone-600">
                    Origen Artesano documenta el proceso productivo de cada pieza para que compradores, empresas y comunidades puedan verificar su autenticidad
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mt-12">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-stone-200">
                    <div class="w-12 h-12 rounded-full bg-amber-800 text-white flex items-center justify-center font-bold">
                        1
                    </div>

                    <h3 class="font-bold text-xl mt-4">
                        Registro
                    </h3>

                    <p class="text-stone-600 mt-2">
                        El artesano registra su taller y la información de la pieza
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-stone-200">
                    <div class="w-12 h-12 rounded-full bg-amber-800 text-white flex items-center justify-center font-bold">
                        2
                    </div>

                    <h3 class="font-bold text-xl mt-4">
                        Trazabilidad
                    </h3>

                    <p class="text-stone-600 mt-2">
                        Se documentan materiales, técnica y etapas de elaboración
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-stone-200">
                    <div class="w-12 h-12 rounded-full bg-amber-800 text-white flex items-center justify-center font-bold">
                        3
                    </div>

                    <h3 class="font-bold text-xl mt-4">
                        Certificación
                    </h3>

                    <p class="text-stone-600 mt-2">
                        Se genera un folio, hash y certificado digital de autenticidad
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-stone-200">
                    <div class="w-12 h-12 rounded-full bg-amber-800 text-white flex items-center justify-center font-bold">
                        4
                    </div>

                    <h3 class="font-bold text-xl mt-4">
                        Verificación
                    </h3>

                    <p class="text-stone-600 mt-2">
                        El comprador escanea un QR y consulta el origen de la pieza
                    </p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>