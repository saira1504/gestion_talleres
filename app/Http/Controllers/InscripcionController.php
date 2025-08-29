<?php

namespace App\Http\Controllers;

use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InscripcionController extends Controller
{
    public function index()
    {
        $inscripciones = Auth::user()->inscripciones()
            ->with('taller')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('inscripciones.index', compact('inscripciones'));
    }

    public function store(Request $request, Taller $taller)
    {
        // Verificar si ya está inscrita
        $inscripcionExistente = Inscripcion::where('id_usuaria', Auth::id())
            ->where('id_taller', $taller->id_taller)
            ->first();

        if ($inscripcionExistente) {
            return redirect()->back()
                ->with('error', 'Ya estás inscrita en este taller.');
        }

        // Verificar cupos disponibles
        if (!$taller->tieneCuposDisponibles()) {
            return redirect()->back()
                ->with('error', 'No hay cupos disponibles para este taller.');
        }

        Inscripcion::create([
            'id_usuaria' => Auth::id(),
            'id_taller' => $taller->id_taller,
            'estado' => 'Inscrita',
        ]);

        return redirect()->back()
            ->with('success', '¡Te has inscrito exitosamente en el taller!');
    }

    public function cancelar(Inscripcion $inscripcion)
    {
        // Verificar que la inscripción pertenece a la usuaria autenticada
        if ($inscripcion->id_usuaria !== Auth::id()) {
            abort(403);
        }

        $inscripcion->cancelar();

        return redirect()->back()
            ->with('success', 'Inscripción cancelada exitosamente.');
    }

    public function calificar(Request $request, Inscripcion $inscripcion)
    {
        // Verificar que la inscripción pertenece a la usuaria autenticada
        if ($inscripcion->id_usuaria !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'calificacion' => 'required|integer|between:1,5',
            'asistencia' => 'required|boolean',
            'comentarios' => 'nullable|string|max:500',
        ]);

        $inscripcion->update([
            'calificacion' => $request->calificacion,
            'asistencia' => $request->asistencia,
            'comentarios' => $request->comentarios,
        ]);

        return redirect()->back()
            ->with('success', 'Calificación enviada exitosamente.');
    }

    public function show(Inscripcion $inscripcion)
    {
        // Verificar que la inscripción pertenece a la usuaria autenticada
        if ($inscripcion->id_usuaria !== Auth::id()) {
            abort(403);
        }

        return view('inscripciones.show', compact('inscripcion'));
    }
}
