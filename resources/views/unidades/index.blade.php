@extends('layouts.main', ['activePage' => 'unidades', 'titlePage' => 'Unidades'])

@section('content')
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title">Unidades</h4>
            <p class="card-category">Divisiones y subdivisiones de la empresa</p>
          </div>
          <div class="card-body">
            @if (session('success'))
            <div class="alert alert-success" role="success">
              {{ session('success') }}
            </div>
            @endif
            <div class="row">
              <div class="col-12 text-right">
                <a href="{{ route('unidades.create') }}" class="btn btn-sm btn-facebook">Crear nueva unidad</a>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table ">
                <thead class="text-primary">
                  <th> ID </th>
                  <th> Nombre </th>
                  <th> Descripción </th>
                  <th> Unidad padre </th>
                  <th class="text-right"> Acciones </th>
                </thead>
                <tbody>
                  @forelse ($unidades as $unidad)
                  <tr>
                    <td>{{ $unidad->id }}</td>
                    <td>{{ $unidad->nombre }}</td>
                    <td>{{ $unidad->descripcion }}</td>
                    <td>{{ $unidad->parent()->first()?->nombre }}</td>
                    <td class="td-actions text-right">
                      <a href="{{ route('unidades.edit', $unidad->id) }}" class="btn btn-success"> <i class="material-icons">edit</i> </a>
                        <form action="{{ route('unidades.destroy', $unidad->id) }}" method="post"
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
            {{ $unidades->links() }}
          </div>
          <!--End footer-->
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
