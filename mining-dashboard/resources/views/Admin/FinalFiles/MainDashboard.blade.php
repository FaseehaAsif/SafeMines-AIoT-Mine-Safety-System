@extends('Admin.FinalFiles.MainLayoutpage')
@section('mainClass','dashboard-page')
@section('content')
<!-- TOP BAR -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 style="color:#3a1f14;">Mine Safety Dashboard</h3>
        <p style="color:#8a817c;">
            Real-time monitoring + AI prediction system
        </p>
    </div>

    <div>
        <i class="fa fa-bell fa-lg"></i>
    </div>
</div>

<!-- TOP CARDS -->
<div class="grid-4 mb-4">

    <div class="card-box">
        <div class="icon"><i class="fa fa-wind"></i></div>
     <h5>Current Condition</h5>

<h2 id="dashboard-current-condition" >
{{ $latestPrediction->current_condition ?? 'N/A' }}
</h2>


    </div>

    <div class="card-box">
        <div class="icon">
            <i class="fa fa-triangle-exclamation"></i>
        </div>
       <h5>Future Prediction</h5>

<h2 id="dashboard-future-condition">

{{ $latestPrediction->future_prediction ?? 'N/A' }}

</h2>
    </div>

    <div class="card-box">
        <div class="icon"><i class="fa fa-microchip"></i></div>
       
        <h5>Device Status</h5>

<h2 id="dashboard-device-status">

{{ $deviceStatus }}

</h2>


</div>
<div class="card-box">
        <div class="icon">
            <i class="fa fa-bell fa-lg"></i>
        </div>
        <h5>Total Alerts</h5>

  <h2 id="dashboard-alert-count">
    0
</h2>
  </div>

</div>
<div class="row mb-4">

    <!-- AI RISK -->
    <div class="col-md-6">

        <div class="card-box">

            <h5>Current Risk Level</h5>

            <div id="riskGauge"></div>

        </div>

    </div>

    <!-- ALERT DISTRIBUTION -->
    <div class="col-md-6">

    <div class="card-box">

        <h5>Risk Trend</h5>

        <div id="riskTrendChart"></div>

    </div>

</div>

</div>

<div class="card-box">

  <h5>Complete Sensor Trends</h5>

    <div id="sensorTrendChart"></div>

   

</div>

<!-- MAIN GRID -->
<div class="grid-2">

    <!-- LEFT SIDE -->
    <div>

      

        

    <!-- RIGHT SIDE -->
    <div class="card-box">

    <h5>Mine Safety Status</h5>

     <p>
Current Condition:
<strong  id="dashboard-status-current">
{{ $latestPrediction->current_condition }}
</strong>
</p>

<p>
Future Prediction:
<strong  id="dashboard-status-future">
{{ $latestPrediction->future_prediction }}
</strong>
</p>

<p>
Anomaly Status:
<strong  id="dashboard-status-anomoly">
{{ $latestPrediction->anomaly_status }}
</strong>
</p>

<p>
Risk Score:
<strong  id="dashboard-status-risk">
{{ $latestPrediction->risk_percent }}%
</strong>
</p>
    </div>

</div>

<!-- ALERTS -->




@endsection

@section('scripts')

<script>

var options = {

    series: [{
        name: 'Methane',
        data: [0.3, 0.35, 0.4, 0.42, 0.38, 0.45]
    },
    {
        name: 'CO',
        data: [10, 11, 12, 13, 12, 14]
    },
    {
        name: 'CO2',
        data: [500, 520, 610, 600, 620, 630]
    }],

    chart: {
        type: 'line',
        height: 300
    },

    stroke: {
        width: 3
    },

    xaxis: {
        categories: [
            "10:00",
            "10:10",
            "10:20",
            "10:30",
            "10:40",
            "10:50"
        ]
    }

};

var chart = new ApexCharts(
    document.querySelector("#gasChart"),
    options
);

chart.render();
var riskGauge = {

    series: [

        {{ $latestPrediction->risk_percent ?? 0 }}

    ],

    chart: {

        height: 300,

        type: 'radialBar'
    },

    labels: ['Risk %']

};

window.dashboardRiskGauge =
new ApexCharts(
    document.querySelector("#riskGauge"),
    riskGauge
);

window.dashboardRiskGauge.render();

// risk trend chart
var riskTrendChart = {

    series: [

        {

            name: 'Risk %',

            data: @json($riskHistory)

        }

    ],

    chart: {

        type: 'line',

        height: 300

    },

    stroke: {

        curve: 'smooth',

        width: 4

    },

    xaxis: {

        categories: @json($riskLabels)

    },

    yaxis: {

        min: 0,

        max: 100

    }

};

window.dashboardRiskTrendChart =
new ApexCharts(
    document.querySelector("#riskTrendChart"),
    riskTrendChart
);

window.dashboardRiskTrendChart.render();

var gasChart = {

    series: [

        {
            name: 'Methane',
            data: @json($ch4)
        },

        {
            name: 'CO',
            data: @json($co)
        },

        {
            name: 'H2S',
            data: @json($h2s)
        }

    ],

    chart: {

        type: 'line',

        height: 350
    },

    stroke: {

        curve: 'smooth'
    },

    xaxis: {

      categories: @json($labels)
    }
};

new ApexCharts(

    document.querySelector(
        "#gasTrendChart"
    ),

    gasChart

).render();


var environmentChart = {

    series: [

        {
            name: 'Temperature',
            data: @json($temperature)
        },

        {
            name: 'Humidity',
            data: @json($humidity)
        },

        {
            name: 'Pressure',
            data: @json($pressure)
        }

    ],

    chart: {

        type: 'line',

        height: 350
    },

    stroke: {

        curve: 'smooth'
    },

    xaxis: {

        categories:
            @json($labels)
    }
};

new ApexCharts(

    document.querySelector(
        "#environmentChart"
    ),

    environmentChart

).render();
var sensorChart = {

    series: [

        {
            name: 'Methane',
            data: @json($ch4)
        },

        {
            name: 'H2S',
            data: @json($h2s)
        },

        {
            name: 'CO',
            data: @json($co)
        },

        {
            name: 'CO2',
            data: @json($co2)
        },

        {
            name: 'Temperature',
            data: @json($temperature)
        },

        {
            name: 'Humidity',
            data: @json($humidity)
        },

        {
            name: 'Pressure',
            data: @json($pressure)
        }

    ],

    chart: {

        type: 'line',

        height: 450,

        zoom: {
            enabled: true
        }
    },

    stroke: {

        curve: 'smooth',

        width: 2
    },

    legend: {

        position: 'top'
    },

    xaxis: {

        categories: @json($labels)
    }

};

window.dashboardSensorChart =
new ApexCharts(
    document.querySelector("#sensorTrendChart"),
    sensorChart
);

window.dashboardSensorChart.render();
</script>

@endsection