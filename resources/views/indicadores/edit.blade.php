@extends('layouts.main', ['activePage' => 'indicadores', 'titlePage' => 'Unidad'])
@section('content')
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <form method="POST" action="{{ route('indicadores.update', $indicador->id) }}" class="form-horizontal">
          @csrf
          @method('PUT')
          <div class="card">
            <div class="card-header card-header-primary">
              <h4 class="card-title">Editar indicador</h4>
            </div>            
            <div class="card-body">
              <div class="row">
                <label for="nombre" class="col-sm-2 col-form-label">Nombre</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" name="nombre" 
                  value="{{ old('nombre', $indicador->nombre) }}" autocomplete="off" autofocus>
                </div>
              </div>
              <div class="row">
                <label for="descripcion" class="col-sm-2 col-form-label">Descripcion</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" name="descripcion" 
                  value="{{ old('descripcion', $indicador->descripcion) }}" autocomplete="off" autofocus>
                </div>
              </div>
              <div class="row">
                <label for="descripcion" class="col-sm-2 col-form-label">Es cuantitativo?</label>
                <div class="col-sm-7">
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="form-check-input" type="checkbox" name="contable"
                        {{ $indicador->contable ? 'checked' : '' }}>
                      <span class="form-check-sign">
                        <span class="check" value=""></span>
                      </span>
                    </label>
                  </div>
                </div>
              </div>
              <div class="row">
                <label for="unidad_id" class="col-sm-2 col-form-label">Unidad</label>
                <div class="col-sm-7">
                  <select name="unidad_id" class="form-control">
                    <option value="0">Ninguna</option>
                    @foreach($unidades as $child)
                      <option value="{{ $child->id }}" @if($child->id == $indicador->unidad_id) selected @endif
                        >{{ $child->nombre }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>
            <!--Footer-->
            <div class="card-footer ml-auto mr-auto">
              <button type="submit" class="btn btn-primary">Actualizar</button>
            </div>
          <!--End footer-->
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection