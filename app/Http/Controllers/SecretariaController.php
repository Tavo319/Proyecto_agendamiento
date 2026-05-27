<?php

namespace App\Http\Controllers;

use App\Models\Secretaria;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;


class SecretariaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $secretarias = Secretaria::with(relations: 'user')->get();
        return view('admin.secretarias.index',compact('secretarias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('admin.secretarias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //$datos = request()->all();
        //return response()->json($datos);

        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'cc' => 'required|unique:secretarias',
            'celular' => 'required',
            'fecha_nacimiento' => 'required',
            'direccion' => 'required',
            'email' => 'required|max:250|unique:users',
            'password' => 'required|max:250|confirmed',
            
        ]);

        $usuario = new User();
        $usuario->name = $request->nombres;
        $usuario->email = $request->email;
        $usuario->password = Hash::make($request->password);
        $usuario->save(); 

        $secretaria = new Secretaria();
        $secretaria->user_id = $usuario->id;
        $secretaria->nombres = $request->nombres;
        $secretaria->apellidos = $request->apellidos;
        $secretaria->cc = $request->cc;
        $secretaria->celular = $request->celular;
        $secretaria->fecha_nacimiento = $request->fecha_nacimiento;
        $secretaria->dirección = $request->direccion;
        $secretaria->save();

        return redirect()->route('admin.secretarias.index')
            ->with ('mensaje','Registro correcto')
            ->with ('icono','success');






    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $secretaria = Secretaria::with(relations: 'user')->findorFail($id);
        return view('admin.secretarias.show', compact('secretaria'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $secretaria = Secretaria::with(relations: 'user')->findorFail($id);
        return view('admin.secretarias.edit', compact('secretaria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // 1. Forzamos la búsqueda de la secretaría real con su usuario asociado
        $secretaria = Secretaria::with('user')->findOrFail($id);

        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'cc' => [
                'required',
                Rule::unique('secretarias', 'cc')->ignore($secretaria->id),
            ],
            'celular' => 'required',
            'fecha_nacimiento' => 'required',
            'direccion' => 'required',
            'email' => [
                'required',
                'max:250',
                // 2. Extraemos el ID del usuario directamente desde la consulta real
                Rule::unique('users', 'email')->ignore($secretaria->user_id),
            ],
            'password' => 'nullable|max:250|confirmed',
        ]);

        // Actualizar datos de la secretaría
        $secretaria->nombres = $request->nombres;
        $secretaria->apellidos = $request->apellidos;
        $secretaria->cc = $request->cc;
        $secretaria->celular = $request->celular;
        $secretaria->fecha_nacimiento = $request->fecha_nacimiento;
        $secretaria->dirección = $request->direccion;
        $secretaria->save();

        // Actualizar datos del usuario
        $usuario = User::findOrFail($secretaria->user_id);
        $usuario->name = $request->nombres;
        $usuario->email = $request->email;

        if ($request->filled('password')) {
            $usuario->password = Hash::make($request->password);
        }
        $usuario->save();

        return redirect()->route('admin.secretarias.index')
            ->with('mensaje', 'Registro actualizado')
            ->with('icono', 'success');
    }

    
      //Remove the specified resource from storage.
     
    public function confirmDelete($id){

        $secretaria = Secretaria::with('user')->findOrFail($id);
        return view('admin.secretarias.delete', compact('secretaria'));
      
    }



    public function destroy($id)
    {
        $secretaria = Secretaria::find($id);

        //Eliminar al usuario asociado
        $user = $secretaria->user;
        $user->delete();

        //Eliminar a la secretaria
        $secretaria->delete();

        return redirect()->route('admin.secretarias.index')
            ->with('mensaje', 'Registro eliminado')
            ->with('icono', 'success');
    }

    
}
