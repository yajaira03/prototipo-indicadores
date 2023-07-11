@extends('adminlte::page')

@section('title', 'MAXXNET')

@section('content_header')
    <h1>Lista de módulos</h1>
@stop

@section('content')
   <div class="card">
    <div class="card-header">
        <a class="btn btn-secondary" href="{{route('admin.modulo.create')}}">Agregar módulos</a>
    </div>
     <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>id</th>
                    <th>Nombre</th>
                    <th>Descripcion</th>
                    <th>Acciones</th>
                    <th colspan="2"></th>
                </tr>
            </thead>

            <tbody>
                @foreach ($modulo as $modulos)
                  <tr>
                      <td>{{$modulos->id}}</td>
                      <td>{{$modulos->Nombre}}</td>
                      <td>{{$modulos->Descripcion}}</td>
                      <td width="10px">
                        <a class="btn btn-primary btn-sm" href="{{route('admin.modulo.edit', $modulos)}}">Editar</a>
                      </td>
                           <td width="10px">
                           <form action="{{route('admin.modulo.destroy', $modulos)}}" method="POST">
                              @csrf
                              @method('DELETE')

                              <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                           </form>
                      </td>
                  </tr>
                    
                @endforeach
            </tbody>
        </table>
     </div>
   </div>
@stop
