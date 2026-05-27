<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\User; 
use Illuminate\Support\Facades\Hash; 
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctores = Doctor::with('user')->get();
        return view('admin.doctores.index', compact('doctores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.doctores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'telefono' => 'required',
            'licencia_medica' => 'required',
            'especialidad' => 'required',
            'email' => 'required|max:250|unique:users',
            'password' => 'required|max:250|confirmed',
        ]);

        // 1. Crear y guardar el usuario en la tabla 'users'
        $usuario = new User();
        $usuario->name = $request->nombres;
        $usuario->email = $request->email; 
        $usuario->password = Hash::make($request->password);
        $usuario->save();

        // 2. Crear y guardar el doctor vinculado al usuario
        $doctor = new Doctor();
        $doctor->user_id = $usuario->id; 
        $doctor->nombres = $request->nombres; 
        $doctor->apellidos = $request->apellidos;
        $doctor->telefono = $request->telefono;
        $doctor->licencia_medica = $request->licencia_medica;
        $doctor->especialidad = $request->especialidad;
        $doctor->save();

        return redirect()->route('admin.doctores.index')
            ->with('mensaje', 'Doctor registrado correctamente')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.doctores.show', compact('doctor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.doctores.edit', compact('doctor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // 1. Forzamos la búsqueda del doctor real con findOrFail
        $doctor = Doctor::findOrFail($id);

        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'telefono' => 'required',
            'licencia_medica' => 'required',
            'especialidad' => 'required',
            'email' => 'required|max:250|unique:users,email,'.$doctor->user_id,
            'password' => 'nullable|max:250|confirmed', // Nullable para que no sea obligatorio al editar
        ]);

        // 2. Actualizar datos del doctor usando la instancia existente
        $doctor->nombres = $request->nombres; 
        $doctor->apellidos = $request->apellidos;
        $doctor->telefono = $request->telefono;
        $doctor->licencia_medica = $request->licencia_medica;
        $doctor->especialidad = $request->especialidad;
        $doctor->save();

        // 3. Buscar y actualizar datos del usuario usando su propia variable ($usuario)
        $usuario = User::findOrFail($doctor->user_id);
        $usuario->name = $request->nombres;
        $usuario->email = $request->email;

        // Si se ingresó una nueva contraseña, se encripta y se asigna
        if ($request->filled('password')) {
            $usuario->password = Hash::make($request->password);
        }
        $usuario->save();

        return redirect()->route('admin.doctores.index')
            ->with('mensaje', 'Doctor actualizado correctamente')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */

    public function confirmDelete($id){

        $doctor = Doctor::findOrFail($id);
        return view('admin.doctores.delete', compact('doctor'));
      
    }


    public function destroy($id)
    {
        $doctor = Doctor::find($id);

        //Eliminar al usuario asociado
        $user = $doctor->user;
        $user->delete();

        //Eliminar a la secretaria
        $doctor->delete();

        return redirect()->route('admin.doctores.index')
            ->with('mensaje', 'Registro eliminado')
            ->with('icono', 'success');
    }

    
}