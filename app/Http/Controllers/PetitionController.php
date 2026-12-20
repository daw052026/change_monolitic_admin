<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\File;
use App\Models\Petition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PetitionController extends Controller
{
    public function index()
    {
        try {
            $petitions = Petition::with('files')
                ->where('estado', 'aceptada')
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $heading = 'Descubrir peticiones';
        return view('petitions.index', compact('petitions', 'heading'));
    }

    public function listMine()
    {
        try {
            $petitions = Petition::with('files')
                ->where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $heading = 'Mis peticiones';
        return view('petitions.index', compact('petitions', 'heading'));
    }

    public function peticionesFirmadas()
    {
        try {
            $usuario = Auth::user();
            $petitions = $usuario->firmas()->with('files')->paginate(5);
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $heading = 'Peticiones firmadas';
        return view('petitions.index', compact('petitions', 'heading'));
    }

    public function show($id)
    {
        try {
            $petition = Petition::findOrFail($id);
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return view('petitions.show', compact('petition'));
    }

    public function create()
    {
        try {
            $categories = Category::all();
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return view('petitions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'destinatario' => 'required|max:255',
            'categoria_id' => 'required|exists:categories,id',
            'file' => 'required|image|max:5120',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $petition = new Petition();
                $petition->titulo = $request->titulo;
                $petition->descripcion = $request->descripcion;
                $petition->destinatario = $request->destinatario;
                $petition->category_id = $request->categoria_id;
                $petition->user_id = Auth::id();
                $petition->firmantes = 0;
                $petition->estado = 'pendiente';
                $petition->save();

                $this->fileUpload($request, $petition->id);
            });
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage())->withInput();
        }

        return redirect()->route('peticiones.mine')->with('success', 'Petición creada correctamente');
    }

    public function edit($id)
    {
        try {
            $petition = Petition::findOrFail($id);

            $this->authorize('update', $petition);

            $categories = Category::all();
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return view('petitions.edit', compact('petition', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'destinatario' => 'required|max:255',
            'categoria_id' => 'required|exists:categories,id',
            'file' => 'nullable|image|max:5120',
        ]);

        try {
            $petition = Petition::findOrFail($id);

            $this->authorize('update', $petition);

            DB::transaction(function () use ($request, $petition) {
                $petition->titulo = $request->titulo;
                $petition->descripcion = $request->descripcion;
                $petition->destinatario = $request->destinatario;
                $petition->category_id = $request->categoria_id;
                $petition->save();

                if ($request->hasFile('file')) {
                    $this->deleteFiles($petition);
                    $this->fileUpload($request, $petition->id);
                }
            });
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage())->withInput();
        }

        return redirect()->route('peticiones.show', $id)->with('success', 'Petición actualizada');
    }

    public function delete($id)
    {
        try {
            $petition = Petition::findOrFail($id);

            $this->authorize('delete', $petition);

            DB::transaction(function () use ($petition) {
                $this->deleteFiles($petition);
                $petition->firmas()->detach();
                $petition->delete();
            });
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()->route('peticiones.mine')->with('success', 'Petición borrada');
    }

    public function firmar($id)
    {
        try {
            $petition = Petition::findOrFail($id);

            if ($petition->firmas()->where('users.id', Auth::id())->exists()) {
                return back()->with('error', 'Ya has firmado esta petición');
            }

            $petition->firmas()->attach(Auth::id());
            $petition->firmantes = ($petition->firmantes ?? 0) + 1;
            $petition->save();
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', '¡Gracias por firmar!');
    }

    private function fileUpload(Request $request, $petitionId)
    {
        $file = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('peticiones'), $filename);

        $fileModel = new File();
        $fileModel->petition_id = $petitionId;
        $fileModel->name = $filename;
        $fileModel->file_path = 'peticiones/' . $filename;

        if (!$fileModel->save()) {
            throw new \Exception('Error guardando el archivo');
        }

        return $fileModel;
    }

    private function deleteFiles(Petition $petition)
    {
        foreach ($petition->files as $file) {
            $path = public_path($file->file_path);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $petition->files()->delete();
    }
}
