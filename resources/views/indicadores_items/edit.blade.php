@extends('layouts.main', ['activePage' => 'indicadores_items', 'titlePage' => 'Unidad'])
@section('content')
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <form method="POST" action="{{ route('indicadores_items.update', $indicador_item->id) }}" class="form-horizontal">
          @csrf
          @method('PUT')
          <div class="card">
            <div class="card-header card-header-primary">
              <h4 class="card-title">Editar indicador</h4>
            </div>            
            <div class="card-body">
              <div class="row">
                <label for="fecha" class="col-sm-2 col-form-label">Fecha</label>
                <div class="col-sm-7">
                  <input type="date" class="form-control" name="fecha" 
                  value="{{ old('fecha', $indicador_item->fecha) }}" autocomplete="off" autofocus>
                </div>
              </div>
              <div class="row">
                <label for="descripcion" class="col-sm-2 col-form-label">Descripcion</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" name="descripcion" 
                  value="{{ old('descripcion', $indicador_item->descripcion) }}" autocomplete="off" autofocus>
                </div>
              </div>
              <div class="row">
                <label for="valor" class="col-sm-2 col-form-label">Valor</label>
                <div class="col-sm-7">
                  <input type="number" class="form-control" name="valor" 
                  value="{{ old('valor', $indicador_item->valor) }}"autocomplete="off" autofocus>
                </div>
              </div>
              <div class="row">
                <label for="indicador_id" class="col-sm-2 col-form-label">Indicador</label>
                <div class="col-sm-7">
                  <select name="indicador_id" class="form-control" required>
                    <option value="0">Seleccionar indicador... </option>
                    @foreach($indicadores as $child)
                      <option value="{{ $child->id }}"
                        @if($child->id == $indicador_item->indicador_id) selected @endif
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