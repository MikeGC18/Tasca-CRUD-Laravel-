<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::all();
        return view('categories.index', compact('categorias'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255'
        ]);

        Categoria::create($request->all());

        return redirect()->route('categories.index');
    }

    public function destroy(Categoria $category)
    {
        $category->delete();
        return redirect()->route('categories.index');
    }
}
