<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuaria extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_usuaria';
    protected $table = 'usuarias';

    protected $fillable = [
        'tipo_identificacion',
        'numero_identificacion',
        'nombre_completo',
        'correo',
        'celular',
        'intereses',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'intereses' => 'array',
        ];
    }

    // Relación con inscripciones
    public function inscripciones(): HasMany
    {
        return $this->hasMany(Inscripcion::class, 'id_usuaria', 'id_usuaria');
    }

    // Relación con talleres a través de inscripciones
    public function talleres()
    {
        return $this->belongsToMany(Taller::class, 'inscripciones', 'id_usuaria', 'id_taller')
                    ->withPivot('estado', 'calificacion', 'asistencia', 'comentarios')
                    ->withTimestamps();
    }

    // Método para obtener intereses como array
    public function getInteresesArrayAttribute()
    {
        if (is_string($this->intereses)) {
            return json_decode($this->intereses, true) ?? [];
        }
        return $this->intereses ?? [];
    }
}
