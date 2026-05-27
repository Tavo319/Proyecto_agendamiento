@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12">
                <h1 class="m-0">Editar paciente: {{$paciente->Nombre}} {{$paciente->Apellidos}}</h1>
            </div>
        </div>
    </div>
</div>

<hr>
  
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h3 class="card-title">Ingrese los datos a editar</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ url('/admin/pacientes',$paciente->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            {{-- Fila 1: Datos Personales --}}
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="name">Nombre</label><b>*</b>
                                        <input type="text" value="{{$paciente->Nombre }}" name="name" class="form-control" required>
                                        @error('name')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="apellidos">Apellidos</label><b>*</b>
                                        <input type="text" value="{{ $paciente->Apellidos}}" name="apellidos" class="form-control" required>
                                        @error('apellidos')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="CC">CC</label><b>*</b>
                                        <input type="text" value="{{ $paciente->CC}}" name="CC" class="form-control" required>
                                        @error('CC')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Nro_seguro">Nro_seguro</label><b>*</b>
                                        <input type="text" value="{{ $paciente->Nro_seguro }}" name="Nro_seguro" class="form-control" required>
                                        @error('Nro_seguro')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Fila 2: Contacto y Fecha --}}
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Fecha_Nacimiento">Fecha de nacimiento</label><b>*</b>
                                        <input type="date" value="{{$paciente->Fecha_Nacimiento }}" name="Fecha_Nacimiento" class="form-control" required>
                                        @error('Fecha_Nacimiento')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Género</label>
                                        <select name="genero" id="" class="form-control">
                                            @if($paciente->genero=="M")
                                                <option value="M">MASCULINO</option>
                                                <option value="F">FEMENINO</option>

                                            @else                                            
                                                <option value="F">FEMENINO</option>
                                                <option value="M">MASCULINO</option>

                                            @endif

                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Celular">Celular</label><b>*</b>
                                        <input type="text" value="{{ $paciente->Celular }}" name="Celular" class="form-control" required>
                                        @error('Celular')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Correo">Email</label><b>*</b>
                                        <input type="email" value="{{ $paciente->Correo }}" name="Correo" class="form-control" required>
                                        @error('Correo')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Fila 3: Ubicación y Salud --}}
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="Direccion">Dirección</label><b>*</b>
                                        <input type="text" value="{{ $paciente->Direccion }}" name="Direccion" class="form-control" required>
                                        @error('Direccion')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="grupo_sanguineo">Grupo sanguíneo</label>
                                        <select name="grupo_sanguineo" class="form-control">
                                            <option value="A+" @selected($paciente->Grupo_sanguineo == 'A+')>A+</option>
                                            <option value="A-" @selected($paciente->Grupo_sanguineo == 'A-')>A-</option>
                                            <option value="B+" @selected($paciente->Grupo_sanguineo == 'B+')>B+</option>
                                            <option value="B-" @selected($paciente->Grupo_sanguineo == 'B-')>B-</option>
                                            <option value="AB+" @selected($paciente->Grupo_sanguineo == 'AB+')>AB+</option>
                                            <option value="AB-" @selected($paciente->Grupo_sanguineo == 'AB-')>AB-</option>
                                            <option value="O+" @selected($paciente->Grupo_sanguineo == 'O+')>O+</option>
                                            <option value="O-" @selected($paciente->Grupo_sanguineo == 'O-')>O-</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Alergias">Alergias</label><b>*</b>
                                        <input type="text" value="{{ $paciente->Alergias }}" name="Alergias" class="form-control" required>
                                        @error('Alergias')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Fila 4: Emergencias y Seguridad --}}
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Contacto_emergencia_1">Contacto Emergencia 1</label><b>*</b>
                                        <input type="text" value="{{ $paciente->Contacto_emergencia_1 }}" name="Contacto_emergencia_1" class="form-control" required>
                                        @error('Contacto_emergencia_1')
                                            <small style="red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Contacto_emergencia_2">Contacto Emergencia 2</label><b>*</b>
                                        <input type="text" value="{{ $paciente->Contacto_emergencia_2 }}" name="Contacto_emergencia_2" class="form-control" required>
                                        @error('Contacto_emergencia_2')
                                            <small style="red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    
                                </div>
                                
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="Descripcion">Descripción adicional</label><b>*</b>
                                        <input type="text" value="{{ $paciente->Descripcion }}" name="Descripcion" class="form-control" required>
                                        @error('Descripcion')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">Actualizar</button>
                                    <a href="{{ url('admin/pacientes') }}" class="btn btn-secondary">Cancelar</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection