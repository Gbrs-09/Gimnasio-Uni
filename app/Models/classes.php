<?php

namespace App\Models;

use Database\Factories\ClassesFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'description', 'duration_minutes', 'capacity', 'photo', 'intensity', 'is_active'])]
#[Hidden(['password', 'remember_token', 'status', 'register by'])]

class classes extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $primaryKey = 'id';

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function newFactory()
    {
        return ClassesFactory::new();
    }

    // Relación con la clase intermedia ClassUser (uno a muchos)
    public function classUsers()
    {
        return $this->hasMany(ClassUser::class, 'class_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'class_user', 'class_id', 'user_id');
    }
}
