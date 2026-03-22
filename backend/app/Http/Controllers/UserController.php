<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // LISTAR
    public function index()
    {
        return User::all();
    }

    // CRIAR
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string',
            'cpf' => 'required|unique:users,cpf',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        $data['password'] = Hash::make($data['password']);

        return User::create($data);
    }

    // MOSTRAR
    public function show($id)
    {
        return User::findOrFail($id);
    }

    // ATUALIZAR
 public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $input = json_decode($request->getContent(), true);

    if (empty($input)) {
        return response()->json([
            'erro' => 'Nenhum dado enviado para atualização',
            'raw' => $request->getContent()
        ], 400);
    }

    // valida manual
    $data = validator($input, [
        'nome' => 'sometimes|required|string',
        'cpf' => 'sometimes|required|unique:users,cpf,' . $id,
        'email' => 'sometimes|required|email|unique:users,email,' . $id,
        'password' => 'nullable|min:6'
    ])->validate();

    if (!empty($data['password'])) {
        $data['password'] = bcrypt($data['password']);
    }

    $user->update($data);

    return response()->json($user->fresh(), 200);
}
    // DELETAR
    public function destroy($id)
    {
        User::destroy($id);

        return response()->json(['message' => 'Deleted']);
    }
}
