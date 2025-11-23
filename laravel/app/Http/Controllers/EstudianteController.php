<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;
class EstudianteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $estudiantes = \App\Models\Estudiante::all();
        return view("estudiante.listaEstudiantes",["estudiantes"=>$estudiantes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        try {
            $estudiante = new Estudiante();
            $estudiante->nombre = $request->txtnombre;
            $estudiante->save();
            return back()->with("correcto", "Estudiante registrado correctamente");
        } catch (\Throwable $th) {
            return back()->with("error", "Error al registrar el estudiante");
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
            $estudiante = Estudiante::find($request->txtid);
            if ($estudiante) {
                $estudiante->nombre = $request->txtnombre;
                $estudiante->save();
                return back()->with("correcto", "Estudiante actualizado");
            } else {
                return back()->with("error", "No se encontró el estudiante para actualizar");
            }
        } catch (\Throwable $th) {
            return back()->with("error", "Error al actualizar la información del estudiante");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        try {
            $estudiante = Estudiante::find($id);
            if ($estudiante) {
                $estudiante->delete();
                return back()->with("correcto", "Estudiante eliminada correctamente");
            } else {
                return back()->with("error", "No se encontró el estudiante para eliminar");
            }
        } catch (\Throwable $th) {
            return back()->with("error", "Error al eliminar el estudiante");
        }
    }
}
