@extends('Admin.FinalFiles.MainLayoutpage')
@section('content')

<h3>Analytics Dashboard</h3>
<p style="color:#8a817c;">Historical mine data insights</p>

<!-- STATS -->
<div class="row g-3 mb-4">

<div class="col-md-3"><div class="card-box text-center"><div class="stat">1200</div><p>Gas Readings</p></div></div>
<div class="col-md-3"><div class="card-box text-center"><div class="stat">18</div><p>Alerts</p></div></div>
<div class="col-md-3"><div class="card-box text-center"><div class="stat">5</div><p>Zones</p></div></div>
<div class="col-md-3"><div class="card-box text-center"><div class="stat">92%</div><p>Safety Score</p></div></div>

</div>

<!-- CHARTS -->
<div class="card-box mb-4">
<h5>Gas Trends (Weekly)</h5>
<div style="height:250px; display:flex; justify-content:center; align-items:center;">
📊 Line Chart (CH4, CO, CO2 trends)
</div>
</div>

<div class="row g-3">

<div class="col-md-6">
<div class="card-box">
<h5>Zone Comparison</h5>
<div style="height:200px;">📊 Bar Chart</div>
</div>
</div>

<div class="col-md-6">
<div class="card-box">
<h5>Risk Distribution</h5>
<div style="height:200px;">📊 Pie Chart</div>
</div>
</div>

</div>

</div>
@endsection