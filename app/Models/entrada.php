<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
=======
>>>>>>> 3b89570ca8eee5e1258566af0dde96fe697a48a0

class Entrada extends Model
{
    protected $table = 'entradas';

    protected $fillable = [
        'descricao',
        'valor',
        'tipo',
        'data',
        'user_id'
    ];
    protected $casts = [
        'valor' => 'decimal:2',
    ];

    public function user()
    {
<<<<<<< HEAD
        return $this->hasMany(EntradaMensal::class);
=======
        return $this->belongsTo(User::class);
>>>>>>> 3b89570ca8eee5e1258566af0dde96fe697a48a0
    }
}