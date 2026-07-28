@extends('Layouts.BasicStructure')

@section('content')

<h2 class="mb-4">Dashboard Overview</h2>

<!-- Top Cards -->
<div class="row mb-4">

    <div class="col-md-3">
        <div class="card text-white bg-primary p-3 shadow">
            <h6><i class="fas fa-thermometer-half"></i> Temperature</h6>
            <h4>32°C</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-info p-3 shadow">
            <h6><i class="fas fa-tint"></i> Humidity</h6>
            <h4>65%</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success p-3 shadow">
            <h6><i class="fas fa-wind"></i> Air Quality</h6>
            <h4>SAFE</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-danger p-3 shadow">
            <h6><i class="fas fa-exclamation-circle"></i> Alerts</h6>
            <h4>2</h4>
        </div>
    </div>

</div>

<!-- Charts Section -->
<div class="row">

    <!-- Gas Chart -->
    <div class="col-md-6">
        <div class="card p-3 shadow">
            <h5>Gas Levels</h5>
            <canvas id="gasChart"></canvas>
        </div>
    </div>

    <!-- Temperature Chart -->
    <div class="col-md-6">
        <div class="card p-3 shadow">
            <h5>Temperature Trend</h5>
            <canvas id="tempChart"></canvas>
        </div>
    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Gas Chart
    const gasChart = new Chart(document.getElementById('gasChart'), {
        type: 'line',
        data: {
            labels: ['1','2','3','4','5','6'],
            datasets: [
                {
                    label: 'CO',
                    data: [10, 20, 15, 30, 25, 40],
                    borderColor: 'red',
                    fill: false
                },
                {
                    label: 'CO2',
                    data: [5, 10, 8, 12, 15, 18],
                    borderColor: 'blue',
                    fill: false
                }
            ]
        }
    });

    // Temperature Chart
    const tempChart = new Chart(document.getElementById('tempChart'), {
        type: 'line',
        data: {
            labels: ['1','2','3','4','5','6'],
            datasets: [{
                label: 'Temperature',
                data: [28, 30, 32, 31, 33, 35],
                borderColor: 'orange',
                fill: false
            }]
        }
    });
</script>

@endsection