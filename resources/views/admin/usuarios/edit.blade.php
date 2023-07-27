@extends('adminlte::page')

@section('title', 'MAXXNET')

@section('content_header')
    <h1>Lista de usuarios</h1>
@stop
@section('content')
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Editar usuarios</h2>
        </div>
        <div class="pull-right">
            <a class="btn btn-primary" href="{{ route('admin.usuarios.index') }}">Regresar</a>
        </div>
    </div>
</div>
<form action="{{ route('admin.usuarios.update',$usuarios->id) }}" method="POST">
    @csrf
    @method('PUT')
        <div class="row">
        <div class="col-xs-8 col-md-8" style="margin: 0 auto; float: none;">
            <div class="form-group">
                <strong>Nombre</strong>
                <input type="text" name="Nombre" class="form-control" value="{{ $usuarios->Nombre }}">
            </div>
        </div>
        <div class="col-xs-8 col-md-8" style="margin: 0 auto; float: none;">
            <div class="form-group">
                <strong>Apellido</strong>
                <input type="text" name="Apellido" class="form-control" value="{{ $usuarios->Apellido }}">
            </div>
        </div>
        <div class="col-xs-8 col-md-8" style="margin: 0 auto; float: none;">
            <div class="form-group">
                <strong>Tipo_identificacion</strong>
                <input type="text" name="Tipo_identificacion" class="form-control" value="{{ $usuarios->Tipo_identificacion}}">
            </div>
        </div>
        <div class="col-xs-8 col-md-8" style="margin: 0 auto; float: none;">
            <div class="form-group">
                <strong>Numero_identificacion</strong>
                <input type="text" name="Numero_identificacion" class="form-control" value="{{ $usuarios->Apellido }}">
            </div>
        </div>
        <div class="col-xs-8 col-md-8" style="margin: 0 auto; float: none;">
            <div class="form-group">
                <strong>Cargo</strong>
                <input type="text" name="Cargo" class="form-control" value="{{ $usuarios->Cargo }}">
            </div>
        </div>
        <div class="col-xs-8 col-md-8" style="margin: 0 auto; float: none;">
            <div class="form-group">
                <strong>Direccion</strong>
                <input type="text" name="Direccion" class="form-control" value="{{ $usuarios->Direccion }}">
            </div>
        </div>
        <div class="col-xs-8 col-md-8" style="margin: 0 auto; float: none;">
            <div class="form-group">
                <strong>Email</strong>
                <input type="text" name="Email" class="form-control" value="{{ $usuarios->Email}}">
            </div>
        </div>
        <div class="col-xs-8 col-md-8" style="margin: 0 auto; float: none;">
            <div class="form-group">
                <strong>Telefono</strong>
                <input type="text" name="Telefono" class="form-control" value="{{ $usuarios->Telefono }}">
            </div>
        </div>
        </div>
        <div class="col-xs-12 col-md-12 text-center">
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div> 
  </div>
</form>    
@endsection