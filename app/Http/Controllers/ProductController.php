<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $req)
    {
        $limit   = $req->limit ?? 10;
        $page    = $req->page ?? 1;
        $search  = $req->search ?? '';
        $orderBy = $req->orderBy ?? 'created_at';
        $sortBy  = $req->sortBy ?? 'desc';

        $query = Product::where('name', 'LIKE', "%$search%")
            ->orderBy($orderBy, $sortBy);

        $data = $query->paginate($limit, ['*'], 'page', $page);

        return response()->json([
            'message' => 'Success get products',
            'pagination' => [
                'total' => $data->total(),
                'page'  => $data->currentPage(),
                'limit' => $data->perPage(),
            ],
            'data' => $data->items()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $req)
    {
        $data = $req->validate([
            'name'        => 'required|string|max:150',
            'category'    => 'nullable|string',
            'price'       => 'required|integer',
            'stock'       => 'required|integer',
            'description' => 'nullable|string',
            'file'        => 'nullable|file|mimes:jpg,jpeg,png|max:10240' // max 10MB
        ]);

        // Upload file
        if ($req->hasFile('file')) {
            $file = $req->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('products', $fileName, 'public');
            $data['file_path'] = $filePath;
        }

        $product = Product::create($data);

        return response()->json([
            'message' => 'Product created',
            'data' => $product
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $req, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $data = $req->validate([
            'name'        => 'sometimes|required|string|max:150',
            'category'    => 'sometimes|nullable|string',
            'price'       => 'sometimes|required|integer',
            'stock'       => 'sometimes|required|integer',
            'description' => 'sometimes|nullable|string',
            'file'        => 'nullable|file|mimes:jpg,jpeg,png|max:10240'
        ]);

        // Upload file baru & hapus file lama
        if ($req->hasFile('file')) {
            if ($product->file_path && Storage::disk('public')->exists($product->file_path)) {
                Storage::disk('public')->delete($product->file_path);
            }

            $file = $req->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('products', $fileName, 'public');
            $data['file_path'] = $filePath;
        }

        $product->update($data);

        return response()->json([
            'message' => 'Product updated',
            'data' => $product
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        // Hapus file jika ada
        if ($product->file_path && Storage::disk('public')->exists($product->file_path)) {
            Storage::disk('public')->delete($product->file_path);
        }

        $product->delete();

        return response()->json(['message' => 'Product deleted']);
    }
}
