@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1>Registro de un nuevo horario</h1>
        </div>
    </div>

    <hr>

    <div class="row align-items-start">
        
        <div class="col-md-3 col-sm-12 mb-4">
            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Llene los datos</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <form action="{{ url('/admin/horarios/create') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="consultorio_id" class="font-weight-bold">Consultorio *</label>
                            <select name="consultorio_id" id="consultorio_id" class="form-control" required>
                                @foreach($consultorios as $consultorio)                                    
                                    <option value="{{ $consultorio->id }}">{{ $consultorio->nombre . " - " . $consultorio->ubicacion }}</option>                                        
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="doctor_id" class="font-weight-bold">Doctor *</label>
                            <select name="doctor_id" id="doctor_id" class="form-control" required>
                                @foreach($doctores as $doctore)                                    
                                    <option value="{{ $doctore->id }}">{{ $doctore->nombres . " " . $doctore->apellidos . " - " . $doctore->especialidad }}</option>                                        
                                @endforeach
                            </select>
                        </div>                        
                        
                        <div class="form-group mb-3">
                            <label for="dia" class="font-weight-bold">Día *</label>
                            <select name="dia" id="dia" class="form-control" required>
                                <option value="LUNES">LUNES</option>
                                <option value="MARTES">MARTES</option>
                                <option value="MIERCOLES">MIERCOLES</option>
                                <option value="JUEVES">JUEVES</option>
                                <option value="VIERNES">VIERNES</option>
                                <option value="SABADO">SABADO</option>
                                <option value="DOMINGO">DOMINGO</option>
                            </select>
                            @error('dia')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>
                    
                        <div class="form-group mb-3">
                            <label for="hora_inicio" class="font-weight-bold">Hora inicio *</label>
                            <input type="time" value="{{ old('hora_inicio') }}" name="hora_inicio" id="hora_inicio" class="form-control" required>
                            @error('hora_inicio')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>
                    
                        <div class="form-group mb-4">
                            <label for="hora_fin" class="font-weight-bold">Hora fin *</label>
                            <input type="time" value="{{ old('hora_fin') }}" name="hora_fin" id="hora_fin" class="form-control" required>
                            @error('hora_fin')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>                        
                                                                                
                        <hr>
                        
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary px-4">Registrar</button>
                            <a href="{{ url('admin/horarios') }}" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-9 col-sm-12">
            <div class="card card-outline card-secondary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Matriz de Horarios Asignados</h3>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table style="font-size:13px; min-width: 700px;" class="table table-striped table-hover table-bordered m-0">
                        <thead class="thead-light text-center">
                            <tr>
                                <th style="width: 15%;">Hora</th>
                                <th>Lunes</th>
                                <th>Martes</th>
                                <th>Miercoles</th>
                                <th>Jueves</th>
                                <th>Viernes</th>
                                <th>Sábado</th>
                                <th>Domingo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $horas = [
                                '08:00:00 - 09:00:00', '09:00:00 - 10:00:00', '10:00:00 - 11:00:00',
                                '11:00:00 - 12:00:00', '12:00:00 - 13:00:00', '13:00:00 - 14:00:00',
                                '14:00:00 - 15:00:00', '15:00:00 - 16:00:00', '16:00:00 - 17:00:00',
                                '17:00:00 - 18:00:00', '18:00:00 - 19:00:00', '19:00:00 - 20:00:00'
                            ];
                            $diasSemana = ['LUNES', 'MARTES', 'MIERCOLES', 'JUEVES', 'VIERNES', 'SABADO', 'DOMINGO'];
                            @endphp
                            
                            @foreach($horas as $hora)
                                @php
                                    list($hora_inicio, $hora_fin) = explode(' - ', $hora);
                                @endphp
                                
                                <tr>
                                    <td class="text-nowrap font-weight-bold text-center bg-light align-middle">{{ $hora }}</td>
                                    @foreach($diasSemana as $dia)
                                        <td class="align-middle text-center small">
                                            @foreach($horarios as $horario)
                                                @if(strtoupper($horario->dia) == $dia &&
                                                   $hora_inicio >= $horario->hora_inicio &&
                                                   $hora_fin <= $horario->hora_fin)
                                                    
                                                    <div class="mb-2 p-1 bg-white rounded border border-secondary shadow-sm text-center">
                                                        <span class="font-weight-bold text-dark d-block">
                                                            {{ $horario->doctor->nombres }} {{ $horario->doctor->apellidos }}
                                                        </span>
                                                        <span class="badge badge-info font-weight-normal px-2 py-1 mt-1">
                                                            {{ $horario->consultorio->nombre ?? 'Sin consultorio' }}
                                                        </span>
                                                    </div>

                                                @endif
                                            @endforeach
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection