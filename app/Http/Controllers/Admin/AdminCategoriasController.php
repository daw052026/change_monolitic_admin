<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoriasController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('petitions')->orderBy('id')->paginate(8);

        return view('admin.categorias.index', compact('categories'));
    }

    public function show($id)
    {
        $category = Category::with('petitions')->findOrFail($id);

        return view('admin.categorias.show', compact('category'));
    }

    public function create()
    {
        $category = null;

        return view('admin.categorias.edit-add', compact('category'));
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.categorias.edit-add', compact('category'));
    }

    public function store(Request $request)
    {
        Category::create($request->validate(['name' => 'required|max:255']));

        return redirect()->route('admincategorias.index')->with('success', 'Categoría creada');
    }

    public function update(Request $request, $id)
    {
        Category::findOrFail($id)->update($request->validate(['name' => 'required|max:255']));

        return redirect()->route('admincategorias.index')->with('success', 'Categoría actualizada');
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);

        if ($category->petitions()->exists()) {
            return back()->with('error', 'No se puede borrar una categoría con peticiones');
        }

        $category->delete();

        return redirect()->route('admincategorias.index')->with('success', 'Categoría borrada');
    }
}
