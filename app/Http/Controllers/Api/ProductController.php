<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Exception;

class ProductController extends Controller
{
    public function index()
    {
        try {
            $products = Product::orderBy('id', 'desc')->paginate(10);

            return response()->json([
                'message' => 'Productos obtenidos correctamente',
                'data' => $products
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error al obtener los productos',
                'error' => $e->getMessage()
            ], 500);
        }

    }

    public function store(StoreProductRequest $request)
    {
        // La validación ya fue ejecutada por StoreProductRequest
        // Si llegamos aquí, los datos son válidos
        try {
            $product = Product::create($request->validated());

            return response()->json([
                'message' => 'Producto creado correctamente',
                'data'    => $product
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'No se pudo crear el producto',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
