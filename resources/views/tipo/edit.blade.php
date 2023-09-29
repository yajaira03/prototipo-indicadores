@extends('layouts.main', ['activePage' => 'tipos', 'titlePage' => 'Tipo de indicador'])
@section('content')
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <form method="POST" action="{{ route('tipo.update', $tipo->id) }}" class="form-horizontal">
          @csrf
          @method('PUT')
          <div class="card">
            <div class="card-header card-header-primary">
              <h4 class="card-title">Editar tipo de indicador</h4>
              <p class="card-category">Editar indicador</p>
            </div>            
            <div class="card-body">
              <div class="row">
                <label for="nombre" class="col-sm-2 col-form-label">Nombre del tipo</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" name="nombre" value="{{ old('nombre', $tipo->nombre) }}" autocomplete="off" autofocus>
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