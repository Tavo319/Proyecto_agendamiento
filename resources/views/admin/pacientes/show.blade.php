@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12">
                <h1 class="m-0">Lista de registro</h1>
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
                        
                            
                            {{-- Fila 1: Datos Personales --}}
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="name">Nombre</label>
                                        <p>{{$paciente->Nombre}}</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="apellidos">Apellidos</label>
                                        <p>{{$paciente->Apellidos}}</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="CC">CC</label><b>*</b>
                                        <p>{{$paciente->CC}}</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Nro_seguro">Nro_seguro</label><b>*</b>
                                        <p>{{$paciente->Nro_seguro}}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Fila 2: Contacto y Fecha --}}
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Fecha_Nacimiento">Fecha de nacimiento</label><b>*</b>
                                        <p>{{$paciente->Fecha_Nacimiento}}</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="genero">Género</label>
                                        <p>@if($paciente->Genero == 'M') MASCULINO @ELSE FEMENINO @endif</p>
                                    </div>

                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Celular">Celular</label><b>*</b>
                                        <p>{{$paciente->Celular}}</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Correo">Email</label><b>*</b>
                                        <p>{{$paciente->Correo}}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Fila 3: Ubicación y Salud --}}
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="Direccion">Dirección</label><b>*</b>
                                        <p>{{$paciente->Direccion}}</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="grupo_sanguineo">Grupo sanguíneo</label>
                                        <p>{{$paciente->Grupo_sanguineo}}</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Alergias">Alergias</label><b>*</b>
                                        <p>{{$paciente->Alergias}}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Fila 4: Emergencias y Seguridad --}}
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Contacto_emergencia_1">Contacto Emergencia 1</label><b>*</b>
                                        <p>{{$paciente->Contacto_emergencia_1}}</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="Contacto_emergencia_2">Contacto Emergencia 2</label><b>*</b>
                                        <p>{{$paciente->Contacto_emergencia_2}}</p>
                                    </div>
                                </div>
                                
                                
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="Descripcion">Descripción adicional</label><b>*</b>
                                        <p>{{$paciente->Observaciones}}</p>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-12">
                                    
                                    <a href="{{ url('admin/pacientes') }}" class="btn btn-primary">Atras</a>
                                </div>
                            </div>
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection