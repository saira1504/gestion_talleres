<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal de Talleres para Mujeres Emprendedoras</title>
    
    <!-- Fuentes de Google - Inter (Netra) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- CSS Personalizado -->
    <style>
        :root {
            --primary-color: #e91e63;
            --secondary-color: #9c27b0;
            --accent-color: #ff9800;
            --success-color: #4caf50;
            --dark-pink: #c2185b;
            --light-pink: #fce4ec;
            --gradient-primary: linear-gradient(135deg, #e91e63 0%, #9c27b0 100%);
            --gradient-secondary: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
            --netra-font: 'Inter', sans-serif !important;
        }
        
        body {
            font-family: 'Inter', sans-serif !important;
            line-height: 1.6;
            font-weight: 400;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }
        
        .hero-section {
            background: var(--gradient-primary);
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }
        
        .navbar-brand {
            font-family: 'Inter', sans-serif !important;
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: -0.01em;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-family: 'Inter', sans-serif !important;
            font-size: 3.5rem;
            font-weight: 900;
            color: white;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.4);
            letter-spacing: -0.03em;
            line-height: 1.1;
        }
        
        .hero-subtitle {
            font-family: 'Inter', sans-serif !important;
            font-size: 1.35rem;
            font-weight: 500;
            color: rgba(255,255,255,0.95);
            margin-bottom: 2.5rem;
            line-height: 1.5;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.2);
        }
        
        .stats-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .stat-item {
            text-align: center;
            padding: 1rem;
        }
        
        .stat-number {
            font-family: var(--netra-font);
            font-size: 2.8rem;
            font-weight: 900;
            color: var(--primary-color);
            display: block;
            letter-spacing: -0.02em;
            line-height: 1;
        }
        
        .stat-label {
            font-family: var(--netra-font);
            font-size: 1rem;
            color: #555;
            font-weight: 600;
            letter-spacing: 0.01em;
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        
        .feature-card h4 {
            font-family: var(--netra-font);
            font-weight: 700;
            font-size: 1.25rem;
            color: #333;
            margin-bottom: 1rem;
            letter-spacing: -0.01em;
        }
        
        .feature-card p {
            font-family: var(--netra-font);
            font-size: 1rem;
            line-height: 1.6;
            color: #666;
            font-weight: 400;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 2rem;
        }
        
        .btn-primary-custom {
            font-family: 'Inter', sans-serif !important;
            background: var(--gradient-primary);
            border: none;
            color: white;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.3);
            letter-spacing: 0.01em;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(233, 30, 99, 0.4);
            color: white;
        }
        
        .btn-secondary-custom {
            font-family: var(--netra-font);
            background: transparent;
            border: 2px solid white;
            color: white;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            letter-spacing: 0.01em;
        }
        
        .btn-secondary-custom:hover {
            background: white;
            color: var(--primary-color);
        }
        
        .floating-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }
        
        .shape {
            position: absolute;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .shape:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 10%;
            animation-delay: 2s;
        }
        
        .shape:nth-child(3) {
            width: 60px;
            height: 60px;
            top: 80%;
            left: 20%;
            animation-delay: 4s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
        
        .section-title {
            font-family: 'Inter', sans-serif !important;
            font-size: 2.8rem;
            font-weight: 900;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 3rem;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }
        
        .section-subtitle {
            font-family: var(--netra-font);
            font-size: 1.2rem;
            color: #555;
            text-align: center;
            margin-bottom: 4rem;
            font-weight: 500;
            line-height: 1.6;
        }
        
        .testimonial-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
        }
        
        .testimonial-card p {
            font-family: var(--netra-font);
            font-size: 1.1rem;
            line-height: 1.7;
            color: #444;
            font-weight: 400;
            margin-bottom: 1.5rem;
        }
        
        .testimonial-card h6 {
            font-family: var(--netra-font);
            font-weight: 700;
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 0.25rem;
        }
        
        .testimonial-card small {
            font-family: var(--netra-font);
            font-size: 0.95rem;
            color: #666;
            font-weight: 500;
        }
        
        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: -10px;
            left: 20px;
            font-size: 4rem;
            color: var(--primary-color);
            font-family: serif;
        }
        
        .footer {
            background: #2c3e50;
            color: white;
            padding: 3rem 0 1rem;
        }
        
        .social-links a {
            color: white;
            font-size: 1.5rem;
            margin: 0 10px;
            transition: color 0.3s ease;
        }
        
        .social-links a:hover {
            color: var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
                font-weight: 800;
                line-height: 1.1;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
                line-height: 1.5;
            }
            
            .stats-card {
                margin-top: 2rem;
            }
            
            .section-title {
                font-size: 2.2rem;
                line-height: 1.2;
            }
            
            .section-subtitle {
                font-size: 1.1rem;
                line-height: 1.6;
            }
            
            .btn-primary-custom,
            .btn-secondary-custom {
                font-size: 1rem;
                padding: 12px 28px;
            }
        }
    </style>
</head>
<body>
    <!-- Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: rgba(0,0,0,0.1); backdrop-filter: blur(10px);">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap me-2"></i>
                Portal de Talleres
            </a>
            
            <div class="navbar-nav ms-auto">
                @auth
                    <a class="nav-link" href="{{ url('/dashboard') }}">Dashboard</a>
                @else
                    <a class="nav-link me-3" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt me-1"></i> Iniciar Sesión
                    </a>
                    <a class="btn btn-primary-custom" href="{{ route('register') }}">
                        <i class="fas fa-user-plus me-1"></i> Registrarse
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Sección Hero -->
    <section class="hero-section d-flex align-items-center">
        <div class="floating-shapes">
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
        </div>
        
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <div class="mb-4">
                        <span class="badge bg-light text-primary px-3 py-2 rounded-pill">
                            <i class="fas fa-star me-1"></i> Proyecto Formativo
                        </span>
                    </div>
                    
                    <h1 class="hero-title">
                        Bienvenidas al Portal de Talleres para Mujeres Emprendedoras
                    </h1>
                    
                    <p class="hero-subtitle">
                        Empodera tu futuro a través de talleres y capacitaciones diseñados específicamente para mujeres emprendedoras. 
                        Desarrolla habilidades, conecta con otras emprendedoras y haz crecer tu negocio.
                    </p>
                    
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('register') }}" class="btn btn-primary-custom">
                            <i class="fas fa-rocket me-2"></i> Comenzar Ahora
                        </a>
                        <a href="#servicios" class="btn btn-secondary-custom">
                            <i class="fas fa-info-circle me-2"></i> Conoce Más
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="stats-card">
                        <h4 class="text-center mb-4 text-primary fw-bold">
                            <i class="fas fa-chart-line me-2"></i> Impacto en Números
                        </h4>
                        <div class="row">
                            <div class="col-6">
                                <div class="stat-item">
                                    <span class="stat-number">500+</span>
                                    <div class="stat-label">Mujeres Empoderadas</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-item">
                                    <span class="stat-number">50+</span>
                                    <div class="stat-label">Talleres Disponibles</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-item">
                                    <span class="stat-number">95%</span>
                                    <div class="stat-label">Satisfacción</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-item">
                                    <span class="stat-number">24/7</span>
                                    <div class="stat-label">Acceso Virtual</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de Servicios -->
    <section id="servicios" class="py-5" style="background: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">¿Qué Ofrecemos?</h2>
            <p class="section-subtitle">
                Descubre todas las herramientas y recursos que tenemos para impulsar tu emprendimiento
            </p>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Talleres Digitales</h4>
                        <p class="text-muted">
                            Accede a talleres virtuales desde cualquier lugar. Marketing digital, 
                            redes sociales, e-commerce y más.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Talleres Presenciales</h4>
                        <p class="text-muted">
                            Conecta con otras emprendedoras en talleres presenciales. 
                            Networking, mentorías y aprendizaje colaborativo.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Seguimiento Personalizado</h4>
                        <p class="text-muted">
                            Monitorea tu progreso, califica talleres y recibe 
                            recomendaciones personalizadas según tus intereses.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Material de Apoyo</h4>
                        <p class="text-muted">
                            Accede a recursos descargables, guías prácticas y 
                            material complementario para cada taller.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Certificaciones</h4>
                        <p class="text-muted">
                            Obtén certificados de participación y aprovechamiento 
                            para fortalecer tu perfil profesional.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Recomendaciones Inteligentes</h4>
                        <p class="text-muted">
                            Recibe sugerencias de talleres basadas en tus intereses 
                            y el historial de participación.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de Testimonios -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Lo Que Dicen Nuestras Emprendedoras</h2>
            <p class="section-subtitle">
                Historias reales de mujeres que han transformado sus vidas con nuestros talleres
            </p>
            
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="testimonial-card">
                        <p class="mb-3">
                            "Los talleres de marketing digital me ayudaron a llevar mi negocio de artesanías 
                            al siguiente nivel. Ahora vendo en línea y tengo clientes de todo el país."
                        </p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center" 
                                     style="width: 50px; height: 50px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 fw-bold">María González</h6>
                                <small class="text-muted">Emprendedora Artesanal</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="testimonial-card">
                        <p class="mb-3">
                            "La comunidad de emprendedoras que encontré aquí es invaluable. 
                            Hemos creado alianzas y colaboraciones que han beneficiado a todas."
                        </p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center" 
                                     style="width: 50px; height: 50px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 fw-bold">Ana Rodríguez</h6>
                                <small class="text-muted">Consultora de Negocios</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="testimonial-card">
                        <p class="mb-3">
                            "Los talleres de finanzas personales me enseñaron a manejar mejor mi dinero 
                            y ahora puedo invertir en mi negocio con más confianza."
                        </p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center" 
                                     style="width: 50px; height: 50px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 fw-bold">Carmen López</h6>
                                <small class="text-muted">Dueña de Restaurante</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección CTA -->
    <section class="py-5" style="background: var(--gradient-primary);">
        <div class="container text-center">
            <h2 class="text-white fw-bold mb-3">¿Lista para Empoderar tu Emprendimiento?</h2>
            <p class="text-white-50 mb-4">
                Únete a cientos de mujeres que ya están transformando sus vidas y negocios
            </p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 py-3 fw-bold">
                <i class="fas fa-rocket me-2"></i> Comenzar Mi Viaje
            </a>
        </div>
    </section>

    <!-- Pie de Página -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-graduation-cap me-2"></i>
                        Portal de Talleres
                    </h5>
                    <p class="text-light">
                        Empoderando a mujeres emprendedoras a través de la educación, 
                        la tecnología y la comunidad.
                    </p>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <h6 class="mb-3">Contacto</h6>
                    <p class="mb-1">
                        <i class="fas fa-phone me-2"></i> +57 (1) 234-5678
                    </p>
                    <p class="mb-1">
                        <i class="fas fa-envelope me-2"></i> info@portaltalleres.com
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-map-marker-alt me-2"></i> Bogotá, Colombia
                    </p>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <h6 class="mb-3">Síguenos</h6>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            
            <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-light">
                        © 2024 Portal de Talleres. Todos los derechos reservados.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-light me-3">Política de Privacidad</a>
                    <a href="#" class="text-light">Términos de Servicio</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
