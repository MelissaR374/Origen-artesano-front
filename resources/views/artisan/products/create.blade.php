<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar pieza | Origen Artesano</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-900">
    <main class="min-h-screen">
        <section class="bg-gradient-to-br from-amber-900 via-stone-900 to-black text-white">
            <div class="max-w-5xl mx-auto px-6 py-10">
                <a href="/artesano/dashboard" class="text-amber-300 text-sm font-semibold hover:text-amber-200">
                    ← Volver al panel
                </a>

                <h1 class="text-4xl font-bold mt-5">
                    Registrar pieza artesanal
                </h1>

                <p class="text-stone-200 mt-3">
                    Agrega una nueva artesanía con imagen, materiales y proceso de elaboración para iniciar su certificación
                </p>
            </div>
        </section>

        <section class="max-w-5xl mx-auto px-6 py-10">
            <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6">
                <div class="mb-6 border-b border-stone-200 pb-5">
                    <p class="text-sm text-stone-500">
                        Taller
                    </p>

                    <h2 class="text-2xl font-bold">
                        {{ $artisan->workshop_name }}
                    </h2>

                    <p class="text-stone-600 mt-1">
                        {{ $artisan->craft_type }} · {{ $artisan->municipality }}, {{ $artisan->state }}
                    </p>
                </div>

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

                <form method="POST" action="{{ route('artisan.products.store') }}" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    <section>
                        <h3 class="text-2xl font-bold">
                            Datos generales
                        </h3>

                        <p class="text-stone-600 mt-1">
                            Información principal de la pieza artesanal
                        </p>

                        <div class="space-y-6 mt-5">
                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Nombre de la pieza
                                </label>

                                <input type="text"
                                       name="name"
                                       value="{{ old('name') }}"
                                       required
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Ej. Jarrón de barro tradicional">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Descripción
                                </label>

                                <textarea name="description"
                                          rows="4"
                                          required
                                          class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                          placeholder="Describe la pieza, su inspiración, uso o valor cultural">{{ old('description') }}</textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Imagen principal de la pieza
                                </label>

                                <input type="file"
                                       name="image"
                                       accept="image/png,image/jpeg,image/jpg,image/webp"
                                       class="w-full mt-2 rounded-xl border border-stone-300 bg-white px-4 py-3 focus:border-amber-700 focus:ring-amber-700">

                                <p class="text-sm text-stone-500 mt-2">
                                    Formatos permitidos: JPG, PNG o WEBP. Tamaño máximo: 2 MB
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-bold text-stone-700">
                                        Categoría
                                    </label>

                                    <input type="text"
                                           name="category"
                                           value="{{ old('category') }}"
                                           required
                                           class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                           placeholder="Ej. Cerámica, textil, madera">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-stone-700">
                                        Técnica utilizada
                                    </label>

                                    <input type="text"
                                           name="technique"
                                           value="{{ old('technique') }}"
                                           class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                           placeholder="Ej. Moldeado y pintado a mano">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                <div>
                                    <label class="block text-sm font-bold text-stone-700">
                                        Tiempo de elaboración
                                    </label>

                                    <input type="text"
                                           name="estimated_time"
                                           value="{{ old('estimated_time') }}"
                                           class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                           placeholder="Ej. 3 días">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-stone-700">
                                        Precio
                                    </label>

                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           name="price"
                                           value="{{ old('price') }}"
                                           required
                                           class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                           placeholder="450.00">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-stone-700">
                                        Stock
                                    </label>

                                    <input type="number"
                                           min="1"
                                           name="stock"
                                           value="{{ old('stock', 1) }}"
                                           required
                                           class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700">
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="border-t border-stone-200 pt-8">
                        <h3 class="text-2xl font-bold">
                            Materiales
                        </h3>

                        <p class="text-stone-600 mt-1">
                            Registra los materiales principales usados en la pieza
                        </p>

                        <div class="bg-stone-50 border border-stone-200 rounded-2xl p-5 mt-5 space-y-5">
                            <h4 class="font-bold text-lg">
                                Material principal
                            </h4>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Nombre del material
                                </label>

                                <input type="text"
                                       name="material_1_name"
                                       value="{{ old('material_1_name') }}"
                                       required
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Ej. Barro local">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Origen del material
                                </label>

                                <input type="text"
                                       name="material_1_origin"
                                       value="{{ old('material_1_origin') }}"
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Ej. Dolores Hidalgo, Guanajuato">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Descripción del material
                                </label>

                                <textarea name="material_1_description"
                                          rows="3"
                                          class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                          placeholder="Ej. Barro preparado artesanalmente para modelado">{{ old('material_1_description') }}</textarea>
                            </div>
                        </div>

                        <div class="bg-stone-50 border border-stone-200 rounded-2xl p-5 mt-5 space-y-5">
                            <h4 class="font-bold text-lg">
                                Material complementario opcional
                            </h4>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Nombre del material
                                </label>

                                <input type="text"
                                       name="material_2_name"
                                       value="{{ old('material_2_name') }}"
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Ej. Pigmentos naturales">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Origen del material
                                </label>

                                <input type="text"
                                       name="material_2_origin"
                                       value="{{ old('material_2_origin') }}"
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Ej. Región centro de México">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Descripción del material
                                </label>

                                <textarea name="material_2_description"
                                          rows="3"
                                          class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                          placeholder="Ej. Usados para decoración de la pieza">{{ old('material_2_description') }}</textarea>
                            </div>
                        </div>
                    </section>

                    <section class="border-t border-stone-200 pt-8">
                        <h3 class="text-2xl font-bold">
                            Proceso de elaboración
                        </h3>

                        <p class="text-stone-600 mt-1">
                            Agrega hasta tres etapas principales del proceso artesanal
                        </p>

                        <div class="bg-stone-50 border border-stone-200 rounded-2xl p-5 mt-5 space-y-5">
                            <h4 class="font-bold text-lg">
                                Paso 1
                            </h4>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Nombre del paso
                                </label>

                                <input type="text"
                                       name="step_1_name"
                                       value="{{ old('step_1_name') }}"
                                       required
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Ej. Selección del material">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Descripción del paso
                                </label>

                                <textarea name="step_1_description"
                                          rows="3"
                                          class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                          placeholder="Describe brevemente esta etapa">{{ old('step_1_description') }}</textarea>
                            </div>
                        </div>

                        <div class="bg-stone-50 border border-stone-200 rounded-2xl p-5 mt-5 space-y-5">
                            <h4 class="font-bold text-lg">
                                Paso 2 opcional
                            </h4>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Nombre del paso
                                </label>

                                <input type="text"
                                       name="step_2_name"
                                       value="{{ old('step_2_name') }}"
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Ej. Moldeado">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Descripción del paso
                                </label>

                                <textarea name="step_2_description"
                                          rows="3"
                                          class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                          placeholder="Describe brevemente esta etapa">{{ old('step_2_description') }}</textarea>
                            </div>
                        </div>

                        <div class="bg-stone-50 border border-stone-200 rounded-2xl p-5 mt-5 space-y-5">
                            <h4 class="font-bold text-lg">
                                Paso 3 opcional
                            </h4>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Nombre del paso
                                </label>

                                <input type="text"
                                       name="step_3_name"
                                       value="{{ old('step_3_name') }}"
                                       class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                       placeholder="Ej. Pintado y acabado">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-700">
                                    Descripción del paso
                                </label>

                                <textarea name="step_3_description"
                                          rows="3"
                                          class="w-full mt-2 rounded-xl border-stone-300 focus:border-amber-700 focus:ring-amber-700"
                                          placeholder="Describe brevemente esta etapa">{{ old('step_3_description') }}</textarea>
                            </div>
                        </div>
                    </section>

                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                        <p class="font-bold text-amber-900">
                            Estado inicial de la pieza
                        </p>

                        <p class="text-sm text-amber-800 mt-1">
                            Al guardar, la pieza quedará como pendiente y sin certificar. Después el administrador podrá revisarla y generar su certificado digital con QR
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-4">
                        <button type="submit"
                                class="bg-amber-800 hover:bg-amber-700 text-white font-bold px-6 py-3 rounded-xl transition">
                            Guardar pieza
                        </button>

                        <a href="/artesano/dashboard"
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