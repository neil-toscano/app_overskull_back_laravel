<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Products\StoreProductRequest;
use App\Http\Requests\Products\UpdateProductRequest;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Lista de productos obtenida',
            'data'    => $products
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        try {
            $product = Product::create($request->validated());
            
            return response()->json([
                'success' => true,
                'message' => 'Producto creado correctamente',
                'data'    => $product
            ], 201);
        } catch (\Throwable $th) {
            Log::error("Error creando producto: " . $th->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el producto',
                'errors'  => ['exception' => $th->getMessage()]
            ], 500);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Detalle del producto',
            'data'    => $product->load('category')
        ], 200);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        try {
            $product->update($request->validated());
            
            return response()->json([
                'success' => true,
                'message' => 'Producto actualizado correctamente',
                'data'    => $product
            ], 200);
        } catch (\Throwable $th) {
            Log::error("Error actualizando producto: " . $th->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el producto',
                'errors'  => ['exception' => $th->getMessage()]
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): JsonResponse
    {
        try {
            $product->delete();
            return response()->json([
                'success' => true,
                'message' => 'Producto eliminado correctamente',
                'data'    => null
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'No se pudo eliminar el producto',
            ], 500);
        }
    }
}
