
@extends('Admin.FinalFiles.MainLayoutpage')
@section('mainClass', 'device-page')
@section('content')

<!-- HEADER -->
<div class="mb-4">

    <h3 style="color:#3a1f14;">
        Sensing Unit Status
    </h3>

    <p style="color:#8a817c;">
        Monitoring real-time communication 
    </p>

</div>

<!-- DEVICE STATUS -->
<div class="card-box mb-4">

    <div class="d-flex align-items-center gap-3">

        <div class="sensor-icon">

            <i class="fa fa-microchip"></i>

        </div>

        <div>

            <h4 class="mb-1">
                Primary Sensing Unit
            </h4>

          
            <span class="status-online" id="device-status">
                ● ACTIVE
            </span>

        </div>

    </div>

    <hr>

    <!-- DEVICE INFORMATION -->
    <div class="row text-center">

        <div class="col-md-3">

            <h6>Communication</h6>

            <p>NRF24L01 Wireless</p>

        </div>

        <div class="col-md-3">

            <h6>Connection</h6>

            <p style="color:#2e7d32;">
                Stable
            </p>

        </div>

        <div class="col-md-3">

            <h6>Last Signal</h6>

            <p id="last-signal">
    --
</p>

        </div>

        <div class="col-md-3">

            <h6>Data Stream</h6>

            <p  id="data-stream" style="color:#1976d2;">
                Live
            </p>

        </div>

    </div>

</div>



@endsection
