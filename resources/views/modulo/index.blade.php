@extends('layouts.main', ['activePage' => 'modulos', 'titlePage' => 'Módulos'])
@section('content')
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header card-header-primary">
                    <h4 class="card-title">Módulos</h4>
                    <p class="card-category">Módulos registrados</p>
                  </div>
                  <div class="card-body">
                    @if (session('success'))
                    <div class="alert alert-success" role="success">
                      {{ session('success') }}
                    </div>
                    @endif
                    <div class="row">
                      <div class="col-12 text-right">
                        @can('modulos_create')
                        <a href="{{ route('modulo.create') }}" class="btn btn-sm btn-facebook">Añadir módulo</a>
                        @endcan
                      </div>
                    </div>
                    <div class="table-responsive">
                      <table class="table">
                        <thead class="text-primary">
                          <th>ID</th>
                          <th>Nombre</th>
                          <th>Descripción</th>
                          <th class="text-right">Acciones</th>
                        </thead>
                        <tbody>
                          @foreach ($modulo as $modulos)
                          <tr>
                              <td>{{$modulos->id}}</td>
                              <td>{{$modulos->nombre}}</td>
                              <td>{{$modulos->descripcion}}</td>
                              <td class="td-actions text-right">
                                @can('modulos_edit')
                                <a href="{{ route('modulo.edit', $modulos->id) }}" class="btn btn-success"><i class="material-icons">edit</i></a>
                                @endcan
                                @can('modulos_destroy')
                                <form action="{{ route('modulo.destroy', $modulos->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Seguro?')">
                                  @csrf
                                  @method('DELETE')
                                      <button class="btn btn-danger" type="submit" rel="tooltip">
                                      <i class="material-icons">close</i>
                                      </button>
                                  </form>
                                  @endcan
                              </td>
                            </tr> 
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="card-footer mr-auto">
                    {{ $modulo->links() }}
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection
