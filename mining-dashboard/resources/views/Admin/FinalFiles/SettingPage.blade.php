@extends('Admin.FinalFiles.MainLayoutpage')
@section('content')


<h3>System Settings</h3>

<div class="card-box mt-3">

<h5>Sensor Thresholds</h5>

<label>Methane Limit (%)</label>
<input class="form-control mb-3" value="1.0">

<label>CO Limit (ppm)</label>
<input class="form-control mb-3" value="50">

<label>Oxygen Minimum (%)</label>
<input class="form-control mb-3" value="19.5">

<button class="btn btn-dark mt-2">Save Settings</button>

</div>

<div class="card-box mt-3">

<h5>AI Model Settings</h5>

<select class="form-control mb-3">
<option>LSTM Model</option>
<option>Random Forest</option>
<option>Regression Model</option>
</select>

<button class="btn btn-warning">Update Model</button>

</div>

</div>
@endsection