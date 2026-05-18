<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\Artisan;
use App\Models\Material;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductionStep;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function create(): View
    {
        $artisan = Artisan::where('user_id', auth()->id())->firstOrFail();

        return view('artisan.products.create', [
            'artisan' => $artisan,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $artisan = Artisan::where('user_id', auth()->id())->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:255'],
            'technique' => ['nullable', 'string', 'max:255'],
            'estimated_time' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'material_1_name' => ['required', 'string', 'max:255'],
            'material_1_origin' => ['nullable', 'string', 'max:255'],
            'material_1_description' => ['nullable', 'string'],

            'material_2_name' => ['nullable', 'string', 'max:255'],
            'material_2_origin' => ['nullable', 'string', 'max:255'],
            'material_2_description' => ['nullable', 'string'],

            'step_1_name' => ['required', 'string', 'max:255'],
            'step_1_description' => ['nullable', 'string'],

            'step_2_name' => ['nullable', 'string', 'max:255'],
            'step_2_description' => ['nullable', 'string'],

            'step_3_name' => ['nullable', 'string', 'max:255'],
            'step_3_description' => ['nullable', 'string'],
        ]);

        $product = Product::create([
            'artisan_id' => $artisan->id,
            'name' => $validated['name'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'technique' => $validated['technique'] ?? null,
            'estimated_time' => $validated['estimated_time'] ?? null,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'status' => 'pendiente',
            'authenticity_status' => 'sin_certificar',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');

            ProductImage::create([
                'product_id' => $product->id,
                'image_url' => '/storage/' . $path,
                'image_type' => 'producto',
                'description' => 'Imagen principal de la pieza artesanal',
            ]);
        }

        $material1 = Material::firstOrCreate(
            ['name' => $validated['material_1_name']],
            [
                'description' => $validated['material_1_description'] ?? null,
                'origin' => $validated['material_1_origin'] ?? null,
                'sustainable_status' => 'no_especificado',
            ]
        );

        $product->materials()->attach($material1->id, [
            'quantity_description' => 'Material principal de la pieza',
            'notes' => $validated['material_1_description'] ?? null,
        ]);

        if (! empty($validated['material_2_name'])) {
            $material2 = Material::firstOrCreate(
                ['name' => $validated['material_2_name']],
                [
                    'description' => $validated['material_2_description'] ?? null,
                    'origin' => $validated['material_2_origin'] ?? null,
                    'sustainable_status' => 'no_especificado',
                ]
            );

            $product->materials()->attach($material2->id, [
                'quantity_description' => 'Material complementario de la pieza',
                'notes' => $validated['material_2_description'] ?? null,
            ]);
        }

        ProductionStep::create([
            'product_id' => $product->id,
            'step_order' => 1,
            'step_name' => $validated['step_1_name'],
            'description' => $validated['step_1_description'] ?? null,
            'step_date' => now()->toDateString(),
        ]);

        if (! empty($validated['step_2_name'])) {
            ProductionStep::create([
                'product_id' => $product->id,
                'step_order' => 2,
                'step_name' => $validated['step_2_name'],
                'description' => $validated['step_2_description'] ?? null,
                'step_date' => now()->toDateString(),
            ]);
        }

        if (! empty($validated['step_3_name'])) {
            ProductionStep::create([
                'product_id' => $product->id,
                'step_order' => 3,
                'step_name' => $validated['step_3_name'],
                'description' => $validated['step_3_description'] ?? null,
                'step_date' => now()->toDateString(),
            ]);
        }

        return redirect()
            ->route('artisan.dashboard')
            ->with('success', 'Pieza artesanal registrada correctamente con materiales y proceso de elaboración');
    }
}