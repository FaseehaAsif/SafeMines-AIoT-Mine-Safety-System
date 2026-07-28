@extends('Admin.FinalFiles.MainLayoutpage')

@section('content')

<!-- HEADER -->
<div class="mb-4">

    <h3 style="color:#3a1f14;">
        Alerts Center
    </h3>

    <p style="color:#8a817c;">
        Real-time AI safety alerts and predictive warnings
    </p>

</div>


<!-- SUMMARY CARDS -->
<div class="row g-3 mb-4">

    <!-- TOTAL ALERTS -->
    <div class="col-md-3">

        <div class="card-box text-center">

            <i class="fa fa-bell icon-circle mx-auto mb-2"></i>

            <h5>Total Alerts</h5>

            <h3 id="total-alerts">

                {{ $alerts->count() }}

            </h3>

        </div>

    </div>

    <!-- WARNINGS -->
    <div class="col-md-3">

        <div class="card-box text-center">

            <i class="fa fa-triangle-exclamation icon-circle mx-auto mb-2"></i>

            <h5 >Warnings</h5>

            <h3 style="color:#ff9800;"  id="warning-alerts">

                {{

                    $alerts->where(

                        'severity',

                        'Medium'

                    )->count()

                }}

            </h3>

        </div>

    </div>

    <!-- PREDICTIVE -->
    <div class="col-md-3">

        <div class="card-box text-center">

            <i class="fa fa-chart-line icon-circle mx-auto mb-2"></i>

            <h5>Predictive Alerts</h5>

            <h3 style="color:#1976d2;" id="predictive-alerts">

                {{

                    $alerts->where(

                        'alert_type',

                        'Predictive'

                    )->count()

                }}

            </h3>

        </div>

    </div>

    <!-- CRITICAL -->
    <div class="col-md-3">

        <div class="card-box text-center">

            <i class="fa fa-skull-crossbones icon-circle mx-auto mb-2"></i>

            <h5>Critical Alerts</h5>

            <h3 style="color:#d32f2f;" id="critical-alerts" >

                {{

                    $alerts->where(

                        'severity',

                        'Critical'

                    )->count()

                }}

            </h3>

        </div>

    </div>

</div>

<!-- ALERT FEED -->


    <!-- ALERT FEED -->
<div class="card-box">

    <h5 class="mb-3">
        Live Alert Feed
    </h5>

    <div id="alertsFeed">

@foreach($alerts as $alert)

<div class="alert-item">

    <div>

        <strong>
            {{ $alert->message }}
        </strong>

        <br>

        <small>
            {{ $alert->created_at->format('h:i A') }}
            • AI Risk Score:
            {{ $alert->risk_score }}%
        </small>

    </div>

    @if($alert->severity == 'Critical')

        <span class="badge-danger">
            Critical
        </span>

    @elseif($alert->severity == 'High')

        <span class="badge-danger">
            Predictive
        </span>

    @else

        <span class="badge-warning">
            Anomaly
        </span>

    @endif

</div>

@endforeach

</div>

</div>

</div>

@endsection
@section('scripts')

<script>

async function updateAlerts()
{
    try
    {
        console.log("Fetching alerts...");
        const response =
            await fetch('/api/live-alerts');

        const alerts =
            await response.json();
        console.log(alerts);
        let html = '';

        alerts.forEach(alert => {

            let badge = '';

            if(alert.severity === 'Critical')
            {
                badge =
                '<span class="badge-danger">Critical</span>';
            }
            else if(alert.severity === 'High')
            {
                badge =
                '<span class="badge-danger">Predictive</span>';
            }
            else
            {
                badge =
                '<span class="badge-warning">Anomaly</span>';
            }

            html += `

            <div class="alert-item">

                <div>

                    <strong>
                        ${alert.message}
                    </strong>

                    <br>

                    <small>

                        ${alert.created_at}

                        • AI Risk Score:

                        ${alert.risk_score}%

                    </small>

                </div>

                ${badge}

            </div>

            `;
        });

        document.getElementById(
            'alertsFeed'
        ).innerHTML = html;

        // ======================
        // Update counters
        // ======================

        const total =
            alerts.length;

        const critical =
            alerts.filter(
                a => a.severity === 'Critical'
            ).length;

        const predictive =
            alerts.filter(
                a => a.alert_type === 'Predictive'
            ).length;

        const warning =
            alerts.filter(
                a => a.severity === 'Medium'
            ).length;

        document.getElementById(
            'total-alerts'
        ).innerText = total;

        document.getElementById(
            'critical-alerts'
        ).innerText = critical;

        document.getElementById(
            'predictive-alerts'
        ).innerText = predictive;

        document.getElementById(
            'warning-alerts'
        ).innerText = warning;
    }
    catch(error)
    {
        console.error(error);
    }
}

setInterval(
    updateAlerts,
    3000
);

</script>

@endsection