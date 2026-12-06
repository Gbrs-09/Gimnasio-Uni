<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['users', 'class','reservation_date'])]
#[Hidden(['register_by'])]

class class_user extends Model
{
    use HasFactory;

    protected $table = 'class_user';
    protected $primaryKey = 'id';

    // Relación con Usuario/Cliente (muchos a uno)
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación con Clase (muchos a uno)
    public function clase()
    {
        return $this->belongsTo(Clase::class, 'class_id');
    }
}
