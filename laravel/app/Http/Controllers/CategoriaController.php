<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $categorias = \App\Models\Categoria::all();
        return view("categoria.listaCategorias",["categorias"=>$categorias]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //
        try {
            $categoria = new Categoria();
            $categoria->nombre_categoria = $request->txtnombre;
            $categoria->save();
            return back()->with("correcto", "Categoría registrada correctamente");
        } catch (\Throwable $th) {
            return back()->with("error", "Error al registrar la categoría");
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
            $categoria = Categoria::find($request->txtid);
            if ($categoria) {
                $categoria->nombre_categoria = $request->txtnombre;
                $categoria->save();
                return back()->with("correcto", "Categoría actualizada correctamente");
            } else {
                return back()->with("error", "No se encontró la categoría para actualizar");
            }
        } catch (\Throwable $th) {
            return back()->with("error", "Error al actualizar la información de la categoría");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        try {
            $categoria = Categoria::find($id);
            if ($categoria) {
                $categoria->delete();
                return back()->with("correcto", "Categoría eliminada correctamente");
            } else {
                return back()->with("error", "No se encontró la categoría para eliminar");
            }
        } catch (\Throwable $th) {
            return back()->with("error", "Error al eliminar la categoría");
        }
    }
}
