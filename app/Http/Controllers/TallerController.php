<?php

namespace App\Http\Controllers;

use App\Models\Taller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TallerController extends Controller
{
    public function index(Request $request)
    {
        $query = Taller::activos();

        // Filtros
        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        if ($request->filled('modalidad')) {
            $query->where('modalidad', $request->modalidad);
        }

        if ($request->filled('buscar')) {
            $query->where('titulo', 'like', '%' . $request->buscar . '%');
        }

        if ($request->filled('fecha_desde')) {
            $query->where('fecha_hora', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('fecha_hora', '<=', $request->fecha_hasta);
        }

        $talleres = $query->orderBy('fecha_hora', 'asc')->paginate(10);

        $categorias = Taller::distinct()->pluck('categoria');
        $modalidades = ['Virtual', 'Presencial'];

        return view('talleres.index', compact('talleres', 'categorias', 'modalidades'));
    }

    public function show(Taller $taller)
    {
        return view('talleres.show', compact('taller'));
    }

    public function create()
    {
        $categorias = ['Finanzas', 'Marketing Digital', 'Desarrollo Web', 'Emprendimiento', 'Liderazgo', 'Tecnología'];
        $modalidades = ['Virtual', 'Presencial'];
        
        return view('talleres.create', compact('categorias', 'modalidades'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'modalidad' => 'required|in:Virtual,Presencial',
            'categoria' => 'required|string|max:100',
            'fecha_hora' => 'required|date|after:now',
            'cupos_disponibles' => 'required|integer|min:1',
            'material_apoyo' => 'nullable|string',
            'imagen' => 'nullable|string|url',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Taller::create($request->all());

        return redirect()->route('talleres.index')
            ->with('success', 'Taller creado exitosamente.');
    }

    public function edit(Taller $taller)
    {
        $categorias = ['Finanzas', 'Marketing Digital', 'Desarrollo Web', 'Emprendimiento', 'Liderazgo', 'Tecnología'];
        $modalidades = ['Virtual', 'Presencial'];
        
        return view('talleres.edit', compact('taller', 'categorias', 'modalidades'));
    }

    public function update(Request $request, Taller $taller)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'modalidad' => 'required|in:Virtual,Presencial',
            'categoria' => 'required|string|max:100',
            'fecha_hora' => 'required|date',
            'cupos_disponibles' => 'required|integer|min:1',
            'material_apoyo' => 'nullable|string',
            'imagen' => 'nullable|string|url',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $taller->update($request->all());

        return redirect()->route('talleres.index')
            ->with('success', 'Taller actualizado exitosamente.');
    }

    public function destroy(Taller $taller)
    {
        $taller->update(['activo' => false]);

        return redirect()->route('talleres.index')
            ->with('success', 'Taller desactivado exitosamente.');
    }
}
