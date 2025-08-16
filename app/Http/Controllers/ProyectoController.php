<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use PDF;


class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proyectos = Proyecto::all();
       return view('proyectos.index',compact('proyectos')); //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('proyectos.create');//
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Valida y guarda los datos
    Proyecto::create($request->all());

    return redirect()->route('proyectos.index')
                     ->with('success', 'Proyecto creado exitosamente.');//
    }

    /**
     * Display the specified resource.
     */
    public function show(Proyecto $proyecto)
    {
         // Valida y guarda los datos
        return view('proyectos.show', compact('proyecto'));//

    //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proyecto $proyecto)
    {
       return view('proyectos.edit', compact('proyecto')); //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proyecto $proyecto)
    {
        //Valida y actualiza los datos del proyecto
    $proyecto->update($request->all());
    return redirect()->route('proyectos.index')
                     ->with('success', 'Proyecto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proyecto $proyecto)
    {
        //Elimina el registro del proyecto de la base de datos
    $proyecto->delete();

    return redirect()->route('proyectos.index')
                     ->with('success', 'Proyecto eliminado exitosamente.');
    }

    // AÑADE ESTE NUEVO MÉTODO JUSTO AQUÍ
    public function generarReporte()
    {
        $proyectos = Proyecto::all(); // Obtiene todos los proyectos
        $pdf = PDF::loadView('proyectos.reporte', ['proyectos' => $proyectos]); // Carga la vista del reporte con los datos
        return $pdf->download('reporte_proyectos.pdf'); // Genera la descarga del PDF
    }
}
