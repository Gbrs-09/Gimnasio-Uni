<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'photo', 'document', 'phone' ])]
#[Hidden(['password', 'remember_token', 'status', 'register_by'])]


class users extends Model
{
 use HasFactory;
 protected $table = 'users';
 protected $primaryKey = 'id';

// Relación con la clase intermedia ClassUser (uno a muchos)
    public function classUsers()
    {
        return $this->hasMany(ClassUser::class, 'user_id');
    }
}
 