
<!-- resources/views/dashboard.blade.php
SafeMines_Logo-01 -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeMines Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            background:#f5f1eb;
            overflow-x:hidden;
        }

        /* ================= SIDEBAR ================= */

        .sidebar{
            width:260px;
            height:100vh;
            background: #f5f1eb;
            position:fixed;
            left:0;
            top:0;
            padding:20px;
            color:white;
            overflow-y:auto;
        }

        .logo{
            text-align:center;
            margin-bottom:40px;
        }

        .logo img{
            width:120px;
            border-radius:10px;
        }

        .logo h2{
            margin-top:15px;
            letter-spacing:4px;
            font-weight:600;
        }

        .menu a{
            display:flex;
            align-items:center;
            text-decoration:none;
            color:black;
            padding:15px;
            margin-bottom:10px;
            border-radius:15px;
            transition:0.3s;
            font-size:16px;
        }

        .menu a:hover,
        .menu .active{
            background:rgba(255,255,255,0.08);
        }

        .menu i{
            width:30px;
            font-size:18px;
        }

        .system-box{
            margin-top:50px;
            border:1px solid rgba(255,255,255,0.1);
            padding:20px;
            border-radius:20px;
            background:rgba(255,255,255,0.03);
        }

        .system-box h6{
            color:#ddd;
        }

        .system-box h3{
            color:#57d46b;
            font-weight:600;
        }

        /* ================= MAIN CONTENT ================= */

        .main{
            margin-left:260px;
            padding:30px;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
        }

        .topbar h2{
            color:#3a1f14;
            font-weight:700;
        }

        .topbar p{
            color:#8a817c;
        }

        .profile{
            display:flex;
            align-items:center;
            gap:15px;
        }

        .profile img{
            width:45px;
            height:45px;
            border-radius:50%;
        }

        /* ================= TOP CARDS ================= */

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
            gap:20px;
            margin-bottom:30px;
        }

        .card-box{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0px 4px 15px rgba(0,0,0,0.05);
        }

        .card-top{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .icon-circle{
            width:60px;
            height:60px;
            border-radius:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:22px;
        }

        .brown{
            background:#f5ebe2;
            color:#4b2414;
        }

        .orange{
            background:#fff0d9;
            color:#ff9800;
        }

        .green{
            background:#e7f5e8;
            color:#2e7d32;
        }

        .card-box h2{
            font-size:42px;
            margin-top:15px;
            color:#2d1b14;
            font-weight:700;
        }

        .small-text{
            color:#8a817c;
            font-size:14px;
        }

        /* ================= GRID ================= */

        .grid-layout{
            display:grid;
            grid-template-columns:2fr 1fr;
            gap:20px;
            margin-bottom:20px;
        }

        .chart-box,
        .status-box,
        .table-box,
        .map-box,
        .alert-box{
            background:white;
            border-radius:20px;
            padding:25px;
            box-shadow:0px 4px 15px rgba(0,0,0,0.05);
        }

        .chart-box h4,
        .status-box h4,
        .table-box h4,
        .map-box h4,
        .alert-box h4{
            color:#2d1b14;
            margin-bottom:20px;
            font-weight:600;
        }

        /* ================= CHART PLACEHOLDER ================= */

        .fake-chart{
            width:100%;
            height:300px;
            position:relative;
        }

        .line{
            position:absolute;
            width:100%;
            height:100%;
        }

        .line svg{
            width:100%;
            height:100%;
        }

        /* ================= STATUS ================= */

        .status-box{
            background:linear-gradient(to bottom,#2a1209,#4b2414);
            color:white;
        }

        .safe-icon{
            width:100px;
            height:100px;
            border-radius:50%;
            background:#43c463;
            display:flex;
            justify-content:center;
            align-items:center;
            margin:auto;
            font-size:45px;
            margin-bottom:20px;
        }

        .status-box h1{
            text-align:center;
            color:#57d46b;
            font-weight:700;
        }

        .status-item{
            display:flex;
            justify-content:space-between;
            margin-top:20px;
        }

        /* ================= LOWER GRID ================= */

        .bottom-grid{
            display:grid;
            grid-template-columns:1fr 1fr 1fr;
            gap:20px;
        }

        /* ================= TABLE ================= */

        table{
            width:100%;
        }

        table tr{
            border-bottom:1px solid #eee;
        }

        table td{
            padding:12px 0;
            font-size:14px;
        }

        .safe{
            color:#2e7d32;
            font-weight:600;
        }

        .danger{
            color:#d32f2f;
            font-weight:600;
        }

        /* ================= MAP ================= */

        .map-box{
            background:linear-gradient(to bottom,#2a1209,#4b2414);
            color:white;
            position:relative;
            overflow:hidden;
        }

        .map{
            height:250px;
            border-radius:20px;
            position:relative;
        }

        .dot{
            width:15px;
            height:15px;
            border-radius:50%;
            position:absolute;
        }

        .green-dot{
            background:#57d46b;
        }

        .orange-dot{
            background:#ff9800;
        }

        .red-dot{
            background:#f44336;
        }

        /* ================= ALERTS ================= */

        .alert-item{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:15px 0;
            border-bottom:1px solid #eee;
        }

        .badge-warning{
            background:#fff0d9;
            color:#ff9800;
            padding:8px 14px;
            border-radius:20px;
        }

        .badge-danger{
            background:#fde5e5;
            color:#d32f2f;
            padding:8px 14px;
            border-radius:20px;
        }

    </style>

</head>
<body>

<!-- ================= SIDEBAR ================= -->

<div class="sidebar">

    <div class="logo">
        <img src="{{ asset('SafeMines_Logo-01-removebg-preview.png') }}">
        <h2>SafeMines</h2>
    </div>

    <div class="menu">

        <a href="#" class="active">
            <i class="fa-solid fa-house"></i>
            Dashboard
        </a>

        <a href="#">
            <i class="fa-solid fa-wave-square"></i>
            Real-time Monitor
        </a>

        <a href="#">
            <i class="fa-solid fa-chart-column"></i>
            Gas Analytics
        </a>

        <a href="#">
            <i class="fa-solid fa-bell"></i>
            Alerts
        </a>

        <a href="#">
            <i class="fa-solid fa-file-lines"></i>
            Reports
        </a>

        <a href="#">
            <i class="fa-solid fa-microchip"></i>
            Devices
        </a>

        <a href="#">
            <i class="fa-solid fa-lightbulb"></i>
            Predictive Insights
        </a>

        <a href="#">
            <i class="fa-solid fa-gear"></i>
            Settings
        </a>

        <a href="#">
            <i class="fa-solid fa-users"></i>
            Users
        </a>

        <a href="#">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </a>

    </div>

    <div class="system-box">
        <h6>System Status</h6>
        <p>All Systems</p>
        <h3>Operational</h3>
        <small>May 17, 2025 • 10:30 AM</small>
    </div>

</div>

<!-- ================= MAIN ================= -->

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <div>
            <h2>Welcome back, Admin!</h2>
            <p>Here's what's happening in your mine today.</p>
        </div>

        <div class="profile">
            <i class="fa-regular fa-bell fa-xl"></i>

            <div>
                <strong>Admin</strong><br>
                <small>Mine Operator</small>
            </div>
        </div>

    </div>

    <!-- TOP CARDS -->

    <div class="cards">

        <div class="card-box">

            <div class="card-top">
                <div class="icon-circle brown">
                    <i class="fa-solid fa-wind"></i>
                </div>
            </div>

            <h5>Air Quality Index</h5>
            <h2>42</h2>
            <span class="safe">● Good</span>

        </div>

        <div class="card-box">

            <div class="icon-circle orange">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <h5>Active Alerts</h5>
            <h2>3</h2>
            <span style="color:#ff9800;">● Warnings</span>

        </div>

        <div class="card-box">

            <div class="icon-circle green">
                <i class="fa-solid fa-mobile-screen"></i>
            </div>

            <h5>Devices Online</h5>
            <h2>12/15</h2>
            <span class="safe">● Online</span>

        </div>

        <div class="card-box">

            <div class="icon-circle brown">
                <i class="fa-regular fa-clock"></i>
            </div>

            <h5>Last Reading</h5>
            <h2 style="font-size:30px;">10:30 AM</h2>

        </div>

    </div>

    <!-- CHART + STATUS -->

    <div class="grid-layout">

        <div class="chart-box">

            <h4>Gas Concentration Overview</h4>

            <div class="fake-chart">

                <div class="line">
                    <svg viewBox="0 0 500 200">

                        <polyline
                                fill="none"
                                stroke="#3b1d0f"
                                stroke-width="3"
                                points="0,80 50,70 100,90 150,60 200,75 250,50 300,70 350,60 400,90 450,65 500,80"/>

                        <polyline
                                fill="none"
                                stroke="#6d1f2f"
                                stroke-width="3"
                                points="0,120 50,100 100,110 150,90 200,105 250,80 300,100 350,95 400,120 450,105 500,115"/>

                        <polyline
                                fill="none"
                                stroke="#3d5c4d"
                                stroke-width="3"
                                points="0,160 50,145 100,155 150,140 200,150 250,130 300,145 350,150 400,160 450,140 500,150"/>

                    </svg>
                </div>

            </div>

        </div>

        <!-- STATUS -->

        <div class="status-box">

            <h4>Mine Status</h4>

            <div class="safe-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </div>

            <h1>SAFE</h1>

            <p style="text-align:center;">
                All parameters are within safe operating limits.
            </p>

            <div class="status-item">
                <span>Ventilation</span>
                <span>Good</span>
            </div>

            <div class="status-item">
                <span>Temperature</span>
                <span>28.4°C</span>
            </div>

            <div class="status-item">
                <span>Humidity</span>
                <span>62%</span>
            </div>

            <div class="status-item">
                <span>Air Pressure</span>
                <span>101.2 kPa</span>
            </div>

        </div>

    </div>

    <!-- LOWER GRID -->

    <div class="bottom-grid">

        <!-- TABLE -->

        <div class="table-box">

            <h4>Live Gas Readings</h4>

            <table>

                <tr>
                    <td>Methane (CH₄)</td>
                    <td>0.42 %LEL</td>
                    <td class="safe">Safe</td>
                </tr>

                <tr>
                    <td>Carbon Monoxide</td>
                    <td>12 ppm</td>
                    <td class="safe">Safe</td>
                </tr>

                <tr>
                    <td>Carbon Dioxide</td>
                    <td>620 ppm</td>
                    <td class="safe">Safe</td>
                </tr>

                <tr>
                    <td>Oxygen</td>
                    <td>20.6%</td>
                    <td class="safe">Safe</td>
                </tr>

            </table>

        </div>

        <!-- MAP -->

        <div class="map-box">

            <h4>Mine Map</h4>

            <div class="map">

                <div class="dot green-dot" style="top:40px; left:50px;"></div>
                <div class="dot orange-dot" style="top:80px; right:70px;"></div>
                <div class="dot green-dot" style="bottom:60px; right:100px;"></div>
                <div class="dot red-dot" style="bottom:40px; right:40px;"></div>

            </div>

        </div>

        <!-- ALERTS -->

        <div class="alert-box">

            <h4>Recent Alerts</h4>

            <div class="alert-item">
                <div>
                    <strong>High Methane Detected</strong><br>
                    <small>Zone D • 10:28 AM</small>
                </div>

                <span class="badge-warning">Warning</span>
            </div>

            <div class="alert-item">
                <div>
                    <strong>CO Level Rising</strong><br>
                    <small>Zone B • 10:21 AM</small>
                </div>

                <span class="badge-warning">Warning</span>
            </div>

            <div class="alert-item">
                <div>
                    <strong>Low Oxygen Level</strong><br>
                    <small>Zone C • 10:15 AM</small>
                </div>

                <span class="badge-danger">Critical</span>
            </div>

        </div>

    </div>

</div>

</body>
</html>
```
