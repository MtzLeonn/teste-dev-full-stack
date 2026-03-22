<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class RelatorioController extends Controller
{
    public function index()
    {
        $relatorio = DB::select("
            SELECT 
                users.id,
                users.nome,
                users.email,
                COUNT(products.id) as total_produtos,
                COALESCE(AVG(products.preco), 0) as media_preco
            FROM users
            LEFT JOIN products 
                ON products.user_id = users.id
            GROUP BY users.id, users.nome, users.email
            ORDER BY users.id
        ");

        return response()->json($relatorio);
    }
}