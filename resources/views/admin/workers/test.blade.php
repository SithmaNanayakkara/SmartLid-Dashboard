<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Smart Helmet Simulation</title>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background: #f5f7fa;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: start;
      padding: 30px;
    }

    h1 {
      color: #0066cc;
      margin-bottom: 10px;
    }

    .container {
      background: white;
      border-radius: 12px;
      padding: 25px 40px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      width: 400px;
      text-align: center;
      margin-top: 20px;
    }

    .status-box {
      background: #ecf0f1;
      border-radius: 8px;
      padding: 10px;
      margin: 15px 0;
      font-weight: bold;
    }

    .alert {
      padding: 12px;
      border-radius: 6px;
      margin-top: 10px;
      display: none;
      font-weight: bold;
    }

    .alert-danger {
      background: #e74c3c;
      color: white;
    }

    .alert-warning {
      background: #f39c12;
      color: white;
    }

    .alert-success {
      background: #2ecc71;
      color: white;
    }

    button {
      margin-top: 15px;
      padding: 10px 25px;
      border: none;
      background: #0066cc;
      color: white;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background: #004c99;
    }
  </style>
</head>
<body>
  <h1>Smart Helmet Monitoring System (Demo)</h1>

  <div class="container">
    <div class="status-box" id="gps">GPS: Loading...</div>
    <div class="status-box" id="fatigue">Fatigue: Normal</div>
    <div class="status-box" id="fall">Fall Detection: Stable</div>
    <div id="alertBox" class="alert"></div>

    <button onclick="simulateNext()">Simulate Next Reading</button>
  </div>

  <script>
    const simulationData = [
      {
        gps: "7.2906, 80.6337",
        fatigue: "Normal",
        fall: "Stable",
        alert: { msg: "✅ All Systems Normal", type: "success" },
      },
      {
        gps: "7.2920, 80.6400",
        fatigue: "Signs of Drowsiness Detected",
        fall: "Stable",
        alert: { msg: "⚠️ Fatigue Detected — Take a Break!", type: "warning" },
      },
      {
        gps: "7.2940, 80.6425",
        fatigue: "Drowsy",
        fall: "Helmet Tilt Detected",
        alert: { msg: "🚨 Possible Fall Detected! Check Worker’s Status!", type: "danger" },
      },
      {
        gps: "7.2960, 80.6480",
        fatigue: "Normal",
        fall: "Stable",
        alert: { msg: "✅ Normal Operation Restored", type: "success" },
      }
    ];

    let current = 0;

    function simulateNext() {
      const data = simulationData[current];

      document.getElementById("gps").textContent = "GPS: " + data.gps;
      document.getElementById("fatigue").textContent = "Fatigue: " + data.fatigue;
      document.getElementById("fall").textContent = "Fall Detection: " + data.fall;

      const alertBox = document.getElementById("alertBox");
      alertBox.textContent = data.alert.msg;
      alertBox.className = "alert alert-" + data.alert.type;
      alertBox.style.display = "block";

      current = (current + 1) % simulationData.length;
    }

    // Run first simulation on load
    simulateNext();
  </script>
</body>
</html>
