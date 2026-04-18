<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TareaController extends Controller
{
    public function index() {
        $tareas = Tarea::where('user_id', Auth::id())->with('categoria')->get();
        return view('tareas.index', compact('tareas'));
    }

    public function create() {
        $categorias = Categoria::all();
        return view('tareas.create', compact('categorias'));
    }

    public function store(Request $request) {
    $request->validate([
        'title' => [
            'required',
            'min:4',
            'regex:/[a-zA-Z]/',
            'not_regex:/^(tarea|task|prueba|test)$/i',
        ],
        'description' => [
            'required',
            'min:10',
            'regex:/[a-zA-Z]/',
        ],
        'category_id' => 'required|exists:categories,id',
        'due_date' => 'required|date|after_or_equal:today', 
    ], [
        'title.min' => 'El título debe ser más descriptivo (mínimo 4 letras).',
        'title.regex' => 'El título no puede ser solo números.',
        'description.min' => 'La descripción es demasiado corta.',
        'description.regex' => 'La descripción debe contener texto.',
        'data_execute.required' => 'Debes seleccionar una fecha para la tarea.',
        'data_execute.after_or_equal' => 'No puedes poner una fecha que ya ha pasado.',
    ]);

    Tarea::create([
        'title' => $request->title,
        'description' => $request->description,
        'category_id' => $request->category_id,
        'data_execute' => $request->data_execute, 
        'due_date' => $request->due_date, 
        'user_id' => Auth::id(), 
    ]);

    return redirect()->route('tareas.index')->with('success', 'Tarea creada correctamente');
    }

    public function edit(Tarea $tarea) {
        if ($tarea->user_id !== Auth::id()) abort(403);
        
        $categorias = Categoria::all();
        return view('tareas.edit', compact('tarea', 'categorias'));
    }

    public function update(Request $request, Tarea $tarea) {
    if ($tarea->user_id !== Auth::id()) abort(403);

    $validated = $request->validate([
        'title' => 'required|max:255',
        'category_id' => 'required|exists:categories,id',
        'description' => 'nullable',
        'due_date' => 'required|date|after_or_equal:today'
    ]);

    $tarea->update($validated); 
    return redirect()->route('tareas.index');
    }

    public function destroy(Tarea $tarea) {
        if ($tarea->user_id !== Auth::id()) abort(403);
        $tarea->delete();
        return redirect()->route('tareas.index');
    }
}
