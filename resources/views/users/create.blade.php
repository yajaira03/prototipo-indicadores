@extends('layouts.main', ['activePage' => 'users', 'titlePage' => 'Nuevo usuario'])
@section('content')
<div class="content">
<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <form action="{{ route('users.store')}}" method="POST" class="form-horizontal">
        @csrf
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title">Usuario</h4>
            <p class="card-category">Ingresar datos</p>
          </div>
          <div class="card-body">
            <div class="row">
              <label for="name" class="col-sm-2 col-form-label">Nombre</label>
              <div class="col-sm-7">
                <input type="text" class="form-control" name="name" placeholder="Ingrese su nombre" value="{{ old('name') }}" autofocus>
                  @if ($errors->has('name'))
                    <span class="error text-danger" for="input-name">{{ $errors->first('name') }}</span>
                  @endif
              </div>
            </div>
            <div class="row">
              <label for="apellido" class="col-sm-2 col-form-label">Apellido</label>
              <div class="col-sm-7">
                <input type="text" class="form-control" name="apellido" placeholder="Ingrese su apellido" value="{{ old('apellido') }}" autofocus>
                  @if ($errors->has('apellido'))
                    <span class="error text-danger" for="input-apellido">{{ $errors->first('apellido') }}</span>
                  @endif
              </div>
            </div>
            <div class="row">
              <label for="numero_identificacion" class="col-sm-2 col-form-label">Identificación</label>
              <div class="col-sm-7">
                <input type="text" class="form-control" name="numero_identificacion" placeholder="Ingrese su número de identificación" value="{{ old('numero_identificacion') }}" autofocus>
                  @if ($errors->has('numero_identificacion'))
                    <span class="error text-danger" for="input-numero_identificacion">{{ $errors->first('numero_identificacion') }}</span>
                  @endif
              </div>
            </div>
          <div class="row">
            <label for="tipo_identificacion" class="col-sm-2 col-form-label">Tipo</label>
            <div class="col-sm-7">
              <input type="text" class="form-control" name="tipo_identificacion" placeholder="Ingrese el tipo de identificación" value="{{ old('tipo_identificacion') }}" autofocus>
                @if ($errors->has('tipo_identificacion'))
                  <span class="error text-danger" for="input-tipo_identificacion">{{ $errors->first('tipo_identificacion') }}</span>
                @endif
            </div>
          </div>
            <div class="row">
              <label for="direccion" class="col-sm-2 col-form-label">Dirección</label>
              <div class="col-sm-7">
                <input type="text" class="form-control" name="direccion" placeholder="Ingrese su dirección" value="{{ old('direccion') }}" autofocus>
                  @if ($errors->has('direccion'))
                    <span class="error text-danger" for="input-direccion">{{ $errors->first('direccion') }}</span>
                  @endif
              </div>
            </div>
            <div class="row">
              <label for="telefono" class="col-sm-2 col-form-label">Teléfono</label>
              <div class="col-sm-7">
                <input type="text" class="form-control" name="telefono" placeholder="Ingrese su teléfono" value="{{ old('telefono') }}" autofocus>
                  @if ($errors->has('telefono'))
                    <span class="error text-danger" for="input-telefono">{{ $errors->first('telefono') }}</span>
                  @endif
              </div>
            </div>
            <div class="row">
              <label for="email" class="col-sm-2 col-form-label">Correo</label>
              <div class="col-sm-7">
                <input type="email" class="form-control" name="email" placeholder="Ingrese su correo" value="{{ old('email') }}">
                @if ($errors->has('email'))
                  <span class="error text-danger" for="input-email">{{ $errors->first('email') }}</span>
                @endif
              </div>
            </div>
            <div class="row">
              <label for="password" class="col-sm-2 col-form-label">Contraseña</label>
              <div class="col-sm-7">
                <input type="password" class="form-control" name="password" placeholder="Contraseña">
                @if ($errors->has('password'))
                  <span class="error text-danger" for="input-password">{{ $errors->first('password') }}</span>
                @endif
              </div>
            </div>
            <div class="row">
              <label for="roles" class="col-sm-2 col-form-label">Roles</label>
              <div class="col-sm-7">
                  <div class="form-group">
                      <div class="tab-content">
                          <div class="tab-pane active">
                              <table class="table">
                                  <tbody>
                                      @foreach ($roles as $id => $role)
                                      <tr>
                                          <td>
                                              <div class="form-check">
                                                  <label class="form-check-label">
                                                      <input class="form-check-input" type="checkbox" name="roles[]"
                                                          value="{{ $id }}"
                                                      >
                                                      <span class="form-check-sign">
                                                          <span class="check"></span>
                                                      </span>
                                                  </label>
                                              </div>
                                          </td>
                                          <td>
                                              {{ $role }}
                                          </td>
                                      </tr>
                                      @endforeach
                                  </tbody>
                              </table>
                          </div>
                      </div>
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
