<?php

namespace App\Http\Controllers;
use App\Models\Alumno;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlumnoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alumnos = Alumno::all();
        return view('alumnos.index', ['alumnos' => $alumnos]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('alumnos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $request->validate([
            'codigo' => ['required', 'string', 'max:20', 'unique:alumnos,codigo'],
            'nombre' => ['required', 'string', 'max:255'],
            // Esta es la regla clave que debe estar funcionando:
            'correo' => ['required', 'email', 'max:255', 'unique:alumnos,correo'],
            'fecha_nacimiento' => ['required', 'date'],
            'sexo' => ['required'],
            'carrera' => ['required', 'string', 'max:255'],
        ]);

        
        
        Alumno::create($request->all());
       
        return redirect()->route('alumnos.index');


    }

    /**
     * Display the specified resource.
     */
   public function show(Alumno $alumno)
    {
        // Gracias al Route Model Binding, Laravel ya nos entrega el alumno
        // que corresponde al ID en la URL.
        
        // Simplemente retornamos la vista 'show' y le pasamos el alumno
        // que encontramos para que la vista pueda mostrar sus datos.
        return view('alumnos.show', compact('alumno'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alumno $alumno)
    {
        return view('alumnos.edit', compact('alumno'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alumno $alumno)
    {
       $request->validate([
            'codigo' => ['required', 'string', 'max:20', Rule::unique('alumnos', 'codigo')->ignore($alumno->id)],
            'nombre' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email', 'max:255', Rule::unique('alumnos', 'correo')->ignore($alumno->id)],
            'fecha_nacimiento' => ['required', 'date'],
            'sexo' => ['required'],
            'carrera' => ['required', 'string', 'max:255'],
        ]);

        // Actualiza el alumno con los nuevos datos
        $alumno->update($request->all());

        // Redirige al usuario a la lista de alumnos
        return redirect()->route('alumnos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alumno $alumno)
    {
        // Gracias al Route Model Binding de Laravel, ya tenemos el objeto del alumno
        // que se va a eliminar, buscado automáticamente por su ID en la URL.
        
        // Se llama al método delete() sobre la instancia del modelo.
        // Esto ejecutará la consulta SQL "DELETE FROM alumnos WHERE id = ?"
        $alumno->delete();
        
        // Después de eliminarlo, redirigimos al usuario a la página de la lista.
        // Esto le permite ver que el alumno ha sido eliminado correctamente.
        return redirect()->route('alumnos.index');
    }
}
