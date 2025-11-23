<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prestamo;
class PrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $prestamos =Prestamo::with('libro',"estudiante")->get();
        $libros = \App\Models\Libro::all();
        $estudiantes = \App\Models\Estudiante::all();
        return view("prestamo.listaPrestamos",["prestamos"=>$prestamos,"libros"=>$libros,"estudiantes"=>$estudiantes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //
        try {
            $libro = new Prestamo();
            $libro->fecha = $request->txtfecha;
            $libro->idlibro = $request->txtlibro;
            $libro->idestudiante = $request->txtestudiante;
            $libro->save();
            return back()->with("correcto", "Prestamo registrado correctamente");
        } catch (\Throwable $th) {
            return back()->with("error", "Error al registrar el prestamo");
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
            $prestamo = Prestamo::find($request->txtid);
            if ($prestamo) {
                $prestamo->fecha = $request->txtfecha;
                $prestamo->idlibro = $request->txtlibro;
                $prestamo->idestudiante = $request->txtestudiante;
                $prestamo->save();
                return back()->with("correcto", "Prestamo actualizado");
            } else {
                return back()->with("error", "No se encontró el prestamo para actualizar");
            }
        } catch (\Throwable $th) {
            return back()->with("error", "Error al actualizar la información del prestamo");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        try {
            $prestamo = Prestamo::find($id);
            if ($prestamo) {
                $prestamo->delete();
                return back()->with("correcto", "Prestamo eliminada correctamente");
            } else {
                return back()->with("error", "No se encontró el prestamo para eliminar");
            }
        } catch (\Throwable $th) {
            return back()->with("error", "Error al eliminar el prestamo");
        }
    }
}
