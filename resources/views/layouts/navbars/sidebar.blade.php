<div class="sidebar" data-color="purple" data-background-color="white" data-image="{{ asset('material') }}/img/sidebar-1.jpg">
  <!--
      Tip 1: You can change the color of the sidebar using: data-color="purple | azure | green | orange | danger"

      Tip 2: you can also add an image using data-image tag
  -->
  <div class="logo">
    <a href="#" class="simple-text logo-normal">
      {{ __('Maxxnet') }}
    </a>
  </div>
  <div class="sidebar-wrapper">
    <ul class="nav">
      <li class="nav-item{{ $activePage == 'dashboard' ? ' active' : '' }}">
        <a class="nav-link" href="{{ route('home') }}">
          <i class="material-icons">dashboard</i>
            <p>{{ __('Dashboard') }}</p>
        </a>
      </li>
      @can('user_index')
      <li class="nav-item{{ $activePage == 'users' ? ' active' : '' }}">
        <a class="nav-link" href="{{ route('users.index') }}">
          <i class="material-icons">person</i>
            <p>Usuarios</p>
        </a>
      </li>
       @endcan
      @can('modulos_index')
      <li class="nav-item{{ $activePage == 'modulos' ? ' active' : '' }}">
        <a class="nav-link" href="{{ route('modulo.index') }}">
          <i class="material-icons">list</i>
            <p>{{ __('Módulos') }}</p>
        </a>
      </li>
      @endcan
      @can('permission_index')
      <li class="nav-item{{ $activePage == 'permissions' ? ' active' : '' }}">
        <a class="nav-link" href="{{ route('permissions.index') }}">
          <i class="material-icons">bubble_chart</i>
          <p>{{ __('Permissions') }}</p>
        </a>
      </li>
      @endcan
      @can('role_index')
      <li class="nav-item{{ $activePage == 'roles' ? ' active' : '' }}">
        <a class="nav-link" href="{{ route('roles.index') }}">
          <i class="material-icons">groups</i>
          <p>{{ __('Roles') }}</p>
        </a>
      </li>
      @endcan
      @can('unidades_index')
      <li class="nav-item{{ $activePage == 'unidades' ? ' active' : '' }}">
        <a class="nav-link" href="{{ route('unidades.index') }}">
          <i class="material-icons">apartment</i>
          <p>{{ __('Unidades') }}</p> 
        </a>
      </li>
      @endcan
      @can('indicadores_index')
      <li class="nav-item{{ $activePage == 'indicadores' ? ' active' : '' }}">
        <a class="nav-link" href="{{ route('indicadores.index') }}">
          <i class="material-icons">description</i>
          <p>{{ __('Indicadores') }}</p> 
        </a>
      </li>
      @endcan
      @can('indicadores_items_index')
      <li class="nav-item{{ $activePage == 'indicadores_items' ? ' active' : '' }}">
        <a class="nav-link" href="{{ route('indicadores_items.index') }}">
          <i class="material-icons">speed</i>
            <p>{{ __('Registros indicadores') }}</p>
        </a>
      </li>
      @endcan
    </ul>
  </div>
</div>
