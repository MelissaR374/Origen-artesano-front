<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar artesano | Origen Artesano</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-900">
    <main class="min-h-screen">
        <section class="bg-gradient-to-br from-stone-950 via-amber-950 to-stone-900 text-white">
            <div class="max-w-5xl mx-auto px-6 py-10">
                <a href="{{ route('admin.dashboard') }}" class="text-amber-300 text-sm font-semibold hover:text-amber-200">
                    ← Volver al panel admin
                </a>

                <h1 class="text-4xl font-bold mt-5">
                    Registrar artesano
                </h1>

                <p class="text-stone-200 mt-3">
                    Crea una cuenta autorizada para que un artesano pueda registrar piezas y solicitar certificación
                </p>
            </div>
        </section>

        <section class="max-w-5xl mx-auto px-6 py-10">
            <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                @if($errors->any())
                    <div class="bg-red-100 text-red-800 border border-red-200 rounded-xl p-4 mb-6">
                        <p class="font-bold">Revisa los siguientes campos:</p>

                        <ul class="list-disc list-inside mt-2 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.artisans.store') }}" class="space-y-8">
                    @csrf

                    <section>
                        <h2 class="text-2xl font-bold">
                            Datos de acceso
                        </h2>

                        <p class="text-stone-600 mt-1">
                            Estos datos servirán para que el artesano inicie sesión
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Nombre
                                </label>

                                <input type="text"
                                       name="name"
                                       value="{{ old('name') }}"
                                       required
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Ej. José">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Apellido
                                </label>

                                <input type="text"
                                       name="lastname"
                                       value="{{ old('lastname') }}"
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Ej. Ramírez">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Correo electrónico
                                </label>

                                <input type="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       required
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="artesano@correo.com">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Contraseña
                                </label>

                                <input type="text"
                                       name="password"
                                       value="{{ old('password', 'Origen2026*') }}"
                                       required
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Mínimo 8 caracteres">

                                <p class="text-sm text-stone-500 mt-2">
                                    Puedes dejar la contraseña sugerida para la demo o escribir una nueva
                                </p>
                            </div>
                        </div>
                    </section>

                    <section class="border-t border-stone-200 pt-8">
                        <h2 class="text-2xl font-bold">
                            Perfil artesanal
                        </h2>

                        <p class="text-stone-600 mt-1">
                            Información del taller o productor artesanal
                        </p>

                        <div class="mt-5">
                            <label class="block text-sm font-bold text-stone-700">
                                Nombre del taller
                            </label>

                            <input type="text"
                                   name="workshop_name"
                                   value="{{ old('workshop_name') }}"
                                   required
                                   class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                   placeholder="Ej. Raíces de Barro">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-5">
                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Comunidad
                                </label>

                                <input type="text"
                                       name="community"
                                       value="{{ old('community') }}"
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Ej. Comunidad artesanal">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Municipio
                                </label>

                                <input type="text"
                                       name="municipality"
                                       value="{{ old('municipality') }}"
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Ej. Dolores Hidalgo">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Estado
                                </label>

                                <input type="text"
                                       name="state"
                                       value="{{ old('state', 'Guanajuato') }}"
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Tipo de artesanía
                                </label>

                                <input type="text"
                                       name="craft_type"
                                       value="{{ old('craft_type') }}"
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Ej. Cerámica tradicional">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Teléfono
                                </label>

                                <input type="text"
                                       name="phone"
                                       value="{{ old('phone') }}"
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Ej. 4150000000">
                            </div>
                        </div>

                        <div class="mt-5">
                            <label class="block text-sm font-bold text-stone-700">
                                Biografía o descripción del taller
                            </label>

                            <textarea name="biography"
                                      rows="4"
                                      class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                      placeholder="Describe brevemente la historia del taller, técnica o tradición artesanal">{{ old('biography') }}</textarea>
                        </div>
                    </section>

                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                        <p class="font-bold text-amber-900">
                            Importante
                        </p>

                        <p class="text-sm text-amber-800 mt-1">
                            Este registro creará un usuario con rol artesano y perfil aprobado. El registro público seguirá siendo únicamente para compradores
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-4">
                        <button type="submit"
                                class="bg-amber-800 hover:bg-amber-700 text-white font-bold px-6 py-3 rounded-xl transition">
                            Registrar artesano
                        </button>

                        <a href="{{ route('admin.dashboard') }}"
                           class="border border-stone-300 hover:border-amber-700 text-stone-800 font-bold px-6 py-3 rounded-xl transition text-center">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </section>
    </main>
</body>
</html>