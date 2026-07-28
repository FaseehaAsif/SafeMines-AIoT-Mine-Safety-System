<!-- resources/views/gas-monitor.blade.php -->

@extends('Admin.FinalFiles.MainLayoutpage')
@section('content')
@section('mainClass', '')


    <!-- HEADER -->
    <div class="mb-4">
        <h3 style="color:#3a1f14;">Gas Monitoring System</h3>
        <p style="color:#8a817c;">Real-time mine gas concentration tracking</p>
    </div>

    <!-- TOP STATS -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card-box text-center">
                <div class="icon-circle mx-auto mb-2">
                    <i class="fa fa-wind"></i>
                </div>
                <h6 >Methane (CH₄)</h6>
          
                <h4 id="ch4-card">{{ $latest->methane ?? 0 }}ppm</h4>
              
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box text-center">
                <div class="icon-circle mx-auto mb-2">
                    <i class="fa fa-cloud"></i>
                </div>
                <h6 >Carbon Monoxide</h6>
                <h4  id="co-card">{{ $latest->carbon_monoxide ?? 0 }}ppm</h4>
                
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box text-center">
                <div class="icon-circle mx-auto mb-2">
                    <i class="fa fa-smog"></i>
                </div>
                <h6 ">Carbon Dioxide</h6>
              <h4  id="co2-card">  {{ $latest->co2 ?? 0 }} ppm</h4>
               
            </div>
        </div>
        

        <div class="col-md-3">
            <div class="card-box text-center">
                <div class="icon-circle mx-auto mb-2">
                    <i class="fa fa-lungs"></i>
                </div>
                <h6 >H2S</h6>
               <h4  id="h2s-card">{{ $latest->h2s ?? 0 }}ppm</h4>
               
            </div>
        </div>

    </div>

    <!-- MAIN GRID -->
   
<div class="grid-2">

<!-- GAS TREND CHART -->
<div class="card-box">

    <h5 class="mb-3">Gas Concentration Trends (Live)</h5>

    <div id="gasChart"></div>

    <p class="mt-3 text-muted">
        Real-time monitoring of CO₂, CO, H₂S, and CH₄ levels.
    </p>

</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    var options = {

        series: [
            {
                name: 'CO₂',
                data: @json($co2)
            },
            {
                name: 'CO',
                data: @json($co)
            },
            {
                name: 'H₂S',
                data: @json($h2s)
            },
            {
                name: 'CH₄',
                data: @json($ch4)
            }
        ],

        chart: {
            type: 'line',
            height: 350,
            toolbar: { show: true }
        },

        stroke: {
            curve: 'smooth',
            width: 3
        },

        markers: {
            size: 4
        },

        xaxis: {
            categories: @json($labels)
        },

        yaxis: {
            title: {
                text: 'Gas Levels'
            }
        },

        tooltip: {
            shared: true,
            intersect: false
        },

        legend: {
            position: 'top'
        }

    };

   window.sensorChart = new ApexCharts(
    document.querySelector("#gasChart"),
    options
);

window.sensorChart.render();


});
</script>

   
 <!-- AREA STATUS -->
{{-- <div class="card-box">

    <h5 class="mb-3">Mine Safety Status</h5>

    <div class="text-center">

        <h3 class="mb-2">
            <span class="badge-warning">Warning</span>
        </h3>

        <p class="text-muted">
            Current gas levels indicate moderate risk in monitored area.
        </p>

    </div>

    <hr>

    <small class="text-muted">
        Last Updated: {{ $latest->created_at->format('H:i') ?? 'N/A' }}
    </small>

</div> --}}

@endsection