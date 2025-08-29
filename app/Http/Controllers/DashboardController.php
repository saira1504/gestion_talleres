<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $usuaria = Auth::user();
        
        // Obtener inscripciones recientes
        $inscripcionesRecientes = $usuaria->inscripciones()
            ->with('taller')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Obtener talleres recomendados basados en intereses
        $intereses = $usuaria->intereses_array ?? [];
        $talleresRecomendados = collect();
        
        if (!empty($intereses)) {
            $talleresRecomendados = \App\Models\Taller::activos()
                ->whereIn('categoria', $intereses)
                ->where('fecha_hora', '>', now())
                ->whereDoesntHave('inscripciones', function($query) use ($usuaria) {
                    $query->where('id_usuaria', $usuaria->id_usuaria);
                })
                ->take(3)
                ->get();
        }

        // Estadísticas
        $totalInscripciones = $usuaria->inscripciones()->count();
        $talleresCompletados = $usuaria->inscripciones()->where('estado', 'Finalizado')->count();
        $talleresPendientes = $usuaria->inscripciones()->where('estado', 'Inscrita')->count();

        return view('dashboard', compact(
            'usuaria',
            'inscripcionesRecientes',
            'talleresRecomendados',
            'totalInscripciones',
            'talleresCompletados',
            'talleresPendientes'
        ));
    }

    public function perfil()
    {
        $usuaria = Auth::user();
        return view('perfil', compact('usuaria'));
    }

    public function actualizarPerfil(Request $request)
    {
        $usuaria = Auth::user();

        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'celular' => 'required|string|max:20',
            'intereses' => 'nullable|array',
        ]);

        $usuaria->update([
            'nombre_completo' => $request->nombre_completo,
            'celular' => $request->celular,
            'intereses' => $request->intereses,
        ]);

        return redirect()->back()
            ->with('success', 'Perfil actualizado exitosamente.');
    }
}
