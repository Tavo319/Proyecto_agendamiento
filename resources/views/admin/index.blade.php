@extends('layouts.admin')
@section('content')
  <div class="row">
    <h1>Panel principal</h1>
  </div>

  <div class="row">
        
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
              <h3>{{$total_usuarios}}</h3>
              <p>Usuarios</p>
            </div>
            <div class="icon">
              <i class="ion fas bi bi-file-earmark-person"></i>
            </div>
            <a href="{{url('admin/usuarios')}}" class="small-box-footer">Mas información <i class="bi bi-file-earmark-person"></i></a>
        </div>
    </div>
        
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
          <div class="inner">
            <h3>{{$total_secretarias}}</h3>
            <p>Secretarias</p>
          </div>
          <div class="icon">
            <i class="ion fas bi bi-file-earmark-person"></i>
          </div>
          <a href="{{url('admin/secretarias')}}" class="small-box-footer">Mas información <i class="bi bi-file-earmark-person"></i></a>
        </div>
    </div>
      
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>{{$total_pacientes}}</h3>
            <p>Pacientes</p>
          </div>
          <div class="icon">
            <i class="ion fas bi bi-file-earmark-person"></i>
          </div>
          <a href="{{url('admin/pacientes')}}" class="small-box-footer">Mas información <i class="bi bi-file-earmark-person"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>{{$total_consultorios}}</h3>
            <p>Consultorios</p>
          </div>
          <div class="icon">
            <i class="ion fas bi bi-building-fill-add"></i>
          </div>
          <a href="{{url('admin/consultorios')}}" class="small-box-footer">Mas información <i class="bi bi-file-earmark-person"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
          <div class="inner">
            <h3>{{$total_doctores}}</h3>
            <p>Doctores</p>
          </div>
          <div class="icon">
            <i class="ion fas bi bi-person-lines-fill"></i>  
          </div>
          <a href="{{url('admin/doctores')}}" class="small-box-footer">Mas información <i class="bi bi-file-earmark-person"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-secundary">
          <div class="inner">
            <h3>{{$total_horarios}}</h3>
            <p>Horarios</p>
          </div>
          <div class="icon">
            <i class="ion fas bi bi-calendar3"></i>  
          </div>
          <a href="{{url('admin/horarios')}}" class="small-box-footer">Mas información <i class="bi bi-calendar2-week"></i></a>
        </div>
    </div>

  </div> @endsection