@extends('layouts.app')

@section('title', 'Mis Inscripciones - Portal de Talleres')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>
                    <i class="fas fa-calendar-check me-2"></i>Mis Inscripciones
                </h2>
                <a href="{{ route('talleres.index') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Explorar Más Talleres
                </a>
            </div>
        </div>
    </div>

    @if($inscripciones->count() > 0)
        <div class="row">
            @foreach($inscripciones as $inscripcion)
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="card h-100">
                        @if($inscripcion->taller->imagen)
                            <img src="{{ $inscripcion->taller->imagen }}" class="card-img-top" alt="{{ $inscripcion->taller->titulo }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-graduation-cap fa-3x text-muted"></i>
                            </div>
                        @endif
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge modalidad-badge {{ strtolower($inscripcion->taller->modalidad) }}">
                                    <i class="fas fa-{{ $inscripcion->taller->modalidad == 'Virtual' ? 'video' : 'users' }} me-1"></i>
                                    {{ $inscripcion->taller->modalidad }}
                                </span>
                                <span class="badge badge-custom">
                                    <i class="fas fa-tag me-1"></i>{{ $inscripcion->taller->categoria }}
                                </span>
                            </div>
                            
                            <h5 class="card-title">{{ $inscripcion->taller->titulo }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($inscripcion->taller->descripcion, 120) }}</p>
                            
                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>Fecha
                                    </small>
                                    <div class="fw-bold">{{ $inscripcion->taller->fecha_hora->format('d/m/Y') }}</div>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>Hora
                                    </small>
                                    <div class="fw-bold">{{ $inscripcion->taller->fecha_hora->format('H:i') }}</div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    @if($inscripcion->estado == 'Inscrita')
                                        <span class="badge bg-primary">Inscrita</span>
                                    @elseif($inscripcion->estado == 'Finalizado')
                                        <span class="badge bg-success">Finalizado</span>
                                    @else
                                        <span class="badge bg-secondary">Cancelada</span>
                                    @endif
                                </div>
                                <small class="text-muted">
                                    Inscrita el {{ $inscripcion->created_at->format('d/m/Y') }}
                                </small>
                            </div>

                            @if($inscripcion->taller->fecha_hora->isPast() && $inscripcion->estado == 'Finalizado')
                                <div class="alert alert-info mb-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>¡Taller completado!</strong> 
                                    @if(!$inscripcion->calificacion)
                                        <a href="{{ route('inscripciones.show', $inscripcion) }}" class="alert-link">
                                            Califica tu experiencia aquí
                                        </a>
                                    @else
                                        <span class="text-success">Ya calificaste este taller</span>
                                    @endif
                                </div>
                            @endif
                            
                            <div class="d-grid gap-2">
                                <a href="{{ route('inscripciones.show', $inscripcion) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-eye me-2"></i>Ver Detalles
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
            @endforeach
        </div>

        <!-- Paginación -->
        <div class="d-flex justify-content-center">
            {{ $inscripciones->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
            <h3 class="text-muted">No tienes inscripciones aún</h3>
            <p class="text-muted">Explora nuestros talleres y comienza tu aprendizaje</p>
            <a href="{{ route('talleres.index') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-search me-2"></i>Explorar Talleres
            </a>
        </div>
    @endif
</div>
@endsection
