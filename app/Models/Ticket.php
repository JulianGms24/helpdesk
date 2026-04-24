<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'titulo',
        'descripcion',
        'categoria',
        'prioridad',
        'estado',
        'user_id',
        'tecnico_id'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function tecnico(){
        return $this->belongsTo(User::class, 'tecnico_id');
    }
        public function comentarios(){
        return $this->hasMany(Comentario::class);
    }
}