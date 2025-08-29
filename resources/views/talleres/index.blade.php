@extends('layouts.app')

@section('title', 'Talleres Disponibles - Portal de Talleres')

@section('content')
<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="fas fa-graduation-cap me-3"></i>
                    Talleres para Mujeres Emprendedoras
                </h1>
                <p class="lead mb-4">
                    Descubre talleres y capacitaciones diseñados para empoderar tu emprendimiento. 
                    Aprende de expertos y conecta con otras mujeres emprendedoras.
                </p>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg me-3">
                        <i class="fas fa-user-plus me-2"></i>Únete Ahora
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                    </a>
                @endguest
            </div>
            <div class="col-lg-4 text-center">
                <i class="fas fa-users fa-6x opacity-75"></i>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <!-- Filtros y Búsqueda -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('talleres.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="buscar" class="form-label">
                        <i class="fas fa-search me-2"></i>Buscar Taller
                    </label>
                    <input type="text" class="form-control" id="buscar" name="buscar" 
                           value="{{ request('buscar') }}" placeholder="Buscar por título...">
                </div>
                
                <div class="col-md-2">
                    <label for="categoria" class="form-label">
                        <i class="fas fa-tags me-2"></i>Categoría
                    </label>
                    <select class="form-select" id="categoria" name="categoria">
                        <option value="">Todas</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria }}" {{ request('categoria') == $categoria ? 'selected' : '' }}>
                                {{ $categoria }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label for="modalidad" class="form-label">
                        <i class="fas fa-video me-2"></i>Modalidad
                    </label>
                    <select class="form-select" id="modalidad" name="modalidad">
                        <option value="">Todas</option>
                        @foreach($modalidades as $modalidad)
                            <option value="{{ $modalidad }}" {{ request('modalidad') == $modalidad ? 'selected' : '' }}>
                                {{ $modalidad }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label for="fecha_desde" class="form-label">
                        <i class="fas fa-calendar me-2"></i>Desde
                    </label>
                    <input type="date" class="form-control" id="fecha_desde" name="fecha_desde" 
                           value="{{ request('fecha_desde') }}">
                </div>
                
                <div class="col-md-2">
                    <label for="fecha_hasta" class="form-label">
                        <i class="fas fa-calendar me-2"></i>Hasta
                    </label>
                    <input type="date" class="form-control" id="fecha_hasta" name="fecha_hasta" 
                           value="{{ request('fecha_hasta') }}">
                </div>
                
                <div class="col-12">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-filter me-2"></i>Filtrar
                    </button>
                    <a href="{{ route('talleres.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i>Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Resultados -->
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="fas fa-list me-2"></i>
                Talleres Disponibles 
                <span class="badge bg-primary ms-2">{{ $talleres->total() }}</span>
            </h2>
        </div>
    </div>

    @if($talleres->count() > 0)
        <div class="row">
            @foreach($talleres as $taller)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100">
                        @if($taller->imagen)
                            <img src="{{ $taller->imagen }}" class="card-img-top" alt="{{ $taller->titulo }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-graduation-cap fa-3x text-muted"></i>
                            </div>
                        @endif
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge modalidad-badge {{ strtolower($taller->modalidad) }}">
                                    <i class="fas fa-{{ $taller->modalidad == 'Virtual' ? 'video' : 'users' }} me-1"></i>
                                    {{ $taller->modalidad }}
                                </span>
                                <span class="badge badge-custom">
                                    <i class="fas fa-tag me-1"></i>{{ $taller->categoria }}
                                </span>
                            </div>
                            
                            <h5 class="card-title">{{ $taller->titulo }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($taller->descripcion, 100) }}</p>
                            
                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>Fecha
                                    </small>
                                    <div class="fw-bold">{{ $taller->fecha_hora->format('d/m/Y') }}</div>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>Hora
                                    </small>
                                    <div class="fw-bold">{{ $taller->fecha_hora->format('H:i') }}</div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted">
                                    <i class="fas fa-users me-1"></i>
                                    {{ $taller->cupos_restantes }} cupos disponibles
                                </span>
                                @if($taller->fecha_hora->isPast())
                                    <span class="badge bg-secondary">Finalizado</span>
                                @elseif($taller->cupos_restantes == 0)
                                    <span class="badge bg-danger">Sin cupos</span>
                                @else
                                    <span class="badge bg-success">Disponible</span>
                                @endif
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="{{ route('talleres.show', $taller) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-eye me-2"></i>Ver Detalles
                                </a>
                                
                                @auth
                                    @if(!$taller->fecha_hora->isPast() && $taller->cupos_restantes > 0)
                                        @php
                                            $inscrita = auth()->user()->inscripciones()
                                                ->where('id_taller', $taller->id_taller)
                                                ->where('estado', '!=', 'Cancelada')
                                                ->exists();
                                        @endphp
                                        
                                        @if($inscrita)
                                            <button class="btn btn-success" disabled>
                                                <i class="fas fa-check me-2"></i>Ya Inscrita
                                            </button>
                                        @else
                                            <form method="POST" action="{{ route('inscripciones.store', $taller) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-plus me-2"></i>Inscribirse
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary">
                                        <i class="fas fa-sign-in-alt me-2"></i>Inicia Sesión para Inscribirte
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Paginación -->
        <div class="d-flex justify-content-center">
            {{ $talleres->appends(request()->query())->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-search fa-4x text-muted mb-3"></i>
            <h3 class="text-muted">No se encontraron talleres</h3>
            <p class="text-muted">Intenta ajustar los filtros de búsqueda</p>
            <a href="{{ route('talleres.index') }}" class="btn btn-primary">
                <i class="fas fa-refresh me-2"></i>Ver Todos los Talleres
            </a>
        </div>
    @endif
</div>
@endsection
