@extends('layouts.main', ['activePage' => 'indicadores', 'titlePage' => 'Indicadores'])

@section('content')
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title">Indicadores</h4>
            <p class="card-category">Muestra los indicadores de todas las unidades</p>
          </div>
          <div class="card-body">
            @if (session('success'))
            <div class="alert alert-success" role="success">
              {{ session('success') }}
            </div>
            @endif
            <div class="row">
              <div class="col-12 text-right">
                @can('indicadores_create')
                <a href="{{ route('indicadores.create') }}" class="btn btn-sm btn-facebook">Crear nuevo indicador</a>
                @endcan
              </div>
            </div>
            <div class="table-responsive">
              <table class="table ">
                <thead class="text-primary">
                  <th> ID </th>
                  <th> Nombre </th>
                  <th> Descripción </th>
                  <th> Unidad </th>
                  <th> Usuario </th>
                  <th> Cuantitativo </th>
                  <th class="text-right"> Acciones </th>
                </thead>
                <tbody>
                  @forelse ($indicadores as $indicador)
                  <tr>
                    <td>{{ $indicador->id }}</td>
                    <td>{{ $indicador->nombre }}</td>
                    <td>{{ $indicador->descripcion }}</td>
                    <td><a href="{{ route('unidades.edit', $indicador->unidad_id) }}">{{ $indicador->unity()->first()?->nombre }}</a></td>
                    <td>{{ $indicador->user()->first()?->name }}</td>
                    <td>
                      @if ($indicador->contable)
                      <span class="badge badge-info">Cuantitativo</span>
                      @else
                      <span class="badge badge-dark">Cualitativo</span>
                      @endif
                    </td>
                    <td class="td-actions text-right">
                      <a href="{{ route('indicadores.edit', $indicador->id) }}" class="btn btn-success"> <i class="material-icons">edit</i> </a>
                        <form action="{{ route('indicadores.destroy', $indicador->id) }}" method="post"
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
            {{ $indicadores->links() }}
          </div>
          <!--End footer-->
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
