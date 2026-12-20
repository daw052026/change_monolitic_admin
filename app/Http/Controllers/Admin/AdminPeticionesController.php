<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Petition;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AdminPeticionesController extends Controller
{
    public function index()
    {
        $petitions = Petition::with('files')->orderBy('id')->paginate(5);

        return view('admin.peticiones.index', compact('petitions'));
    }

    public function show($id)
    {
        $petition = Petition::with('files', 'user', 'category')->findOrFail($id);

        return view('admin.peticiones.show', compact('petition'));
    }

    public function create()
    {
        $petition = null;
        $categories = Category::all();

        return view('admin.peticiones.edit-add', compact('petition', 'categories'));
    }

    public function edit($id)
    {
        $petition = Petition::findOrFail($id);
        $categories = Category::all();

        return view('admin.peticiones.edit-add', compact('petition', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request, 'required');

        try {
            DB::transaction(function () use ($request, $data) {
                $petition = Petition::create($data + ['user_id' => Auth::id()]);
                $this->fileUpload($request, $petition);
            });
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage())->withInput();
        }

        return redirect()->route('adminpeticiones.index')->with('success', 'Petición creada');
    }

    public function update(Request $request, $id)
    {
        $petition = Petition::findOrFail($id);
        $data = $this->validateData($request, 'nullable');

        try {
            DB::transaction(function () use ($request, $data, $petition) {
                $petition->update($data);

                if ($request->hasFile('file')) {
                    $this->deleteFiles($petition);
                    $this->fileUpload($request, $petition);
                }
            });
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage())->withInput();
        }

        return redirect()->route('adminpeticiones.index')->with('success', 'Petición actualizada');
    }

    public function delete($id)
    {
        $petition = Petition::findOrFail($id);

        if ($petition->firmas()->exists()) {
            return back()->with('error', 'No se puede borrar una petición firmada');
        }

        $this->deleteFiles($petition);
        $petition->delete();

        return redirect()->route('adminpeticiones.index')->with('success', 'Petición borrada');
    }

    public function cambiarEstado($id)
    {
        $petition = Petition::findOrFail($id);
        $petition->estado = $petition->estado == 'aceptada' ? 'pendiente' : 'aceptada';
        $petition->save();

        return back()->with('success', 'Estado actualizado');
    }

    private function validateData(Request $request, $fileRule)
    {
        $data = $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'destinatario' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'estado' => 'required|in:aceptada,pendiente',
            'file' => $fileRule . '|image|max:5120',
        ]);
        unset($data['file']);

        return $data;
    }

    private function fileUpload(Request $request, Petition $petition)
    {
        $file = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('peticiones'), $filename);

        $petition->files()->create(['name' => $filename, 'file_path' => 'peticiones/' . $filename]);
    }

    private function deleteFiles(Petition $petition)
    {
        foreach ($petition->files as $file) {
            if (file_exists(public_path($file->file_path))) {
                unlink(public_path($file->file_path));
            }
        }

        $petition->files()->delete();
    }
}
