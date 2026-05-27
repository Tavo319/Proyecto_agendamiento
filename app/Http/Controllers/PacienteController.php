<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PacienteController extends Controller
{
    public function index()
    {
        $pacientes = Paciente::all();
        return view('admin.pacientes.index', compact('pacientes'));
    }

    public function create()
    {
        return view('admin.pacientes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'apellidos' => 'required',
            'CC' => 'required|unique:pacientes,CC',
            'Nro_seguro' => 'required|unique:pacientes,Nro_seguro',
            'Fecha_Nacimiento' => 'required',
            'genero' => 'required',
            'Celular' => 'required',
            'Correo' => 'required|email|unique:pacientes,Correo',
            'Direccion' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        $paciente = new Paciente();
        $this->savePaciente($paciente, $request);

        return redirect()->route('admin.pacientes.index')
            ->with('mensaje', 'Paciente registrado correctamente')
            ->with('icono', 'success');
    }

    public function show($id)
    {
        $paciente = Paciente::findOrFail($id);
        return view('admin.pacientes.show', compact('paciente'));
    }

    public function edit($id)
    {
        $paciente = Paciente::findOrFail($id);
        return view('admin.pacientes.edit', compact('paciente'));
    }

    public function update(Request $request, $id)
    {
        $paciente = Paciente::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'apellidos' => 'required',
            'CC' => 'required|unique:pacientes,CC,'.$id,
            'Nro_seguro' => 'required|unique:pacientes,Nro_seguro,'.$id,
            'Fecha_Nacimiento' => 'required',
            'genero' => 'required',
            'Celular' => 'required',
            'Correo' => 'required|email|unique:pacientes,Correo,'.$id,
            'Direccion' => 'required',
        ]);

        $this->savePaciente($paciente, $request);

        return redirect()->route('admin.pacientes.index')
            ->with('mensaje', 'Paciente actualizado correctamente')
            ->with('icono', 'success');
    }

    // 1. SOLO UN MÉTODO confirmDelete
    public function confirmDelete($id)
    {
        $paciente = Paciente::findOrFail($id);
        return view('admin.pacientes.delete', compact('paciente'));
    }

    // 2. MÉTODO destroy
    public function destroy($id)
    {
        Paciente::destroy($id);
        return redirect()->route('admin.pacientes.index')
            ->with('mensaje', 'Paciente eliminado correctamente')
            ->with('icono', 'success');
    }

    // 3. MÉTODO PRIVADO AL FINAL (Mapeo de datos)
    private function savePaciente(Paciente $paciente, Request $request)
    {
        $paciente->Nombre = $request->name; 
        $paciente->Apellidos = $request->apellidos;
        $paciente->CC = $request->CC;
        $paciente->Nro_seguro = $request->Nro_seguro;
        $paciente->Fecha_Nacimiento = $request->Fecha_Nacimiento;
        $paciente->Genero = $request->genero;
        $paciente->Celular = $request->Celular;
        $paciente->Correo = $request->Correo;
        $paciente->Direccion = $request->Direccion;
        $paciente->Grupo_sanguineo = $request->grupo_sanguineo;
        $paciente->Alergias = $request->Alergias;
        $paciente->Contacto_emergencia_1 = $request->Contacto_emergencia_1;
        $paciente->Contacto_emergencia_2 = $request->Contacto_emergencia_2;
        $paciente->Observaciones = $request->Descripcion;
        
        if ($request->filled('password')) {
            $paciente->password = Hash::make($request->password);
        }

        $paciente->save();
    }
} // Llave final de la clase