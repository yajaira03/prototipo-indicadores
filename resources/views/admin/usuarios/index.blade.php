@extends('adminlte::page')

@section('title', 'MAXXNET')

@section('content_header')
    <h1>Lista de usuarios</h1>
@stop
@section('content')
   <div class="card">
    <div class="card-header">
        <a class="btn btn-secondary" href="{{route('admin.usuarios.create')}}">Agregar usuarios</a>
    </div>
    <br />
  
     <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>id</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Tipo_identificacion</th>
                    <th>Numero_identificacion</th>
                    <th>Cargo</th>
                    <th>Direccion</th>
                    <th>Email</th>
                    <th>Telefono</th>
                    <th>Acciones</th>
                    <th colspan="2"></th>
                </tr>
            </thead>

            <tbody>
                @foreach ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->id }}</td>
                    <td>{{ $usuario->Nombre }}</td>
                    <td>{{ $usuario->Apellido }}</td>
                    <td>{{ $usuario->Numero_identificacion }}</td>
                    <td>{{ $usuario->Tipo_identificacion }}</td>
                    <td>{{ $usuario->Cargo }}</td>
                    <td>{{ $usuario->Direccion }}</td>
                    <td>{{ $usuario->Email }}</td>
                    <td>{{ $usuario->Telefono }}</td>
                    
                    <td width="10px">
                        <a class="btn btn-primary btn-sm" href="{{route('admin.usuarios.edit', $usuario->id)}}">Editar</a>
                      </td>
                      <td width="10px">
                        <form action="{{route('admin.usuarios.destroy', $usuario->id)}}" method="POST">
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
