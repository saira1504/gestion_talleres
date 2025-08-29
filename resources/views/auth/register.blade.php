@extends('layouts.app')

@section('title', 'Registro - Portal de Talleres')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                        <h3 class="card-title">Crear Cuenta</h3>
                        <p class="text-muted">Únete a nuestra comunidad de mujeres emprendedoras</p>
                    </div>
                    
                    <div class="text-center mb-4">
                        <a href="{{ route('home') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Volver a la Página de Bienvenida
                        </a>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tipo_identificacion" class="form-label">
                                    <i class="fas fa-id-card me-2"></i>Tipo de Identificación
                                </label>
                                <select class="form-select @error('tipo_identificacion') is-invalid @enderror" 
                                        id="tipo_identificacion" name="tipo_identificacion" required>
                                    <option value="">Selecciona...</option>
                                    <option value="CC" {{ old('tipo_identificacion') == 'CC' ? 'selected' : '' }}>Cédula de Ciudadanía</option>
                                    <option value="CE" {{ old('tipo_identificacion') == 'CE' ? 'selected' : '' }}>Cédula de Extranjería</option>
                                    <option value="TI" {{ old('tipo_identificacion') == 'TI' ? 'selected' : '' }}>Tarjeta de Identidad</option>
                                    <option value="PP" {{ old('tipo_identificacion') == 'PP' ? 'selected' : '' }}>Pasaporte</option>
                                </select>
                                @error('tipo_identificacion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="numero_identificacion" class="form-label">
                                    <i class="fas fa-hashtag me-2"></i>Número de Identificación
                                </label>
                                <input type="text" class="form-control @error('numero_identificacion') is-invalid @enderror" 
                                       id="numero_identificacion" name="numero_identificacion" 
                                       value="{{ old('numero_identificacion') }}" required>
                                @error('numero_identificacion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="nombre_completo" class="form-label">
                                <i class="fas fa-user me-2"></i>Nombre Completo
                            </label>
                            <input type="text" class="form-control @error('nombre_completo') is-invalid @enderror" 
                                   id="nombre_completo" name="nombre_completo" 
                                   value="{{ old('nombre_completo') }}" required>
                            @error('nombre_completo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="correo" class="form-label">
                                <i class="fas fa-envelope me-2"></i>Correo Electrónico
                            </label>
                            <input type="email" class="form-control @error('correo') is-invalid @enderror" 
                                   id="correo" name="correo" value="{{ old('correo') }}" required>
                            @error('correo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="celular" class="form-label">
                                <i class="fas fa-phone me-2"></i>Número de Celular
                            </label>
                            <input type="tel" class="form-control @error('celular') is-invalid @enderror" 
                                   id="celular" name="celular" value="{{ old('celular') }}" required>
                            @error('celular')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-heart me-2"></i>Intereses (Selecciona las áreas que te interesan)
                            </label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" 
                                               value="Finanzas" id="finanzas" {{ in_array('Finanzas', old('intereses', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="finanzas">
                                            <i class="fas fa-chart-line me-1"></i>Finanzas
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" 
                                               value="Marketing Digital" id="marketing" {{ in_array('Marketing Digital', old('intereses', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="marketing">
                                            <i class="fas fa-bullhorn me-1"></i>Marketing Digital
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" 
                                               value="Desarrollo Web" id="desarrollo" {{ in_array('Desarrollo Web', old('intereses', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="desarrollo">
                                            <i class="fas fa-code me-1"></i>Desarrollo Web
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" 
                                               value="Emprendimiento" id="emprendimiento" {{ in_array('Emprendimiento', old('intereses', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="emprendimiento">
                                            <i class="fas fa-rocket me-1"></i>Emprendimiento
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" 
                                               value="Liderazgo" id="liderazgo" {{ in_array('Liderazgo', old('intereses', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="liderazgo">
                                            <i class="fas fa-crown me-1"></i>Liderazgo
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" 
                                               value="Tecnología" id="tecnologia" {{ in_array('Tecnología', old('intereses', [])) ? 'checked' : '' }}>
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

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Contraseña
                                </label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Confirmar Contraseña
                                </label>
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Crear Cuenta
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <p class="mb-0">¿Ya tienes una cuenta? 
                            <a href="{{ route('login') }}" class="text-primary">Inicia sesión aquí</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
