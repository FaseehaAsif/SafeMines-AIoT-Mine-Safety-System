// =========================
// GLOBAL LIVE DATA
// =========================
console.log("Realtime.js Loaded");
let liveData = null;
let predictionData = null;
// =========================
// FETCH DATA FROM LARAVEL
// =========================

async function fetchLiveData()
{
    try
    {
        console.log("Fetching data...");

        const response = await fetch('/api/live-data');

        liveData = await response.json();
        
        console.log(liveData.latest);
        updateCurrentPage();
    }
    catch(error)
    {
        console.error("Live Data Error:", error);
    }
}

// =========================
// DETECT CURRENT PAGE
// =========================
function updateCurrentPage()
{
    const page = window.location.pathname;

    if(page.includes('gas-monitor'))
    {
        updateGasMonitoring();
    }

    if(
        document.body.classList.contains(
            'ai-page'
        )
    )
    {
        updatePredictionPage();
    }

   if(
    document.body.classList.contains(
        'dashboard-page'
    )
)
{
    updateDashboardPage();
}
}
// =========================
// UPDATE GAS CARDS
// =========================

function updateGasMonitoring()
{
    if(!liveData) return;

    const latest = liveData.latest;

    // Gas Cards

    const ch4 = document.getElementById('ch4-card');
    const co = document.getElementById('co-card');
    const co2 = document.getElementById('co2-card');
    const h2s = document.getElementById('h2s-card');

    if(ch4)
        ch4.innerText = latest.methane + " ppm";

    if(co)
        co.innerText = latest.carbon_monoxide + " ppm";

    if(co2)
        co2.innerText = latest.co2 + " ppm";

    if(h2s)
        h2s.innerText = latest.h2s + " ppm";

    updateGasChart();
}

// =========================
// UPDATE APEX CHART
// =========================

function updateGasChart()
{
    if(!window.sensorChart) return;

    const history = liveData.history;

    const labels = history.map(item =>
{
    return new Date(item.created_at)
        .toLocaleTimeString();
});

    const co2Data = history.map(item => item.co2);

    const coData = history.map(
        item => item.carbon_monoxide
    );

    const h2sData = history.map(
        item => item.h2s
    );

    const ch4Data = history.map(
        item => item.methane
    );

    window.sensorChart.updateOptions({

        xaxis:
        {
            categories: labels
        }

    });

    window.sensorChart.updateSeries([

        {
            name: 'CO₂',
            data: co2Data
        },

        {
            name: 'CO',
            data: coData
        },

        {
            name: 'H₂S',
            data: h2sData
        },

        {
            name: 'CH₄',
            data: ch4Data
        }

    ]);
}

// =========================
// START LIVE UPDATES
// =========================

fetchLiveData();

setInterval(fetchLiveData, 3000);
fetchPredictionData();

setInterval(
    fetchPredictionData,
    3000
);
async function fetchPredictionData()
{

    if(
        !document.body.classList.contains(
            'ai-page'
        )
    )
    {
        return;
    }
    try
    {
        const response =
            await fetch('/api/live-prediction');

        predictionData =
            await response.json();
console.log("Prediction API Called");
console.log(predictionData);
        updatePredictionPage();
    }
    catch(error)
    {
        console.error(error);
    }
}
function updatePredictionPage()
{
    if(!predictionData) return;

    const currentCondition =
        document.getElementById(
            'current-condition-card'
        );

    const anomalyStatus =
        document.getElementById(
            'anomaly-status-card'
        );

    const futurePrediction =
        document.getElementById(
            'future-prediction-card'
        );

    if(!currentCondition ||
       !anomalyStatus ||
       !futurePrediction)
    {
        return;
    }

    currentCondition.innerText =
        predictionData.current_condition;

    anomalyStatus.innerText =
        predictionData.anomaly_status;

    futurePrediction.innerText =
        predictionData.future_prediction;
}
// =========================
// DEVICE STATUS
// =========================

async function fetchDeviceStatus()
{
    try
    {
        const response =
            await fetch('/api/device-status');

        const device =
            await response.json();

        console.log("Device Status");
        console.log(device);

        updateDevicePage(device);
    }
    catch(error)
    {
        console.error(
            "Device Status Error:",
            error
        );
    }
}


function updateDevicePage(device)
{
    const status =
        document.getElementById(
            'device-status'
        );

    const signal =
        document.getElementById(
            'last-signal'
        );

    const stream =
        document.getElementById(
            'data-stream'
        );

    // Device Status Page
    if(status)
    {
        status.innerText =
            '● ' + device.status.toUpperCase();

        if(signal)
        {
            signal.innerText =
                device.lastSignal;
        }

        if(stream)
        {
            stream.innerText =
                device.status === 'Active'
                    ? 'Live'
                    : 'No Data';
        }
    }

    // Summary Dashboard
    const dashboardDevice =
        document.getElementById(
            'dashboard-device-status'
        );

    if(dashboardDevice)
    {
        dashboardDevice.innerText =
            device.status;
    }
}
    

fetchDeviceStatus();

setInterval(
    fetchDeviceStatus,
    3000
);
function updateDashboardPage()
{
    console.log("Dashboard Updated");
console.log(new Date().toLocaleTimeString());
    if(!predictionData)
    {
        return;
    }

    const currentCard =
        document.getElementById(
            'dashboard-current-condition'
        );

    const futureCard =
        document.getElementById(
            'dashboard-future-prediction'
        );

    const deviceCard =
        document.getElementById(
            'dashboard-device-status'
        );

    const currentStatus =
        document.getElementById(
            'dashboard-status-current'
        );

    const futureStatus =
        document.getElementById(
            'dashboard-status-future'
        );

    const anomalyStatus =
        document.getElementById(
            'dashboard-status-anomaly'
        );

    const riskStatus =
        document.getElementById(
            'dashboard-status-risk'
        );

    if(currentCard)
        currentCard.innerText =
            predictionData.current_condition;

    if(futureCard)
        futureCard.innerText =
            predictionData.future_prediction;

    if(currentStatus)
        currentStatus.innerText =
            predictionData.current_condition;

    if(futureStatus)
        futureStatus.innerText =
            predictionData.future_prediction;

    if(anomalyStatus)
        anomalyStatus.innerText =
            predictionData.anomaly_status;

    if(riskStatus)
        riskStatus.innerText =
            predictionData.risk_percent + '%';

    if(
        window.dashboardRiskGauge
    )
    {
        window.dashboardRiskGauge.updateSeries([
            predictionData.risk_percent
        ]);
    }
    if(
    window.dashboardRiskTrendChart &&
    predictionData.risk_history
)
{
    window.dashboardRiskTrendChart.updateOptions({

        xaxis: {
            categories:
                predictionData.risk_labels
        }

    });

    window.dashboardRiskTrendChart.updateSeries([{

        name: 'Risk %',

        data:
            predictionData.risk_history

    }]);
}
    updateDashboardSensorChart();
}
function updateDashboardSensorChart()
{
    if(!window.dashboardSensorChart)
    {
        return;
    }

    const history = liveData.history;

    const labels =
        history.map(item =>
            new Date(item.created_at)
            .toLocaleTimeString()
        );

    const methane =
        history.map(item => item.methane);

    const h2s =
        history.map(item => item.h2s);

    const co =
        history.map(
            item => item.carbon_monoxide
        );

    const co2 =
        history.map(item => item.co2);

    const temperature =
        history.map(item => item.temperature);

    const humidity =
        history.map(item => item.humidity);

    const pressure =
        history.map(item => item.pressure);

    window.dashboardSensorChart.updateOptions({

        xaxis: {
            categories: labels
        }

    });

    window.dashboardSensorChart.updateSeries([

        {
            name: 'Methane',
            data: methane
        },

        {
            name: 'H2S',
            data: h2s
        },

        {
            name: 'CO',
            data: co
        },

        {
            name: 'CO2',
            data: co2
        },

        {
            name: 'Temperature',
            data: temperature
        },

        {
            name: 'Humidity',
            data: humidity
        },

        {
            name: 'Pressure',
            data: pressure
        }

    ]);
}
async function fetchAlertsData()
{
    try
    {
        const response =
            await fetch('/api/live-alerts');

        const alerts =
            await response.json();

        updateDashboardAlerts(alerts);
    }
    catch(error)
    {
        console.error(
            "Alerts Error:",
            error
        );
    }
}
function updateDashboardAlerts(alerts)
{
    console.log(alerts.length);
    const alertCount =
        document.getElementById(
            'dashboard-alert-count'
        );

    if(!alertCount)
    {
        return;
    }

    alertCount.innerText =
        alerts.length;
}
fetchAlertsData();

setInterval(
    fetchAlertsData,
    3000
);