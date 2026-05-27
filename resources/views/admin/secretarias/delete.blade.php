@extends('layouts.admin')
@section('content')
  <div class="row">
    <h1>Borrar registro: {{$secretaria->Nombres}} {{$secretaria->Apellidos}}</h1>

  </div>

  <hr>

  <div class="row">
    <div class="col-md-12">
            <div class="card card-outline card-danger">
              <div class="card-header">
                <h3 class="card-title">¿Está seguro de que desea eliminar?</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                   <form action="{{url('/admin/secretarias',$secretaria->id)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Nombres</label>
                                    <input type="text" value="{{$secretaria->Nombres}}" name="nombres" class="form-control" disabled>
                                    @error('nombres')
                                        <small style="color:red">{{$message}}</small>
                                    @enderror
                                </div>
                        
                            </div>
                        
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Apellidos</label>
                                    <input type="text" value="{{$secretaria->Apellidos}}" name="apellidos" class="form-control" disabled>
                                    @error('apellidos')
                                        <small style="color:red">{{$message}}</small>
                                    @enderror
                                </div>
                        
                            </div>
                        
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">CC</label>
                                    <input type="text" value="{{$secretaria->CC}}" name="cc" class="form-control" disabled>
                                    @error('cc')
                                        <small style="color:red">{{$message}}</small>
                                    @enderror
                                </div>
                        
                            </div>
                        
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Celular</label>
                                    <input type="text" value="{{$secretaria->Celular}}" name="celular" class="form-control" disabled>
                                    @error('celular')
                                        <small style="color:red">{{$message}}</small>
                                    @enderror
                                </div>
                        
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Fecha de nacimiento</label>
                                    <input type="date" value="{{$secretaria->Fecha_Nacimiento}}" name="fecha_nacimiento" class="form-control" disabled>
                                    @error('fecha_nacimiento')
                                        <small style="color:red">{{$message}}</small>
                                    @enderror
                                </div>
                        
                            </div>
                            <div class="col-md-9">
                                <div class="form group">
                                    <label for="">Dirección</label>
                                    <input type="address" value="{{$secretaria->Dirección}}" name="direccion" class="form-control" disabled>
                                    @error('direccion')
                                        <small style="color:red">{{$message}}</small>
                                    @enderror
                                </div>
                        
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Email</label>
                                    <input type="email" value="{{$secretaria->user->email}}" name="email" class="form-control" disabled>
                                    @error('email')
                                        <small style="color:red">{{$message}}</small>
                                    @enderror
                                </div>
                        
                            </div>
                        
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Password</label>
                                    <input type="password" value="{{old('password')}}" name="password" class="form-control" disabled>
                                    @error('password')
                                        <small style="color:red">{{$message}}</small>
                                    @enderror
                                </div>
                        
                            </div>
                        
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Repetir password</label>
                                    <input type="password" name="password_confirmation" class="form-control"disabled>
                                    @error('password_confirmation')
                                        <small style="color:red">{{$message}}</small>
                                    @enderror
                                </div>
                        
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form group">
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                    <a href="{{url('admin/secretarias')}}" class="btn btn-secundary">Cancelar</a>
                                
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