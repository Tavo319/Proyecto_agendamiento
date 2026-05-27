<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\Doctor;
use App\Models\Consultorio;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $horarios = Horario::with(['doctor', 'consultorio'])->get();
        $consultorios = Consultorio::all();
        return view('admin.horarios.index', compact('horarios', 'consultorios'));
    }

    /**
     * Carga dinámica de horarios por consultorio mediante AJAX
     */
    public function cargar_datos_consultorios($id){
        try {
        // Obtenemos los horarios correspondientes al consultorio seleccionado
        $horarios = Horario::with('doctor', 'consultorio')->where('consultorio_id', $id)->get();
        //print_r($horarios);          

         return view('admin.horarios.cargar_datos_consultorios', compact('horarios'));
            
        

        } catch (\Exception $exception) {
        // En caso de fallar, el error detallado se enviará a la consola F12
        return response()->json(['error' => $exception->getMessage()], 500);
        }

    }
        
   
    public function create()
    {
        $doctores = Doctor::all();
        $consultorios = Consultorio::all();
        $horarios = Horario::with('doctor', 'consultorio')->get();

        return view('admin.horarios.create', compact('doctores', 'consultorios', 'horarios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'dia' => 'required',
            'hora_inicio' => 'required|date_format:H:i',           
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',             
            'doctor_id' => 'required|exists:doctors,id', 
            'consultorio_id' => 'required|exists:consultorios,id',
        ]);

        // 1. REGLA DE SOLAPAMIENTO DE TIEMPO (Base para ambas validaciones)
        $tiempoSolapado = function($query) use ($request) {
            $query->where(function($q) use ($request) {
                $q->where('hora_inicio', '>=', $request->hora_inicio)
                  ->where('hora_inicio', '<', $request->hora_fin);
            })
            ->orWhere(function($q) use ($request) {
                $q->where('hora_fin', '>', $request->hora_inicio)
                  ->where('hora_fin', '<=', $request->hora_fin);
            })
            ->orWhere(function($q) use ($request) {
                $q->where('hora_inicio', '<', $request->hora_inicio)
                  ->where('hora_fin', '>', $request->hora_fin);
            });
        };

        // 2. VALIDACIÓN: ¿El doctor ya está ocupado a esa hora en otro lugar?
        $doctorOcupado = Horario::where('dia', $request->dia)
            ->where('doctor_id', $request->doctor_id)
            ->where($tiempoSolapado)
            ->exists();

        if ($doctorOcupado) {
            return redirect()->back()
                ->withInput()
                ->with('mensaje', 'El médico ya tiene un horario asignado en este rango de tiempo.')
                ->with('icono', 'error');
        }

        // 3. VALIDACIÓN: ¿El consultorio ya está siendo usado a esa hora por otro médico?
        $consultorioOcupado = Horario::where('dia', $request->dia)
            ->where('consultorio_id', $request->consultorio_id)
            ->where($tiempoSolapado)
            ->exists();

        if ($consultorioOcupado) {
            return redirect()->back()
                ->withInput()
                ->with('mensaje', 'El consultorio seleccionado ya está ocupado en este horario.')
                ->with('icono', 'error');
        }

        // Si pasa ambas validaciones, guardamos el registro
        Horario::create($request->all());

        return redirect()->route('admin.horarios.index')
            ->with('mensaje', 'Horario registrado correctamente')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $horario = Horario::findOrFail($id);
        return view('admin.horarios.show', compact('horario'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Horario $horario)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Horario $horario)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Horario $horario)
    {
        //
    }
}