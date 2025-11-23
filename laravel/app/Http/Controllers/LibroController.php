<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;
use Illuminate\Support\Facades\DB;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $libros =Libro::with('categoria')->get();
        $categorias = \App\Models\Categoria::all();
        return view("libro.listaLibros",["libros"=>$libros,"categorias"=>$categorias]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //
        try {
            $libro = new Libro();
            $libro->idcategoria = $request->txtcategoria;
            $libro->nombre_libro = $request->txtnombre;
            $libro->autor = $request->txtautor;
            $libro->save();
            return back()->with("correcto", "Libro registrado correctamente");
        } catch (\Throwable $th) {
            return back()->with("error", "Error al registrar el libro");
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        //
        try {
            $libro = Libro::find($request->txtid);
            if ($libro) {
                $libro->idcategoria = $request->txtcategoria;
                $libro->nombre_libro = $request->txtnombre;
                $libro->autor = $request->txtautor;
                $libro->save();
                return back()->with("correcto", "Libro actualizado");
            } else {
                return back()->with("error", "No se encontró el libro para actualizar");
            }
        } catch (\Throwable $th) {
            return back()->with("error", "Error al actualizar la información del libro");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        try {
            $libro = Libro::find($id);
            if ($libro) {
                $libro->delete();
                return back()->with("correcto", "Libro eliminada correctamente");
            } else {
                return back()->with("error", "No se encontró el libro para eliminar");
            }
        } catch (\Throwable $th) {
            return back()->with("error", "Error al eliminar el libro");
        }
    }
}
