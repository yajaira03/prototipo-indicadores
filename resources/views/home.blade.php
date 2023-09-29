@extends('layouts.main', ['activePage' => 'dashboard', 'titlePage' => __('Dashboard')])

@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <!--Enter code here -->
            <div class="col-md-12">
                  <div class="card">
                    <div class="card-header card-header-info">
                      <h4 class="card-title">Resumen de Indicadores</h4>
                      <p class="card-category">Puede filtrar los indicadores por unidades o divisiones de la empresa</p>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <form method="POST" action="{{ route('home') }}" class="form-horizontal" style="width: 100%;">
                                @csrf
                                @method('GET')
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label for="unidad_id" class="col-sm-12 col-form-label m-0">Unidad</label>
                                            <select name="unidad_id" class="form-control" >
                                                <option value="">Seleccionar unidad... </option>
                                                @foreach($unidades as $child)
                                                    <option value="{{ $child->id }}"
                                                        @if (isset($data['unidad_id']) && intval($data['unidad_id']) == $child->id)
                                                            selected
                                                        @endif
                                                        >{{ $child->nombre }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="unidad_id" class="col-sm-12 col-form-label m-0">Usuario</label>
                                            <select name="user_id" class="form-control" >
                                                <option value="">Seleccionar usuario... </option>
                                                @foreach($users as $child)
                                                    <option value="{{ $child->id }}"
                                                        @if (isset($data['user_id']) && intval($data['user_id']) == $child->id)
                                                            selected
                                                        @endif
                                                        >{{ $child->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="period" class="col-sm-12 col-form-label m-0">Periodo</label>
                                            <select name="period" class="form-control">
                                                <option  value="">Seleccionar periodo</option>
                                                @foreach($periods as $key => $value)
                                                    <option value="{{ $key }}"
                                                            @if (isset($data['period']) && $data['period'] == $key)
                                                                selected
                                                        @endif
                                                    >{{ $value }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-center mt-2">
                                                <button type="submit" class="btn btn-success">Filtrar indicadores</button>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="col-md-12">
                                <h3 class="ml-2 mt-4">Resumen de indicadores</h3>
                                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                                <div class="indicadores">
                                    @foreach($indicadores as $indicador)
                                    <div class="card-chart">
                                        <h4 class="text-center">{{ $indicador->nombre }}</h4>
                                        <div class="row" style="align-items: center;">
                                            <div class="col-md-6">
                                                <p>
                                                    <strong>Usuario: </strong> {{ $indicador->user()->first()->name }} <br>
                                                    <strong>Unidad: </strong> {{ $indicador->unity()->first()->nombre }} <br>
                                                    <strong>Promedio: </strong> {{ $indicador->average() }} <br>
                                                </p>
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <a href="{{ route('indicadores.show', $indicador->id) }}" class="btn btn-info">Ver detalle</a>
                                            </div>
                                        </div>
                                        <canvas id="barChart{{$indicador->id}}" width="400" height="400"></canvas>
                                        <script>
                                            ( () => {
                                                // Sample data (replace this with your actual data)
                                                let xLabels = "{{ $indicador->getDatesAsString()}}".split(',');
                                                let yValues = "{{ $indicador->getValuesAsString()}}".split(',');

                                                // Get the canvas element
                                                let ctx = document.getElementById("barChart{{$indicador->id}}").getContext('2d');

                                                // Create the bar chart
                                                let barChart = new Chart(ctx, {
                                                    type: 'bar',
                                                    data: {
                                                        labels: xLabels,
                                                        datasets: [{
                                                            label: "{{ $indicador->nombre }}",
                                                            data: yValues,
                                                            backgroundColor: 'rgba(75, 192, 192, 0.7)', // Color for bars
                                                        }]
                                                    },
                                                });
                                            } )();

                                        </script>
                                    </div>
                                    @endforeach
                                </div>


                            </div>
                        </div> <!-- card > row -->
                    </div>
                  </div>
            </div>
        </div>
    </div>
</div>


<style>
    .card-chart {
        padding: 20px;
        border-radius: 10px;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    .indicadores {
        width: 100%;
        display: grid;
        padding: 20px;
        grid-template-columns: repeat(auto-fill, minmax(400px, 3fr));
        grid-gap: 20px;
    }
</style>
@endsection
