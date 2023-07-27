@extends('adminlte::page')

@section('title', 'MAXXNET')

@section('content_header')
    <h1>Lista de permisos</h1>
@stop
@section('content')
   <div class="card">
    <div class="card-header">
        <a class="btn btn-secondary" href="{{route('admin.permiso.create')}}">Agregar permisos</a>
    </div>
    <br />
  
     <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>id</th>
                    <th>Descripcion</th>
                    <th>Acciones</th>
                    <th colspan="2"></th>
                </tr>
            </thead>

            <tbody>
                @foreach ($permiso as $permisos)
                <tr>
                    <td>{{ $permisos->id }}</td>
                    <td>{{ $permisos->description }}</td>
                    <td width="10px">
                        <a class="btn btn-primary btn-sm" href="{{route('admin.permiso.edit', $permisos->id)}}">Editar</a>
                      </td>
                      <td width="10px">
                        <form action="{{route('admin.permiso.destroy', $permisos->id)}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                      </td>
                    </td>
                </tr>    
              @endforeach
            </tbody>
        </table>
     </div>
   </div>
@stop
