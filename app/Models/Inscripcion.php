<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inscripcion extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_inscripcion';
    protected $table = 'inscripciones';

    protected $fillable = [
        'id_usuaria',
        'id_taller',
        'estado',
        'calificacion',
        'asistencia',
        'comentarios',
    ];

    protected function casts(): array
    {
        return [
            'asistencia' => 'boolean',
        ];
    }

    // Relación con usuaria
    public function usuaria(): BelongsTo
    {
        return $this->belongsTo(Usuaria::class, 'id_usuaria', 'id_usuaria');
    }

    // Relación con taller
    public function taller(): BelongsTo
    {
        return $this->belongsTo(Taller::class, 'id_taller', 'id_taller');
    }

    // Scope para inscripciones activas
    public function scopeActivas($query)
    {
        return $query->where('estado', 'Inscrita');
    }

    // Scope para inscripciones finalizadas
    public function scopeFinalizadas($query)
    {
        return $query->where('estado', 'Finalizado');
    }

    // Método para marcar como finalizada
    public function marcarFinalizada()
    {
        $this->update(['estado' => 'Finalizado']);
    }

    // Método para cancelar inscripción
    public function cancelar()
    {
        $this->update(['estado' => 'Cancelada']);
    }
}
