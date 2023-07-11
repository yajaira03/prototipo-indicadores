@extends('adminlte::page')

@section('title', 'MAXXNET')

@section('content_header')
    <h1>Crear nuevo permiso</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            {!! Form::open(['route' => 'admin.permiso.store'])!!}
                <div class="form-group">
                    {!! Form::label('descripcion', 'descripcion') !!}
                    {!! Form::text('description', null, ['class' => 'form-control', 'placeholder' => 'Ingrese  la descripción']) !!}

                    @error('description')
                      <span class="text-danger">{{$message}}</span>  
                    @enderror
                </div>

                {!! Form::submit('Crear permiso', ['class'=> 'btn btn-primary']) !!}

            {!! Form:: close() !!}
        </div>
    </div>
@stop