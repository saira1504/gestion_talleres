<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Talleres - Bienvenida</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #e91e63 0%, #9c27b0 100%);
            color: white;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }
        h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: white;
            color: #e91e63;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            margin: 10px;
            transition: transform 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎉 ¡Bienvenidas al Portal de Talleres!</h1>
        <p>Empodera tu futuro a través de talleres y capacitaciones diseñados específicamente para mujeres emprendedoras.</p>
        
        <div>
            <a href="{{ route('register') }}" class="btn">🚀 Comenzar Ahora</a>
            <a href="{{ route('login') }}" class="btn">🔑 Iniciar Sesión</a>
        </div>
        
        <div style="margin-top: 50px;">
            <h2>✨ Características Principales</h2>
            <ul style="text-align: left; max-width: 500px; margin: 0 auto;">
                <li>Talleres digitales y presenciales</li>
                <li>Seguimiento personalizado</li>
                <li>Material de apoyo descargable</li>
                <li>Certificaciones profesionales</li>
                <li>Comunidad de emprendedoras</li>
            </ul>
        </div>
    </div>
</body>
</html>
