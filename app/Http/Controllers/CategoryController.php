<?php

namespace App\Http\Controllers;

use App\Models\Category;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $categories = Category::all();

        return response()->json([
            'success' => true,
            'message' => 'Listado de categorías',
            'data' => $categories
        ], 200);

        } catch (\Throwable $th) {
             return response()->json([
            'success' => false,
            'message' => 'Error al obtener las categorías',
            'errors' => [
                'exception' => $e->getMessage()
            ]
        ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100|unique:categories,name',
                'description' => 'nullable|string'
            ]);
            

            $category = Category::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Categoría creada correctamente',
                'data' => $category
            ], 201);


        } catch (\Throwable $th) {
            //TODO: ME FALTA LOG DE AUDITORIA
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la categoría',
                'errors' => [
                    'exception' => $e->getMessage()
                ]
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
