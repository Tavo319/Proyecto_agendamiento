@extends('layouts.admin')
@section('content')
  <div class="row">
    <h1>Secretarias: {{$secretaria->Nombres}} {{$secretaria->Apellidos}}</h1>

  </div>

  <hr>

  <div class="row">
    <div class="col-md-12">
            <div class="card card-outline card-primary">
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
                  
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Nombres</label>
                                    <p>{{$secretaria->Nombres}}</p>
                                    
                                </div>
                        
                            </div>
                        
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Apellidos</label>
                                    <p>{{$secretaria->Apellidos}}</p>
                                    
                                </div>
                        
                            </div>
                        
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">CC</label>
                                    <p>{{$secretaria->CC}}</p>
                                    
                                </div>
                        
                            </div>
                        
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Celular</label>
                                    <p>{{$secretaria->Celular}}</p>
                                    
                                </div>
                        
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Fecha de nacimiento</label>
                                    <p>{{$secretaria->Fecha_Nacimiento}}</p>
                                    
                                </div>
                        
                            </div>
                            <div class="col-md-9">
                                <div class="form group">
                                    <label for="">Dirección</label><b>*</b>
                                    <p>{{$secretaria->Dirección}}</p>
                                    
                                </div>
                        
                            </div>
                        </div>
                       
                       
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form group">
                                    
                                    <a href="{{url('admin/secretarias')}}" class="btn btn-primary">Atras</a>
                                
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