@extends('layouts.app')

@section('title', 'Dashboard - Portal de Talleres')

@section('content')
<div class="container py-5">
    <!-- Header del Dashboard -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-user-circle fa-4x text-primary mb-3"></i>
                    <h2 class="card-title">¡Bienvenida, {{ $usuaria->nombre_completo }}!</h2>
                    <p class="text-muted">Tu portal personal para el crecimiento y desarrollo profesional</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                    <h3 class="card-title">{{ $totalInscripciones }}</h3>
                    <p class="card-text text-muted">Total de Inscripciones</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h3 class="card-title">{{ $talleresCompletados }}</h3>
                    <p class="card-text text-muted">Talleres Completados</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                    <h3 class="card-title">{{ $talleresPendientes }}</h3>
                    <p class="card-text text-muted">Talleres Pendientes</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Inscripciones Recientes -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history me-2"></i>Inscripciones Recientes
                    </h5>
                </div>
                <div class="card-body">
                    @if($inscripcionesRecientes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Taller</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($inscripcionesRecientes as $inscripcion)
                                        <tr>
                                            <td>
                                                <strong>{{ $inscripcion->taller->titulo }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $inscripcion->taller->categoria }}</small>
                                            </td>
                                            <td>
                                                <div>{{ $inscripcion->taller->fecha_hora->format('d/m/Y') }}</div>
                                                <small class="text-muted">{{ $inscripcion->taller->fecha_hora->format('H:i') }}</small>
                                            </td>
                                            <td>
                                                @if($inscripcion->estado == 'Inscrita')
                                                    <span class="badge bg-primary">Inscrita</span>
                                                @elseif($inscripcion->estado == 'Finalizado')
                                                    <span class="badge bg-success">Finalizado</span>
                                                @else
                                                    <span class="badge bg-secondary">Cancelada</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('inscripciones.show', $inscripcion) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('inscripciones.index') }}" class="btn btn-primary">
                                <i class="fas fa-list me-2"></i>Ver Todas las Inscripciones
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No tienes inscripciones aún</h5>
                            <p class="text-muted">Explora nuestros talleres y comienza tu aprendizaje</p>
                            <a href="{{ route('talleres.index') }}" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Explorar Talleres
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Talleres Recomendados -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-star me-2"></i>Recomendados para Ti
                    </h5>
                </div>
                <div class="card-body">
                    @if($talleresRecomendados->count() > 0)
                        @foreach($talleresRecomendados as $taller)
                            <div class="card mb-3 border-0 bg-light">
                                <div class="card-body p-3">
                                    <h6 class="card-title">{{ $taller->titulo }}</h6>
                                    <p class="card-text small text-muted">{{ Str::limit($taller->descripcion, 80) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $taller->fecha_hora->format('d/m/Y') }}
                                        </small>
                                        <span class="badge modalidad-badge {{ strtolower($taller->modalidad) }}">
                                            {{ $taller->modalidad }}
                                        </span>
                                    </div>
                                    <div class="mt-2">
                                        <a href="{{ route('talleres.show', $taller) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye me-1"></i>Ver
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-lightbulb fa-2x text-muted mb-2"></i>
                            <p class="text-muted small">Actualiza tus intereses para recibir recomendaciones personalizadas</p>
                            <a href="{{ route('perfil') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit me-1"></i>Editar Perfil
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Acciones Rápidas -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt me-2"></i>Acciones Rápidas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('talleres.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-search me-2"></i>Explorar Talleres
                        </a>
                        <a href="{{ route('inscripciones.index') }}" class="btn btn-outline-success">
                            <i class="fas fa-calendar-check me-2"></i>Mis Inscripciones
                        </a>
                        <a href="{{ route('perfil') }}" class="btn btn-outline-info">
                            <i class="fas fa-user me-2"></i>Mi Perfil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
