@extends('layouts.admin')
@section('content')
<div class="row">
    <h1>Lista de pacientes</h1>
</div>

<hr>

<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Paciente registrados</h3>

                <div class="card-tools">
                    <a href="{{url('admin/pacientes/create')}}" class="btn btn-primary">
                        Registrar nuevo
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <table id="example1" class="table table-striped table-bordered table-hover table-sm responsive nowrap w-100">
                    <thead style="background-color: #c0c0c0">
                        <tr>
                            <th style="text-align: center"><b>Nro</b></th>
                            <th style="text-align: center"><b>Nombres y apellidos</b></th>
                            <th style="text-align: center"><b>CC</b></th>
                            <th style="text-align: center"><b>Nro de seguro</b></th>
                            <th style="text-align: center"><b>Fecha de nacimiento</b></th>
                            <th style="text-align: center"><b>Genero</b></th>
                            <th style="text-align: center"><b>Celular</b></th>
                            <th><b>Email</b></th>
                            <th style="text-align: center"><b>Dirección</b></th>
                            <th style="text-align: center"><b>Acciones</b></th> 
                        </tr>
                    </thead>
                    <tbody>
                        <?php $contador = 1; ?>
                        @foreach($pacientes as $paciente)
                            <tr> 
                                <td style="text-align: center">{{$contador++}}</td>
                                <td>{{$paciente->Nombre}} {{$paciente->Apellidos}}</td>
                                <td>{{$paciente->CC}}</td>
                                <td>{{$paciente->Nro_seguro}}</td>
                                <td>{{$paciente->Fecha_Nacimiento}}</td>
                                <td>{{$paciente->Genero}}</td>
                                <td>{{$paciente->Celular}}</td>
                                <td>{{$paciente->Correo}}</td>
                                <td>{{$paciente->Direccion}}</td>                 
                                <td style="text-align: center">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <a href="{{url('admin/pacientes/'.$paciente->id)}}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                                        <a href="{{url('admin/pacientes/'.$paciente->id.'/edit')}}" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></a>
                                        <a href="{{url('admin/pacientes/'.$paciente->id.'/confirm-delete')}}" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <script>
                    $(function () {
                        $("#example1").DataTable({
                            "pageLength": 10,
                            "language": {
                                "emptyTable": "No hay información",
                                "info": "Mostrando _START_ a _END_ de _TOTAL_ Pacientes",
                                "infoEmpty": "Mostrando 0 a 0 de 0 Pacientes",
                                "infoFiltered": "(Filtrado de _MAX_ total Pacientes)",
                                "infoPostFix": "",
                                "thousands": ",",
                                "lengthMenu": "Mostrar _MENU_ Pacientes",
                                "loadingRecords": "Cargando...",
                                "processing": "Procesando...",
                                "search": "Buscador:",
                                "zeroRecords": "Sin resultados encontrados",
                                "paginate": {
                                    "first": "Primero",
                                    "last": "Ultimo",
                                    "next": "Siguiente",
                                    "previous": "Anterior"
                                }
                            },
                            "responsive": true, 
                            "lengthChange": true, 
                            "autoWidth": false,
                            // 👇 CORRECCIÓN 2: Forzamos a que la última columna (Acciones) se oculte siempre dentro del (+)
                            "columnDefs": [
                                {
                                    "targets": -1, // Apunta a la última columna de la derecha
                                    "className": 'none' // Obliga a meterla directamente en el menú desplegable del '+'
                                }
                            ],
                            buttons: [{
                                extend: 'collection',
                                text: 'Reportes',
                                orientation: 'landscape',
                                buttons: [
                                    { text: 'Copiar', extend: 'copy' }, 
                                    { extend: 'pdf' },
                                    { extend: 'csv' },
                                    { extend: 'excel' },
                                    { text: 'Imprimir', extend: 'print' }
                                ]
                            },
                            {
                                extend: 'colvis',
                                text: 'Visor de columnas',
                                collectionLayout: 'fixed three-column'
                            }],
                        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
                    });
                </script>
            </div>
        </div>
    </div>
</div>
@endsection