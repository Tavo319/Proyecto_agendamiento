@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12">
                <h1 class="m-0">Actualización del consultorio: {{$consultorio->nombre}}</h1>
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
                        <h3 class="card-title">Complete los datos del consultorio</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ url('/admin/consultorios/'.$consultorio->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            {{-- Fila 1: Datos Personales --}}
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="name">Nombre del consultorio</label><b>*</b>
                                        <input type="text" value="{{$consultorio->nombre}}" name="nombre" class="form-control" required>
                                        @error('nombre')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="apellidos">Ubicación</label><b>*</b>
                                        <input type="text" value="{{ $consultorio->ubicacion}}" name="ubicacion" class="form-control" required>
                                        @error('ubicacion')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="CC">Capacidad</label><b>*</b>
                                        <input type="text" value="{{ $consultorio->capacidad }}" name="capacidad" class="form-control" required>
                                        @error('capacidad')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Nro_seguro">Telefono</label><b>*</b>
                                        <input type="text" value="{{ $consultorio->telefono }}" name="telefono" class="form-control" required>
                                        @error('telefono')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Fila 2: Contacto y Fecha --}}
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="Fecha_Nacimiento">Especialidad</label><b>*</b>
                                        <input type="text" value="{{ $consultorio->especialidad }}" name="especialidad" class="form-control" required>
                                        @error('especialidad')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="estado">Estado</label>
                                        <select name="estado" class="form-control">
                                            @if($consultorio->estado=='ACTIVO')
                                                <option value="ACTIVO">ACTIVO</option>
                                                <option value="INACTIVO">INACTIVO</option>
                                            @else
                                                <option value="INACTIVO">INACTIVO</option>
                                                <option value="ACTIVO">ACTIVO</option>
                                            @endif
                                            
                                        </select>
                                    </div>
                                </div>
                            </div>   
                                
                            <hr>

                            <div class="row">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">Actualizar</button>
                                    <a href="{{ url('admin/consultorios') }}" class="btn btn-secondary">Cancelar</a>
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