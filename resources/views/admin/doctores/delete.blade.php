@extends('layouts.admin')
@section('content')
  <div class="row">
    <h1>Doctor: {{$doctor->nombres}} {{$doctor->apellidos}}</h1>

  </div>

  <hr>

  <div class="row">
    <div class="col-md-12">
            <div class="card card-outline card-danger">
              <div class="card-header">
                <h3 class="card-title">¿Estás seguro de eliminar este registro?</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
               
              <div class="card-body">
                   <form action="{{url('/admin/doctores',$doctor->id)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Nombres</label>
                                    <p>{{$doctor->nombres}}</p>
                                    
                                </div>
                        
                            </div>
                        
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Apellidos</label><b>*</b>
                                    <p>{{$doctor->apellidos}}</p>
                                </div>
                        
                            </div>
                        
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Telefono</label><b>*</b>
                                    <p>{{$doctor->telefono}}</p>
                                </div>
                        
                            </div>
                        
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Licencia_medica</label><b>*</b>
                                    <p>{{$doctor->licencia_medica}}</p>
                                </div>
                        
                            </div>
                        </div>
                       
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Especialidad</label><b>*</b>
                                    <p>{{$doctor->especialidad}}</p>
                                </div>
                        
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Email</label><b>*</b>
                                    <p>{{$doctor->user->email}}</p>
                                </div>
                        
                            </div>
                         
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form group">
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                    <a href="{{url('admin/doctores')}}" class="btn btn-primary">Atrás</a>
                                
                                </div>
                            </div>
                        </div>
                   </form>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        
    </div>
  </div>

@endsection