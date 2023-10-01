@extends('layouts.main', ['activePage' => 'dashboard', 'titlePage' => __('Dashboard')])

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <!--Enter code here -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header card-header-warning">
                            <h4 class="card-title">{{$indicador->nombre}}</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <form method="POST" action="{{ route('indicadores.show', $indicador->id) }}" class="form-horizontal" style="width: 100%;">
                                    @csrf
                                    @method('GET')
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-4">
                                            <p class="card-category">El valor total de la suma de resultados es: <b>{{ $totalVal }}</b></p>
                                            <p class="card-category">El promedio por cada usuario es: <b>{{ $promVal }}</b></p>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="period" class="col-sm-12 col-form-label m-0">Periodo</label>
                                                <select name="period" class="form-control ml-4">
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
                                            <div class="col-md-4">
                                                <p class="text-center mt-2">
                                                    <button type="submit" class="btn btn-warning">Filtrar indicador</button>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="col-md-12">
                                    <h3 class="ml-2 mt-4">Sumtoria de indicadores</h3>
                                    <div class="card-chart" style="max-width: 900px;text-align: center;margin: auto;">
                                        <h4 class="text-center">Consolidado del indicador: {{$indicador->nombre}}</h4>
                                        <p>
                                            <strong>Promedio: </strong> {{ $indicador->average() }} <br>
                                        </p>
                                        <canvas id="barChart-resume" width="900" height="500"></canvas>
                                        <script>
                                            ( () => {
                                                // Sample data (replace this with your actual data)
                                                let xLabels = "{{ $indicador->sumatoryByDates()}}".split(',');
                                                let yValues = "{{ $indicador->sumatoryByDates(true)}}".split(',');

                                                // Get the canvas element
                                                let ctx = document.getElementById("barChart-resume").getContext('2d');

                                                // Create the bar chart
                                                let barChart = new Chart(ctx, {
                                                    type: 'line',
                                                    data: {
                                                        labels: xLabels,
                                                        datasets: [{
                                                            label: "{{ $indicador->nombre }}",
                                                            data: yValues,
                                                            backgroundColor: '#DB1850', // Color for bars
                                                        }]
                                                    },
                                                });
                                            } )();

                                        </script>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <h3 class="ml-2 mt-4">Resumen de indicadores por usuario</h3>
                                    <div class="indicadores">
                                        @foreach($indicadores as $key => $ind)
                                            <div class="card-chart">
                                                <h4 class="text-center">Resultados de {{ $ind['user']->name }}</h4>
                                                <p>
                                                    <strong>Suma: </strong> {{ number_format($ind['total'], 2) }} <br>
                                                    <strong>Promedio: </strong> {{ number_format($ind['average'], 2) }} <br>
                                                </p>
                                                <canvas id="barChart{{ $key }}" width="400" height="400"></canvas>
                                                <script>
                                                    ( () => {
                                                        // Sample data (replace this with your actual data)
                                                        let xLabels = "{{ $ind['dates'] }}".split(',');
                                                        let yValues = "{{ $ind['values'] }}".split(',');

                                                        // Get the canvas element
                                                        let ctx = document.getElementById("barChart{{ $key }}").getContext('2d');

                                                        // Create the bar chart
                                                        let barChart = new Chart(ctx, {
                                                            type: 'line',
                                                            data: {
                                                                labels: xLabels,
                                                                datasets: [{
                                                                    label: "Valores",
                                                                    data: yValues,
                                                                    backgroundColor: '#FFA100', // Color for bars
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
