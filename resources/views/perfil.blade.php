@extends('layouts.app')

@section('title', 'Mi Perfil - Portal de Talleres')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-user me-2"></i>Mi Perfil
                    </h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('perfil.actualizar') }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tipo_identificacion" class="form-label">
                                    <i class="fas fa-id-card me-2"></i>Tipo de Identificación
                                </label>
                                <input type="text" class="form-control" id="tipo_identificacion" 
                                       value="{{ $usuaria->tipo_identificacion }}" readonly>
                                <small class="text-muted">No se puede modificar</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="numero_identificacion" class="form-label">
                                    <i class="fas fa-hashtag me-2"></i>Número de Identificación
                                </label>
                                <input type="text" class="form-control" id="numero_identificacion" 
                                       value="{{ $usuaria->numero_identificacion }}" readonly>
                                <small class="text-muted">No se puede modificar</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="nombre_completo" class="form-label">
                                <i class="fas fa-user me-2"></i>Nombre Completo
                            </label>
                            <input type="text" class="form-control @error('nombre_completo') is-invalid @enderror" 
                                   id="nombre_completo" name="nombre_completo" 
                                   value="{{ old('nombre_completo', $usuaria->nombre_completo) }}" required>
                            @error('nombre_completo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="correo" class="form-label">
                                <i class="fas fa-envelope me-2"></i>Correo Electrónico
                            </label>
                            <input type="email" class="form-control" id="correo" 
                                   value="{{ $usuaria->correo }}" readonly>
                            <small class="text-muted">No se puede modificar</small>
                        </div>

                        <div class="mb-3">
                            <label for="celular" class="form-label">
                                <i class="fas fa-phone me-2"></i>Número de Celular
                            </label>
                            <input type="tel" class="form-control @error('celular') is-invalid @enderror" 
                                   id="celular" name="celular" 
                                   value="{{ old('celular', $usuaria->celular) }}" required>
                            @error('celular')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-heart me-2"></i>Intereses
                            </label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" 
                                               value="Finanzas" id="finanzas" 
                                               {{ in_array('Finanzas', old('intereses', $usuaria->intereses_array ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="finanzas">
                                            <i class="fas fa-chart-line me-1"></i>Finanzas
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" 
                                               value="Marketing Digital" id="marketing" 
                                               {{ in_array('Marketing Digital', old('intereses', $usuaria->intereses_array ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="marketing">
                                            <i class="fas fa-bullhorn me-1"></i>Marketing Digital
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" 
                                               value="Desarrollo Web" id="desarrollo" 
                                               {{ in_array('Desarrollo Web', old('intereses', $usuaria->intereses_array ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="desarrollo">
                                            <i class="fas fa-code me-1"></i>Desarrollo Web
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" 
                                               value="Emprendimiento" id="emprendimiento" 
                                               {{ in_array('Emprendimiento', old('intereses', $usuaria->intereses_array ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="emprendimiento">
                                            <i class="fas fa-rocket me-1"></i>Emprendimiento
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" 
                                               value="Liderazgo" id="liderazgo" 
                                               {{ in_array('Liderazgo', old('intereses', $usuaria->intereses_array ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="liderazgo">
                                            <i class="fas fa-crown me-1"></i>Liderazgo
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" 
                                               value="Tecnología" id="tecnologia" 
                                               {{ in_array('Tecnología', old('intereses', $usuaria->intereses_array ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="tecnologia">
                                            <i class="fas fa-microchip me-1"></i>Tecnología
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('intereses')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Actualizar Perfil
                            </button>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Información de la Cuenta -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Información de la Cuenta
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Miembro desde:</strong> {{ $usuaria->created_at->format('d/m/Y') }}</p>
                            <p><strong>Última actualización:</strong> {{ $usuaria->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Total de inscripciones:</strong> {{ $usuaria->inscripciones()->count() }}</p>
                            <p><strong>Talleres completados:</strong> {{ $usuaria->inscripciones()->where('estado', 'Finalizado')->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
