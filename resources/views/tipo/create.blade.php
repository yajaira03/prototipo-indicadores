@extends('layouts.main', ['activePage' => 'tipos', 'titlePage' => 'Tipo de indicador'])

@section('content')
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <form method="POST" action="{{ route('tipo.store') }}" class="form-horizontal">
          @csrf
          <div class="card ">
            <div class="card-header card-header-primary">
              <h4 class="card-title">Crear Tipo</h4>
              <p class="card-category">Ingresar datos del tipo de indicador</p>
            </div>
            <div class="card-body">
              <div class="row">
                <label for="name" class="col-sm-2 col-form-label">Nombre del tipo de indicador</label>
                <div class="col-sm-7">
                  <div class="form-group">
                    <input type="text" class="form-control" name="nombre" autocomplete="off" autofocus>
                  </div>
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