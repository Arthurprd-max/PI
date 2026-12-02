<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Saida extends Model
{
    protected $table = 'saidas';

    protected $fillable = [
        'descricao',
        'categoria',
        'valor',
        'data',
        'user_id',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'data' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
