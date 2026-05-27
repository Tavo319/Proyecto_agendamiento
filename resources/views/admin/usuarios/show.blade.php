@extends('layouts.admin')
@section('content')
  <div class="row">
    <h1>Usuario: {{$usuario->name}}</h1>

  </div>

  <hr>

  <div class="row">
    <div class="col-md-6">
            <div class="card card-outline card-info">
              <div class="card-header">
                <h3 class="card-title">Datos registrados</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                   <form action="{{url('/admin/usuarios/create')}}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form group">
                                    <label for="">Nombre</label>
                                    <p>{{$usuario->name}}</p>
                                </div>
                        
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form group">
                                    <label for="">Email</label>
                                    <p>{{$usuario->email}}</p>
                                </div>
                        
                            </div>
                        </div>
                        
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form group">
                                    
                                    <a href="{{url('admin/usuarios')}}" class="btn btn-primary">Atras</a>
                                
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