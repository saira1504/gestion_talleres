# Portal de Talleres para Mujeres Emprendedoras

Un sistema web completo desarrollado en Laravel 12 para la gestión de talleres y capacitaciones dirigidas a mujeres emprendedoras. El proyecto se enfoca en la usabilidad, inclusión digital y autonomía económica femenina.

## 🎯 Objetivo del Proyecto

Las aprendices desarrollan un portal web que permite a mujeres emprendedoras:
- Inscribirse, consultar y dar seguimiento a talleres o capacitaciones digitales y presenciales
- Gestionar su perfil personal y preferencias
- Acceder a material de apoyo y calificar talleres completados
- Recibir recomendaciones personalizadas basadas en sus intereses

## 🔑 Componentes Principales

### 1. Sistema de Autenticación
- **Registro de usuarias** con validaciones de seguridad
- **Login** con recordatorio de sesión
- **Perfil personal** con información básica e intereses

### 2. Catálogo de Talleres
- **Listado paginado** (máximo 10 por página)
- **Filtros avanzados** por categoría, modalidad, fecha y búsqueda
- **Información detallada** de cada taller
- **Sistema de cupos** con control automático

### 3. Gestión de Inscripciones
- **Inscripción/desinscripción** a talleres
- **Seguimiento de estado** (Inscrita/Finalizado/Cancelada)
- **Calificación y comentarios** post-taller
- **Material de apoyo** disponible

### 4. Dashboard Personalizado
- **Estadísticas** de participación
- **Inscripciones recientes**
- **Recomendaciones** basadas en intereses
- **Acciones rápidas**

## 🗂️ Estructura de Base de Datos

### Tablas Principales

#### 1. Usuarias
- `id_usuaria` (PK)
- `tipo_identificacion`
- `numero_identificacion`
- `nombre_completo`
- `correo`
- `celular`
- `intereses` (JSON)
- `password`

#### 2. Talleres
- `id_taller` (PK)
- `titulo`
- `descripcion`
- `modalidad` (Virtual/Presencial)
- `categoria`
- `fecha_hora`
- `cupos_disponibles`
- `material_apoyo`
- `imagen`
- `activo`

#### 3. Inscripciones
- `id_inscripcion` (PK)
- `id_usuaria` (FK)
- `id_taller` (FK)
- `estado` (Inscrita/Finalizado/Cancelada)
- `calificacion` (1-5)
- `asistencia` (Sí/No)
- `comentarios`

## 🚀 Instalación y Configuración

### Requisitos Previos
- PHP 8.2 o superior
- Composer
- SQLite (incluido) o MySQL/PostgreSQL
- Node.js (opcional, para assets)

### Pasos de Instalación

1. **Clonar el repositorio**
```bash
git clone <url-del-repositorio>
cd gestion-de-talleres
```

2. **Instalar dependencias**
```bash
composer install
```

3. **Configurar variables de entorno**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurar base de datos**
```bash
# Para SQLite (recomendado para desarrollo)
touch database/database.sqlite
# Configurar en .env: DB_CONNECTION=sqlite
```

5. **Ejecutar migraciones**
```bash
php artisan migrate
```

6. **Poblar con datos de ejemplo**
```bash
php artisan db:seed --class=TallerSeeder
```

7. **Iniciar servidor de desarrollo**
```bash
php artisan serve
```

### Acceso al Sistema
- **URL**: http://localhost:8000
- **Registro**: http://localhost:8000/register
- **Login**: http://localhost:8000/login

## 🎨 Características del Diseño

### Responsive Design
- **Mobile-first** approach
- **Bootstrap 5** para componentes
- **Font Awesome** para iconografía
- **Diseño adaptable** a todos los dispositivos

### Paleta de Colores
- **Primario**: #e91e63 (Rosa)
- **Secundario**: #9c27b0 (Púrpura)
- **Acento**: #ff9800 (Naranja)
- **Éxito**: #4caf50 (Verde)
- **Advertencia**: #ff9800 (Naranja)
- **Peligro**: #f44336 (Rojo)

### Componentes UI
- **Cards** con efectos hover
- **Badges** para estados y categorías
- **Alertas** informativas
- **Formularios** con validación
- **Tablas** responsivas
- **Paginación** personalizada

## 🔧 Funcionalidades Técnicas

### Validaciones
- **Formularios** con validación del lado servidor
- **Mensajes de error** claros y específicos
- **Validación de contraseñas** fuertes
- **Verificación de cupos** disponibles

### Seguridad
- **Autenticación** con Laravel Auth
- **Protección CSRF** en formularios
- **Middleware** de autenticación
- **Validación** de permisos

### Optimización
- **Eager loading** para relaciones
- **Paginación** eficiente
- **Scopes** para consultas comunes
- **Índices** en base de datos

## 📱 Funcionalidades de Usuario

### Para Usuarias Registradas
- ✅ Ver catálogo completo de talleres
- ✅ Filtrar y buscar talleres
- ✅ Inscribirse en talleres disponibles
- ✅ Gestionar inscripciones (cancelar)
- ✅ Ver historial de participación
- ✅ Calificar talleres completados
- ✅ Actualizar perfil e intereses
- ✅ Recibir recomendaciones personalizadas

### Características Adicionales
- 🔔 **Sistema de notificaciones** (preparado)
- 📧 **Recordatorios por email** (preparado)
- 🏆 **Sistema de badges** (preparado)
- 📊 **Reportes de participación** (preparado)

## 🛠️ Estructura del Proyecto

```
gestion-de-talleres/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── InscripcionController.php
│   │   └── TallerController.php
│   └── Models/
│       ├── Usuaria.php
│       ├── Taller.php
│       └── Inscripcion.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   ├── auth/
│   ├── talleres/
│   ├── inscripciones/
│   └── layouts/
└── routes/
    └── web.php
```

## 🎓 Criterios de Evaluación Cumplidos

### ✅ Funcionalidades Implementadas
- [x] Login y registro completo
- [x] Perfil de usuaria editable
- [x] Catálogo con filtros y búsqueda
- [x] Sistema de inscripciones
- [x] Gestión de cupos
- [x] Calificaciones post-taller

### ✅ Requisitos Técnicos
- [x] Base de datos con 3+ tablas
- [x] CRUD completo para talleres
- [x] Validaciones en formularios
- [x] Diseño responsive
- [x] Mensajes de error claros

### ✅ Innovación y Extras
- [x] Sistema de recomendaciones
- [x] Dashboard personalizado
- [x] Estadísticas de participación
- [x] Interfaz moderna y accesible
- [x] Código bien estructurado

## 🚀 Próximas Mejoras

### Funcionalidades Planificadas
- [ ] Sistema de notificaciones por email
- [ ] Panel de administración
- [ ] Reportes y estadísticas avanzadas
- [ ] Sistema de badges por logros
- [ ] Integración con redes sociales
- [ ] App móvil (React Native)

### Mejoras Técnicas
- [ ] Tests automatizados
- [ ] API REST para móvil
- [ ] Cache de consultas
- [ ] Optimización de imágenes
- [ ] Sistema de backup automático

## 👥 Contribución

Este proyecto fue desarrollado como parte de un reto educativo para empoderar a mujeres emprendedoras a través de la tecnología.

### Cómo Contribuir
1. Fork el proyecto
2. Crea una rama para tu feature
3. Commit tus cambios
4. Push a la rama
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 🤝 Contacto

Para preguntas o soporte:
- **Email**: info@portaltalleres.com
- **GitHub**: [Issues del proyecto]

---

**Desarrollado con ❤️ para empoderar a mujeres emprendedoras**
