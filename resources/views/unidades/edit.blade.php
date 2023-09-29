@extends('layouts.main', ['activePage' => 'unidades', 'titlePage' => 'Unidad'])
@section('content')
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <form method="POST" action="{{ route('unidades.update', $unidad->id) }}" class="form-horizontal">
          @csrf
          @method('PUT')
          <div class="card">
            <div class="card-header card-header-primary">
              <h4 class="card-title">Editar unidad</h4>
            </div>            
            <div class="card-body">
              <div class="row">
                <label for="nombre" class="col-sm-2 col-form-label">Nombre</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" name="nombre" 
                  value="{{ old('nombre', $unidad->nombre) }}" autocomplete="off" autofocus>
                </div>
              </div>
              <div class="row">
                <label for="descripcion" class="col-sm-2 col-form-label">Descripcion</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" name="descripcion" 
                  value="{{ old('descripcion', $unidad->descripcion) }}" autocomplete="off" autofocus>
                </div>
              </div>
              <div class="row">
                <label for="parent_id" class="col-sm-2 col-form-label">Unidad dependiente</label>
                <div class="col-sm-7">
                  <select name="parent_id" class="form-control">
                    <option value="0">Ninguna</option>
                    @foreach($unidades as $child)
                      <option value="{{ $child->id }}" @if($child->id == $unidad->parent_id) selected @endif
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