<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nome',
        'preco',
        'descricao',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function products()
{
    return $this->hasMany(Product::class);
}
}
