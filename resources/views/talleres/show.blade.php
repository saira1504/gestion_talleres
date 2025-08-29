@extends('layouts.app')

@section('title', $taller->titulo . ' - Portal de Talleres')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <!-- Imagen del Taller -->
            @if($taller->imagen)
                <img src="{{ $taller->imagen }}" class="img-fluid rounded mb-4" alt="{{ $taller->titulo }}" style="width: 100%; height: 400px; object-fit: cover;">
            @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center mb-4" style="height: 400px;">
                    <i class="fas fa-graduation-cap fa-6x text-muted"></i>
                </div>
            @endif

            <!-- Información del Taller -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1 class="card-title">{{ $taller->titulo }}</h1>
                            <div class="d-flex gap-2 mb-3">
                                <span class="badge modalidad-badge {{ strtolower($taller->modalidad) }}">
                                    <i class="fas fa-{{ $taller->modalidad == 'Virtual' ? 'video' : 'users' }} me-1"></i>
                                    {{ $taller->modalidad }}
                                </span>
                                <span class="badge badge-custom">
                                    <i class="fas fa-tag me-1"></i>{{ $taller->categoria }}
                                </span>
                            </div>
                        </div>
                        <div class="text-end">
                            @if($taller->fecha_hora->isPast())
                                <span class="badge bg-secondary fs-6">Finalizado</span>
                            @elseif($taller->cupos_restantes == 0)
                                <span class="badge bg-danger fs-6">Sin cupos</span>
                            @else
                                <span class="badge bg-success fs-6">Disponible</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-calendar text-primary me-3 fa-lg"></i>
                                <div>
                                    <small class="text-muted">Fecha</small>
                                    <div class="fw-bold">{{ $taller->fecha_hora->format('l, d \d\e F \d\e Y') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-clock text-primary me-3 fa-lg"></i>
                                <div>
                                    <small class="text-muted">Hora</small>
                                    <div class="fw-bold">{{ $taller->fecha_hora->format('H:i') }} hrs</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-users text-primary me-3 fa-lg"></i>
                                <div>
                                    <small class="text-muted">Cupos</small>
                                    <div class="fw-bold">{{ $taller->cupos_restantes }} de {{ $taller->cupos_disponibles }} disponibles</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-3 fa-lg"></i>
                                <div>
                                    <small class="text-muted">Modalidad</small>
                                    <div class="fw-bold">{{ $taller->modalidad }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h5 class="mb-3">
                        <i class="fas fa-info-circle me-2"></i>Descripción
                    </h5>
                    <p class="card-text">{{ $taller->descripcion }}</p>

                    @if($taller->material_apoyo)
                        <h5 class="mb-3 mt-4">
                            <i class="fas fa-book me-2"></i>Material de Apoyo
                        </h5>
                        <div class="bg-light p-3 rounded">
                            <p class="mb-0">{{ $taller->material_apoyo }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Panel de Inscripción -->
            <div class="card sticky-top" style="top: 2rem;">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>Inscripción
                    </h5>
                </div>
                <div class="card-body">
                    @auth
                        @php
                            $inscrita = auth()->user()->inscripciones()
                                ->where('id_taller', $taller->id_taller)
                                ->where('estado', '!=', 'Cancelada')
                                ->first();
                        @endphp

                        @if($inscrita)
                            <div class="text-center mb-3">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <h6 class="text-success">¡Ya estás inscrita!</h6>
                                <p class="text-muted small">Estado: {{ $inscrita->estado }}</p>
                            </div>
                            
                            @if($inscrita->estado == 'Inscrita' && !$taller->fecha_hora->isPast())
                                <form method="POST" action="{{ route('inscripciones.cancelar', $inscrita) }}" class="d-grid">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" 
                                            onclick="return confirm('¿Estás segura de que quieres cancelar tu inscripción?')">
                                        <i class="fas fa-times me-2"></i>Cancelar Inscripción
                                    </button>
                                </form>
                            @endif
                        @else
                            @if($taller->fecha_hora->isPast())
                                <div class="text-center">
                                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                    <h6 class="text-muted">Este taller ya finalizó</h6>
                                </div>
                            @elseif($taller->cupos_restantes == 0)
                                <div class="text-center">
                                    <i class="fas fa-users-slash fa-3x text-muted mb-3"></i>
                                    <h6 class="text-muted">Sin cupos disponibles</h6>
                                    <p class="text-muted small">Este taller ha alcanzado su capacidad máxima</p>
                                </div>
                            @else
                                <form method="POST" action="{{ route('inscripciones.store', $taller) }}" class="d-grid">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-plus me-2"></i>Inscribirse
                                    </button>
                                </form>
                                
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Al inscribirte recibirás un recordatorio antes del taller
                                    </small>
                                </div>
                            @endif
                        @endif
                    @else
                        <div class="text-center">
                            <i class="fas fa-user-lock fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">Inicia sesión para inscribirte</h6>
                            <p class="text-muted small">Necesitas una cuenta para participar en este taller</p>
                            <div class="d-grid gap-2">
                                <a href="{{ route('login') }}" class="btn btn-primary">
                                    <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                                </a>
                                <a href="{{ route('register') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-user-plus me-2"></i>Crear Cuenta
                                </a>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Información Adicional -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Información Importante
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-clock text-primary me-2"></i>
                            <small>Llega 10 minutos antes</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-laptop text-primary me-2"></i>
                            <small>Lleva tu computadora si es necesario</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone text-primary me-2"></i>
                            <small>Contacto: info@portaltalleres.com</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Botón Volver -->
    <div class="text-center mt-5">
        <a href="{{ route('talleres.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver a Talleres
        </a>
    </div>
</div>
@endsection
