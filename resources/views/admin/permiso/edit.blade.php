@extends('adminlte::page')

@section('title', 'MAXXNET')

@section('content_header')
    <h1>Editar permiso</h1>
@stop
@section('content')
    <div class="card">
        <div class="card-body">
            {!! Form::model($permiso, ['route' => ['admin.permiso.update', $permiso], 'method' => 'PUT' ])!!}
                <div class="form-group">
                    {!! Form::label('Descripcion', 'Descripcion') !!}
                    {!! Form::text('Descripcion', null, ['class' => 'form-control', 'placeholder' => 'Ingrese la descripción']) !!}

                    @error('Descripcion')
                      <span class="text-danger">{{$message}}</span>  
                    @enderror
                </div>

                {!! Form::submit('Actualizar permiso', ['class'=> 'btn btn-primary']) !!}

            {!! Form:: close() !!}
        </div>
    </div>
@stop