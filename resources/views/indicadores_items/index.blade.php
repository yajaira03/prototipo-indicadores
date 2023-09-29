@extends('layouts.main', ['activePage' => 'indicadores_items', 'titlePage' => 'Indicadores'])

@section('content')
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">

        <form method="POST" action="{{ route('indicadores_items.store') }}" class="form-horizontal mb-5">
          @csrf
          <div class="card">
            <div class="card-header card-header-success">
              <h4 class="card-title">Nuevo registro de indicador</h4>
            </div>            
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="row">
                    <label for="fecha" class="col-sm-3 col-form-label">Fecha</label>
                    <div class="col-sm-7">
                      <input type="date" class="form-control" name="fecha" autocomplete="off" autofocus>
                    </div>
                  </div>
                  <div class="row">
                    <label for="descripcion" class="col-sm-3 col-form-label">Descripción</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" name="descripcion" autocomplete="off" autofocus>
                    </div>
                  </div>
                  <div class="row">
                    <label for="valor" class="col-sm-3 col-form-label">Valor</label>
                    <div class="col-sm-7">
                      <input type="number" class="form-control" name="valor" autocomplete="off" autofocus>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="row">
                    <label for="indicador_id" class="col-sm-3 col-form-label">Indicador</label>
                    <div class="col-sm-7">
                      <select name="indicador_id" class="form-control" required>
                        <option value="0">Seleccionar indicador... </option>
                        @foreach($indicadores as $child)
                          <option value="{{ $child->id }}">{{ $child->nombre }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <p class="text-center mt-2">
                    <button type="submit" class="btn btn-success">Crear nuevo indicador</button>
                  </p>
                </div>

              </div> <!-- card > row -->
            </div>
          </div>
        </form>

        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title">Registros de indicadores</h4>
            <p class="card-category">Muestra los indicadores de todas las unidades</p>
          </div>
          <div class="card-body">
            @if (session('success'))
            <div class="alert alert-success" role="success">
              {{ session('success') }}
            </div>
            @endif
            <div class="table-responsive">
              <table class="table ">
                <thead class="text-primary">
                  <th> ID </th>
                  <th> Descripción </th>
                  <th> Indicador </th>
                  <th> Fecha </th>
                  <th> Valor </th>
                  <th class="text-right"> Acciones </th>
                </thead>
                <tbody>
                  @forelse ($indicadores_items as $indicador)
                  <tr>
                    <td>{{ $indicador->id }}</td>
                    <td>{{ $indicador->descripcion }}</td>
                    <td><a href="{{ route('indicadores.edit', $indicador->indicador_id) }}">
                        {{ $indicador->indicador()->first()?->nombre }}
                      </a></td>
                    <td>{{ $indicador->fecha }}</td>
                    <td>{{ $indicador->valor }}</td>
                    <td class="td-actions text-right">
                      <a href="{{ route('indicadores_items.edit', $indicador->id) }}" class="btn btn-success">
                        <i class="material-icons">edit</i> </a>
                      <form action="{{ route('indicadores_items.destroy', $indicador->id) }}" method="post"
                        onsubmit="return confirm('Esta seguro?')" style="display: inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" rel="tooltip" class="btn btn-danger">
                          <i class="material-icons">close</i>
                        </button>
                      </form>  
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="2">Sin registros.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
          <!--Footer-->
          <div class="card-footer mr-auto">
            {{ $indicadores_items->links() }}
          </div>
          <!--End footer-->
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
