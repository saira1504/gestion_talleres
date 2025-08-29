@extends('layouts.app')

@section('title', 'Detalles de Inscripción - Portal de Talleres')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-calendar-check me-2"></i>Detalles de Inscripción
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Información del Taller -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <h4>{{ $inscripcion->taller->titulo }}</h4>
                            <p class="text-muted">{{ $inscripcion->taller->descripcion }}</p>
                            <div class="d-flex gap-2 mb-3">
                                <span class="badge modalidad-badge {{ strtolower($inscripcion->taller->modalidad) }}">
                                    <i class="fas fa-{{ $inscripcion->taller->modalidad == 'Virtual' ? 'video' : 'users' }} me-1"></i>
                                    {{ $inscripcion->taller->modalidad }}
                                </span>
                                <span class="badge badge-custom">
                                    <i class="fas fa-tag me-1"></i>{{ $inscripcion->taller->categoria }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            @if($inscripcion->estado == 'Inscrita')
                                <span class="badge bg-primary fs-6">Inscrita</span>
                            @elseif($inscripcion->estado == 'Finalizado')
                                <span class="badge bg-success fs-6">Finalizado</span>
                            @else
                                <span class="badge bg-secondary fs-6">Cancelada</span>
                            @endif
                        </div>
                    </div>

                    <!-- Detalles de la Inscripción -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-calendar text-primary me-3 fa-lg"></i>
                                <div>
                                    <small class="text-muted">Fecha del Taller</small>
                                    <div class="fw-bold">{{ $inscripcion->taller->fecha_hora->format('l, d \d\e F \d\e Y') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-clock text-primary me-3 fa-lg"></i>
                                <div>
                                    <small class="text-muted">Hora</small>
                                    <div class="fw-bold">{{ $inscripcion->taller->fecha_hora->format('H:i') }} hrs</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-calendar-plus text-primary me-3 fa-lg"></i>
                                <div>
                                    <small class="text-muted">Fecha de Inscripción</small>
                                    <div class="fw-bold">{{ $inscripcion->created_at->format('d/m/Y H:i') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-users text-primary me-3 fa-lg"></i>
                                <div>
                                    <small class="text-muted">Cupos Disponibles</small>
                                    <div class="fw-bold">{{ $inscripcion->taller->cupos_restantes }} de {{ $inscripcion->taller->cupos_disponibles }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Material de Apoyo -->
                    @if($inscripcion->taller->material_apoyo)
                        <div class="mb-4">
                            <h5 class="mb-3">
                                <i class="fas fa-book me-2"></i>Material de Apoyo
                            </h5>
                            <div class="bg-light p-3 rounded">
                                <p class="mb-0">{{ $inscripcion->taller->material_apoyo }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Calificación (si el taller ya pasó) -->
                    @if($inscripcion->taller->fecha_hora->isPast())
                        <div class="mb-4">
                            <h5 class="mb-3">
                                <i class="fas fa-star me-2"></i>Calificación del Taller
                            </h5>
                            
                            @if($inscripcion->calificacion)
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-star text-warning me-3 fa-lg"></i>
                                            <div>
                                                <small class="text-muted">Calificación</small>
                                                <div class="fw-bold">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="fas fa-star {{ $i <= $inscripcion->calificacion ? 'text-warning' : 'text-muted' }}"></i>
                                                    @endfor
                                                    ({{ $inscripcion->calificacion }}/5)
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-check-circle text-primary me-3 fa-lg"></i>
                                            <div>
                                                <small class="text-muted">Asistencia</small>
                                                <div class="fw-bold">
                                                    @if($inscripcion->asistencia)
                                                        <span class="text-success">Sí asistió</span>
                                                    @else
                                                        <span class="text-danger">No asistió</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                @if($inscripcion->comentarios)
                                    <div class="mt-3">
                                        <small class="text-muted">Comentarios:</small>
                                        <p class="mb-0">{{ $inscripcion->comentarios }}</p>
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>¡Taller completado!</strong> 
                                    <p class="mb-0 mt-2">Ayúdanos a mejorar calificando tu experiencia en este taller.</p>
                                </div>
                                
                                <!-- Formulario de Calificación -->
                                <form method="POST" action="{{ route('inscripciones.calificar', $inscripcion) }}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="calificacion" class="form-label">Calificación (1-5)</label>
                                            <select class="form-select" id="calificacion" name="calificacion" required>
                                                <option value="">Selecciona...</option>
                                                <option value="1">1 - Muy malo</option>
                                                <option value="2">2 - Malo</option>
                                                <option value="3">3 - Regular</option>
                                                <option value="4">4 - Bueno</option>
                                                <option value="5">5 - Excelente</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="asistencia" class="form-label">¿Asististe al taller?</label>
                                            <select class="form-select" id="asistencia" name="asistencia" required>
                                                <option value="">Selecciona...</option>
                                                <option value="1">Sí</option>
                                                <option value="0">No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="comentarios" class="form-label">Comentarios (opcional)</label>
                                        <textarea class="form-control" id="comentarios" name="comentarios" rows="3" 
                                                  placeholder="Comparte tu experiencia en el taller..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane me-2"></i>Enviar Calificación
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif

                    <!-- Acciones -->
                    <div class="d-flex gap-2">
                        <a href="{{ route('inscripciones.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Volver a Mis Inscripciones
                        </a>
                        
                        @if($inscripcion->estado == 'Inscrita' && !$inscripcion->taller->fecha_hora->isPast())
                            <form method="POST" action="{{ route('inscripciones.cancelar', $inscripcion) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" 
                                        onclick="return confirm('¿Estás segura de que quieres cancelar tu inscripción?')">
                                    <i class="fas fa-times me-2"></i>Cancelar Inscripción
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
