@extends('layouts.main', ['activePage' => 'modulos', 'titlePage' => 'Nuevo módulo'])
@section('content')
<div class="content">
<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <form action="{{ route('modulo.store')}}" method="POST" class="form-horizontal">
        @csrf
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title">Módulo</h4>
            <p class="card-category">Ingresar datos</p>
          </div>
          <div class="card-body">
            <div class="row">
              <label for="nombre" class="col-sm-2 col-form-label">Nombre</label>
              <div class="col-sm-7">
                <input type="text" class="form-control" name="nombre" placeholder="Ingrese el nombre" value="{{ old('nombre') }}" autofocus>
                  @if ($errors->has('nombre'))
                    <span class="error text-danger" for="input-nombre">{{ $errors->first('nombre') }}</span>
                  @endif
              </div>
            </div>
            <div class="row">
              <label for="descripcion" class="col-sm-2 col-form-label">Descripción</label>
              <div class="col-sm-7">
                <input type="text" class="form-control" name="descripcion" placeholder="Ingrese la descripción" value="{{ old('descripcion') }}" autofocus>
                  @if ($errors->has('descripcion'))
                    <span class="error text-danger" for="input-descripcion">{{ $errors->first('descripcion') }}</span>
                  @endif
              </div>
            </div>
          </div>
          <!--Footer-->
          <div class="card-footer ml-auto mr-auto">
            <button type="submit" class="btn btn-primary">Guardar</button>
          </div>
          <!--End footer-->
        </div>
      </form>
    </div>
  </div>
</div>
</div>
@endsection
