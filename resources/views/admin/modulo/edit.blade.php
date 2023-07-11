@extends('adminlte::page')

@section('title', 'MAXXNET')

@section('content_header')
    <h1>Editar módulo</h1>
@stop
@section('content')
    <div class="card">
        <div class="card-body">
            {!! Form::model($modulo, ['route' => ['admin.modulo.update', $modulo], 'method' => 'PUT' ])!!}
                <div class="form-group">
                    {!! Form::label('Nombre', 'Nombre') !!}
                    {!! Form::text('Nombre', null, ['class' => 'form-control', 'placeholder' => 'Ingrese el nombre del módulo']) !!}

                    @error('Nombre')
                      <span class="text-danger">{{$message}}</span>  
                    @enderror
                </div>

                <div class="form-group">
                    {!! Form::label('Descripcion', 'Descripcion') !!}
                    {!! Form::text('Descripcion', null, ['class' => 'form-control', 'placeholder' => 'Ingrese la descripción del módulo']) !!}

                    @error('Descripcion')
                      <span class="text-danger">{{$message}}</span>  
                    @enderror
                </div>

                {!! Form::submit('Actualizar módulo', ['class'=> 'btn btn-primary']) !!}

            {!! Form:: close() !!}
        </div>
    </div>
@stop
