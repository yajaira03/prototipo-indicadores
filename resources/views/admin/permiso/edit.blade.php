@extends('adminlte::page')

@section('title', 'MAXXNET')

@section('content_header')
    <h1>Lista de permisos</h1>
@stop
@section('content')
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Editar permisos</h2>
        </div>
        <div class="pull-right">
            <a class="btn btn-primary" href="{{ route('admin.permiso.index') }}">Regresar</a>
        </div>
    </div>
</div>
<form action="{{ route('admin.permiso.update',$permisos->id) }}" method="POST">
    @csrf
    @method('PUT')
        <div class="row">
        <div class="col-xs-8 col-md-8" style="margin: 0 auto; float: none;">
            <div class="form-group">
                <strong>Descripcion</strong>
                <input type="text" name="description" class="form-control">
            </div>
        </div>
        </div>
        <div class="col-xs-12 col-md-12 text-center">
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div> 
  </div>
</form>    
@endsection