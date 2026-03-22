<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // LISTAR
    public function index()
    {
        return Product::with('user')->get();
    }

    // CRIAR
  public function store(Request $request)
{
    return Product::create([
        'nome' => $request->nome,
        'preco' => $request->preco,
        'user_id' => $request->user_id
    ]);
}

    // MOSTRAR
    public function productsByUser($id)
{
    return Product::where('user_id', $id)->get();
}

    // ATUALIZAR
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->update($request->all());

        return $product;
    }

    // DELETAR
    public function destroy($id)
    {
        Product::destroy($id);

        return response()->json(['message' => 'Deleted']);
    }
}
