@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12">
                <h1 class="m-0">Registro de un paciente nuevo</h1>
            </div>
        </div>
    </div>
</div>

<hr>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Complete los datos del paciente</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ url('/admin/pacientes/create') }}" method="POST">
                            @csrf
                            
                            {{-- Fila 1: Datos Personales --}}
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="name">Nombre</label><b>*</b>
                                        <input type="text" value="{{ old('name') }}" name="name" class="form-control" required>
                                        @error('name')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="apellidos">Apellidos</label><b>*</b>
                                        <input type="text" value="{{ old('apellidos') }}" name="apellidos" class="form-control" required>
                                        @error('apellidos')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="CC">CC</label><b>*</b>
                                        <input type="text" value="{{ old('CC') }}" name="CC" class="form-control" required>
                                        @error('CC')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Nro_seguro">Nro_seguro</label><b>*</b>
                                        <input type="text" value="{{ old('Nro_seguro') }}" name="Nro_seguro" class="form-control" required>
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
                                        <input type="date" value="{{ old('Fecha_Nacimiento') }}" name="Fecha_Nacimiento" class="form-control" required>
                                        @error('Fecha_Nacimiento')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="genero">Género</label>
                                        <select name="genero" class="form-control">
                                            <option value="M" {{ old('genero') == 'M' ? 'selected' : '' }}>MASCULINO</option>
                                            <option value="F" {{ old('genero') == 'F' ? 'selected' : '' }}>FEMENINO</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Celular">Celular</label><b>*</b>
                                        <input type="number" value="{{ old('Celular') }}" name="Celular" class="form-control" required>
                                        @error('Celular')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Correo">Email</label><b>*</b>
                                        <input type="email" value="{{ old('Correo') }}" name="Correo" class="form-control" required>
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
                                        <input type="text" value="{{ old('Direccion') }}" name="Direccion" class="form-control" required>
                                        @error('Direccion')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Grupo_sanguineo">Grupo sanguíneo</label>
                                            <select name="Grupo_sanguineo" class="form-control">
                                                @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $tipo)
                                                    <option value="{{ $tipo }}" {{ old('Grupo_sanguineo') == $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                                                @endforeach
                                            </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Alergias">Alergias</label><b>*</b>
                                        <input type="text" value="{{ old('Alergias') }}" name="Alergias" class="form-control" required>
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
                                        <input type="text" value="{{ old('Contacto_emergencia_1') }}" name="Contacto_emergencia_1" class="form-control" required>
                                        @error('Contacto_emergencia_1')
                                            <small style="red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Contacto_emergencia_2">Contacto Emergencia 2</label><b>*</b>
                                        <input type="text" value="{{ old('Contacto_emergencia_2') }}" name="Contacto_emergencia_2" class="form-control" required>
                                        @error('Contacto_emergencia_2')
                                            <small style="red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="password">Contraseña</label><b>*</b>
                                        <input type="password" name="password" class="form-control" required>
                                        @error('password')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="password_confirmation">Repetir contraseña</label><b>*</b>
                                        <input type="password" name="password_confirmation" class="form-control" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="Descripcion">Descripción adicional</label><b>*</b>
                                        <input type="text" value="{{ old('Descripcion') }}" name="Descripcion" class="form-control" required>
                                        @error('Descripcion')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">Registrar</button>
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