<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Taller extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_taller';
    protected $table = 'talleres';

    protected $fillable = [
        'titulo',
        'descripcion',
        'modalidad',
        'categoria',
        'fecha_hora',
        'cupos_disponibles',
        'material_apoyo',
        'imagen',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_hora' => 'datetime',
            'activo' => 'boolean',
        ];
    }

    // Relación con inscripciones
    public function inscripciones(): HasMany
    {
        return $this->hasMany(Inscripcion::class, 'id_taller', 'id_taller');
    }

    // Relación con usuarias a través de inscripciones
    public function usuarias()
    {
        return $this->belongsToMany(Usuaria::class, 'inscripciones', 'id_taller', 'id_usuaria')
                    ->withPivot('estado', 'calificacion', 'asistencia', 'comentarios')
                    ->withTimestamps();
    }

    // Scope para talleres activos
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // Scope para talleres futuros
    public function scopeFuturos($query)
    {
        return $query->where('fecha_hora', '>', now());
    }

    // Método para verificar si hay cupos disponibles
    public function tieneCuposDisponibles()
    {
        $inscritos = $this->inscripciones()->where('estado', '!=', 'Cancelada')->count();
        return $this->cupos_disponibles > $inscritos;
    }

    // Método para obtener cupos restantes
    public function getCuposRestantesAttribute()
    {
        $inscritos = $this->inscripciones()->where('estado', '!=', 'Cancelada')->count();
        return max(0, $this->cupos_disponibles - $inscritos);
    }
}
