@extends('layouts.main', ['activePage' => 'unidades', 'titlePage' => 'Unidad'])
@section('content')
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <form method="POST" action="{{ route('unidades.store') }}" class="form-horizontal">
          @csrf
          <div class="card">
            <div class="card-header card-header-primary">
              <h4 class="card-title">Nueva unidad</h4>
              <p class="card-category">Divisiones y subdivisiones de la empresa</p>
            </div>            
            <div class="card-body">
              <div class="row">
                <label for="nombre" class="col-sm-2 col-form-label">Nombre</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" name="nombre" autocomplete="off" autofocus>
                </div>
              </div>
              <div class="row">
                <label for="descripcion" class="col-sm-2 col-form-label">Descripcion</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" name="descripcion" autocomplete="off" autofocus>
                </div>
              </div>
              <div class="row">
                <label for="parent_id" class="col-sm-2 col-form-label">Unidad dependiente</label>
                <div class="col-sm-7">
                  <select name="parent_id" class="form-control">
                    <option value="0">Ninguna</option>
                    @foreach($unidades as $child)
                      <option value="{{ $child->id }}">{{ $child->nombre }}</option>
                    @endforeach
                  </select>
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