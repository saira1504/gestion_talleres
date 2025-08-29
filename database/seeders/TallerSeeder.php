<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Taller;
use Carbon\Carbon;

class TallerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $talleres = [
            [
                'titulo' => 'Finanzas Personales para Emprendedoras',
                'descripcion' => 'Aprende a gestionar tus finanzas personales y empresariales de manera efectiva. Incluye presupuesto, ahorro, inversión y planificación financiera.',
                'modalidad' => 'Virtual',
                'categoria' => 'Finanzas',
                'fecha_hora' => Carbon::now()->addDays(7)->setTime(14, 0),
                'cupos_disponibles' => 25,
                'material_apoyo' => 'Presentación PDF, Plantillas de presupuesto, Enlaces a recursos adicionales',
                'imagen' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=400',
                'activo' => true,
            ],
            [
                'titulo' => 'Marketing Digital para Redes Sociales',
                'descripcion' => 'Domina las estrategias de marketing digital para potenciar tu presencia en redes sociales y llegar a más clientes.',
                'modalidad' => 'Presencial',
                'categoria' => 'Marketing Digital',
                'fecha_hora' => Carbon::now()->addDays(10)->setTime(16, 30),
                'cupos_disponibles' => 20,
                'material_apoyo' => 'Guía de mejores prácticas, Herramientas recomendadas, Casos de estudio',
                'imagen' => 'https://images.unsplash.com/photo-1611162617213-7d7a39e9b1d7?w=400',
                'activo' => true,
            ],
            [
                'titulo' => 'Introducción al Desarrollo Web',
                'descripcion' => 'Aprende los fundamentos del desarrollo web: HTML, CSS y JavaScript básico para crear tu primera página web.',
                'modalidad' => 'Virtual',
                'categoria' => 'Desarrollo Web',
                'fecha_hora' => Carbon::now()->addDays(14)->setTime(10, 0),
                'cupos_disponibles' => 30,
                'material_apoyo' => 'Código de ejemplo, Editor online, Recursos de aprendizaje',
                'imagen' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=400',
                'activo' => true,
            ],
            [
                'titulo' => 'Liderazgo Femenino en el Emprendimiento',
                'descripcion' => 'Desarrolla habilidades de liderazgo efectivo y aprende a gestionar equipos en el contexto del emprendimiento femenino.',
                'modalidad' => 'Presencial',
                'categoria' => 'Liderazgo',
                'fecha_hora' => Carbon::now()->addDays(21)->setTime(15, 0),
                'cupos_disponibles' => 15,
                'material_apoyo' => 'Test de liderazgo, Ejercicios prácticos, Bibliografía recomendada',
                'imagen' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400',
                'activo' => true,
            ],
            [
                'titulo' => 'Estrategias de Emprendimiento Digital',
                'descripcion' => 'Descubre cómo crear y escalar un negocio digital exitoso en la era de la transformación digital.',
                'modalidad' => 'Virtual',
                'categoria' => 'Emprendimiento',
                'fecha_hora' => Carbon::now()->addDays(28)->setTime(18, 0),
                'cupos_disponibles' => 35,
                'material_apoyo' => 'Plan de negocio template, Análisis de mercado, Herramientas digitales',
                'imagen' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=400',
                'activo' => true,
            ],
            [
                'titulo' => 'Tecnologías Emergentes para Negocios',
                'descripcion' => 'Explora las últimas tendencias tecnológicas y cómo pueden beneficiar a tu negocio: IA, blockchain, IoT.',
                'modalidad' => 'Virtual',
                'categoria' => 'Tecnología',
                'fecha_hora' => Carbon::now()->addDays(35)->setTime(11, 0),
                'cupos_disponibles' => 40,
                'material_apoyo' => 'Reportes de tendencias, Demos interactivas, Casos de uso',
                'imagen' => 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=400',
                'activo' => true,
            ],
            [
                'titulo' => 'Gestión de Proyectos Ágiles',
                'descripcion' => 'Aprende metodologías ágiles para gestionar proyectos de manera eficiente y adaptativa.',
                'modalidad' => 'Presencial',
                'categoria' => 'Liderazgo',
                'fecha_hora' => Carbon::now()->addDays(42)->setTime(14, 30),
                'cupos_disponibles' => 18,
                'material_apoyo' => 'Plantillas de Scrum, Herramientas de gestión, Ejercicios prácticos',
                'imagen' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=400',
                'activo' => true,
            ],
            [
                'titulo' => 'Branding Personal para Emprendedoras',
                'descripcion' => 'Construye tu marca personal y profesional para destacar en el mercado y conectar con tu audiencia.',
                'modalidad' => 'Virtual',
                'categoria' => 'Marketing Digital',
                'fecha_hora' => Carbon::now()->addDays(49)->setTime(16, 0),
                'cupos_disponibles' => 25,
                'material_apoyo' => 'Guía de branding, Templates de diseño, Ejercicios de autoconocimiento',
                'imagen' => 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=400',
                'activo' => true,
            ],
        ];

        foreach ($talleres as $taller) {
            Taller::create($taller);
        }
    }
}
