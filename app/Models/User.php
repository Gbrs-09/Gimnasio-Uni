<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'photo', 'document', 'phone', 'is_active'])]
#[Hidden(['password', 'remember_token', 'status', 'register_by'])]

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id';

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function classUsers(): HasMany
    {
        return $this->hasMany(ClassUser::class, 'user_id');
    }

    public function clases()
    {
        return $this->belongsToMany(Classes::class, 'class_user', 'user_id', 'class_id');
    }
}
