@extends('adminlte::page')

@section('title', 'MAXXNET')

@section('content_header')
    <h1>Crear nuevo usuario</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            {!! Form::open(['route' => 'admin.usuarios.store'])!!}
                <div class="form-group">
                    {!! Form::label('Nombre', 'Nombre') !!}
                    {!! Form::text('Nombre', null, ['class' => 'form-control', 'placeholder' => 'Ingrese elnombre']) !!}

                    @error('Nombre')
                      <span class="text-danger">{{$message}}</span>  
                    @enderror
                </div>
                <div class="form-group">
                    {!! Form::label('Apellido', 'Apellido') !!}
                    {!! Form::text('Apellido', null, ['class' => 'form-control', 'placeholder' => 'Ingrese el apellido']) !!}

                    @error('Apellido')
                      <span class="text-danger">{{$message}}</span>  
                    @enderror
                </div>
                <div class="form-group">
                    {!! Form::label('Tipo_identificacion', 'Tipo_identificacion') !!}
                    {!! Form::text('Tipo_identificacion', null, ['class' => 'form-control', 'placeholder' => 'Ingrese el tipo de identificación']) !!}

                    @error('Tipo_identificacion')
                      <span class="text-danger">{{$message}}</span>  
                    @enderror
                </div>
                <div class="form-group">
                    {!! Form::label('Numero_identificacion', 'Numero_identificacion') !!}
                    {!! Form::text('Numero_identificacion', null, ['class' => 'form-control', 'placeholder' => 'Ingrese el número de identificación']) !!}

                    @error('Numero_identificacion')
                      <span class="text-danger">{{$message}}</span>  
                    @enderror
                </div>
                <div class="form-group">
                    {!! Form::label('Cargo', 'Cargo') !!}
                    {!! Form::text('Cargo', null, ['class' => 'form-control', 'placeholder' => 'Ingrese el cargo']) !!}

                    @error('Cargo')
                      <span class="text-danger">{{$message}}</span>  
                    @enderror
                </div>
                <div class="form-group">
                    {!! Form::label('Direccion', 'Direccion') !!}
                    {!! Form::text('Direccion', null, ['class' => 'form-control', 'placeholder' => 'Ingrese la dirección']) !!}

                    @error('Direccion')
                      <span class="text-danger">{{$message}}</span>  
                    @enderror
                </div>
                <div class="form-group">
                    {!! Form::label('Email', 'Email') !!}
                    {!! Form::text('Email', null, ['class' => 'form-control', 'placeholder' => 'Ingrese el email']) !!}

                    @error('Email')
                      <span class="text-danger">{{$message}}</span>  
                    @enderror
                </div>
                <div class="form-group">
                    {!! Form::label('Telefono', 'Telefono') !!}
                    {!! Form::text('Telefono', null, ['class' => 'form-control', 'placeholder' => 'Ingrese el telefono']) !!}

                    @error('Telefono')
                      <span class="text-danger">{{$message}}</span>  
                    @enderror
                </div>

                {!! Form::submit('Crear usuario', ['class'=> 'btn btn-primary']) !!}

            {!! Form:: close() !!}
        </div>
    </div>
@stop