@extends('layouts.main', ['activePage' => 'tipos', 'titlePage' => 'Tipo de indicador'])

@section('content')
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title">Tipos de indicadores</h4>
            <p class="card-category">Tipos de indicadores registrados</p>
          </div>
          <div class="card-body">
            @if (session('success'))
            <div class="alert alert-success" role="success">
              {{ session('success') }}
            </div>
            @endif
            <div class="row">
              <div class="col-12 text-right">
                
                <a href="{{ route('tipo.create') }}" class="btn btn-sm btn-facebook">Añadir nuevo tipo</a>
               
              </div>
            </div>
            <div class="table-responsive">
              <table class="table ">
                <thead class="text-primary">
                  <th> ID </th>
                  <th> Nombre </th>
                  <th class="text-right"> Acciones </th>
                </thead>
                <tbody>
                  @forelse ($tipos as $tipo)
                  <tr>
                    <td>{{ $tipo->id }}</td>
                    <td>{{ $tipo->nombre }}</td>
                    <td class="td-actions text-right">
                      <a href="{{ route('tipo.edit', $tipo->id) }}" class="btn btn-success"> <i class="material-icons">edit</i> </a>
                        <form action="{{ route('tipo.destroy', $tipo->id) }}" method="post"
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
            {{ $tipos->links() }}
          </div>
          <!--End footer-->
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
