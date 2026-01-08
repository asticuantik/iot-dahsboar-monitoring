<?php
// START OF PHP CODE
include "koneksi.php";

// Get latest data for initial display (Agar tidak kosong saat loading pertama)
$q = mysqli_query($conn, "SELECT * FROM sensor_fix ORDER BY id DESC LIMIT 1");
$latest_data = $q ? mysqli_fetch_assoc($q) : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Security & Soil Monitoring Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* --- STYLE ASLI ANDA (TIDAK DIUBAH) --- */
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-700: #374151;
            --gray-900: #111827;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --radius: 12px;
            --transition: all 0.3s ease;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            color: var(--gray-900);
            min-height: 100vh;
            padding: 20px;
        }

        .dashboard-container { max-width: 1400px; margin: 0 auto; }

        /* Header */
        .dashboard-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 30px; padding: 25px;
            background: white; border-radius: var(--radius); box-shadow: var(--shadow);
        }
        .logo { display: flex; align-items: center; gap: 15px; }
        .logo-icon {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white; width: 50px; height: 50px;
            border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;
        }
        .logo-text h1 { font-size: 28px; font-weight: 700; color: var(--gray-900); }
        .logo-text p { color: var(--gray-700); font-size: 14px; }
        .system-status { display: flex; gap: 20px; align-items: center; }
        .status-indicator {
            display: flex; align-items: center; gap: 10px; padding: 12px 20px;
            border-radius: 50px; font-weight: 600; font-size: 14px;
        }
        .status-indicator.online { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .status-indicator.offline { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .status-dot { width: 10px; height: 10px; border-radius: 50%; }
        .status-dot.online { background: var(--success); animation: pulse 2s infinite; }
        .status-dot.offline { background: var(--danger); }

        /* Grid */
        .dashboard-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px; margin-bottom: 30px;
        }
        .sensor-card {
            background: white; border-radius: var(--radius); padding: 25px;
            box-shadow: var(--shadow); transition: var(--transition);
        }
        .sensor-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
        .sensor-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .sensor-icon {
            width: 60px; height: 60px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 24px;
        }
        .sensor-icon.pir { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .sensor-icon.soil { background: rgba(37, 99, 235, 0.1); color: var(--primary); }
        .sensor-icon.buzzer { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .sensor-title h3 { font-size: 18px; color: var(--gray-900); margin-bottom: 5px; }
        .sensor-title p { font-size: 14px; color: var(--gray-700); }
        .sensor-value { font-size: 32px; font-weight: 700; margin-bottom: 10px; }
        
        .sensor-status {
            display: inline-block; padding: 6px 15px; border-radius: 50px;
            font-size: 13px; font-weight: 600; text-transform: uppercase;
        }
        .sensor-status.active { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .sensor-status.triggered { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .sensor-status.pump-on { background: rgba(37, 99, 235, 0.1); color: var(--primary); }

        /* Gauge */
        .moisture-gauge { position: relative; width: 200px; height: 200px; margin: 20px auto; }
        .gauge-background {
            width: 100%; height: 100%; border-radius: 50%;
            background: conic-gradient(#10b981 0% 30%, #f59e0b 30% 70%, #ef4444 70% 100%);
            position: relative;
        }
        .gauge-inner {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            width: 140px; height: 140px; background: white; border-radius: 50%;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
        }
        .gauge-value { font-size: 32px; font-weight: 700; color: var(--gray-900); }
        .gauge-label { font-size: 14px; color: var(--gray-700); }

        /* Charts & Tables */
        .charts-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(600px, 1fr)); gap: 25px; margin-bottom: 30px; }
        .chart-card { background: white; border-radius: var(--radius); padding: 25px; box-shadow: var(--shadow); }
        .chart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .chart-container { height: 300px; position: relative; }
        
        .data-container { background: white; border-radius: var(--radius); padding: 30px; box-shadow: var(--shadow); margin-bottom: 30px; }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .controls { display: flex; gap: 10px; }
        .btn { padding: 10px 20px; border: none; border-radius: 8px; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 8px; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-secondary { background: var(--gray-100); color: var(--gray-700); }
        
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: var(--gray-50); }
        th, td { padding: 18px 15px; text-align: left; border-bottom: 1px solid var(--gray-200); }
        th { font-weight: 600; color: var(--gray-700); text-transform: uppercase; font-size: 13px; }

        /* Alert History */
        .alert-history { background: white; border-radius: var(--radius); padding: 25px; box-shadow: var(--shadow); }
        .alert-item { display: flex; align-items: center; gap: 15px; padding: 15px; border-bottom: 1px solid var(--gray-200); }
        .alert-icon { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .alert-icon.security { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .alert-icon.moisture { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .alert-time { margin-left: auto; font-size: 13px; color: var(--gray-700); }

        .dashboard-footer { text-align: center; padding: 20px; color: var(--gray-700); font-size: 14px; }

        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.8; } 100% { opacity: 1; } }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
        .blink { animation: blink 1s infinite; }
        .loading { border: 3px solid rgba(0,0,0,.1); border-top-color: var(--primary); border-radius: 50%; width: 20px; height: 20px; animation: spin 1s infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <div class="logo">
                <div class="logo-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="logo-text">
                    <h1>IoT Security & Soil Monitoring</h1>
                    <p>Real-time PIR Motion & Soil Moisture + Pump Control</p>
                </div>
            </div>
            <div class="system-status">
                <div class="status-indicator online" id="systemStatus">
                    <div class="status-dot online"></div>
                    <span>System Online</span>
                </div>
                <div class="last-update">
                    <i class="fas fa-clock"></i> <span id="lastUpdate"><?php echo date('H:i:s'); ?></span>
                </div>
            </div>
        </header>

        <div class="dashboard-grid">
            <div class="sensor-card">
                <div class="sensor-header">
                    <div class="sensor-icon pir"><i class="fas fa-running"></i></div>
                    <div class="sensor-title">
                        <h3>PIR Motion Sensor</h3>
                        <p>Detects human movement</p>
                    </div>
                </div>
                <div class="sensor-value" id="motionValue">
                    <?php echo ($latest_data && $latest_data['pesan'] == '1') ? 'Motion Detected!' : 'No Motion'; ?>
                </div>
                <div class="sensor-status <?php echo ($latest_data && $latest_data['pesan'] == 1) ? 'triggered' : 'active'; ?>" id="motionStatus">
                    <?php echo ($latest_data && $latest_data['pesan'] == '1') ? 'TRIGGERED' : 'INACTIVE'; ?>
                </div>
            </div>

            <div class="sensor-card">
                <div class="sensor-header">
                    <div class="sensor-icon soil"><i class="fas fa-tint"></i></div>
                    <div class="sensor-title">
                        <h3>Soil Moisture & Pump</h3>
                        <p>Analog value & Pump Status</p>
                    </div>
                </div>
                <div class="moisture-gauge">
                    <div class="gauge-background" id="moistureGauge">
                        <div class="gauge-inner">
                            <div class="gauge-value" id="moistureValue">
                                <?php echo $latest_data ? $latest_data['kelembapan'] : '0'; ?>
                            </div>
                            <div class="gauge-label">Analog Value</div>
                        </div>
                    </div>
                </div>
                <div class="sensor-status <?php echo ($latest_data && intval($latest_data['kelembapan']) > 500) ? 'triggered' : 'active'; ?>" id="soilStatus">
                    <?php 
                    if($latest_data) {
                        $soil = intval($latest_data['kelembapan']);
                        if($soil > 500) echo 'DRY - PUMP ON';
                        else echo 'NORMAL - PUMP OFF';
                    } else { echo 'NORMAL'; }
                    ?>
                </div>
            </div>

            <div class="sensor-card">
                <div class="sensor-header">
                    <div class="sensor-icon buzzer"><i class="fas fa-bell"></i></div>
                    <div class="sensor-title">
                        <h3>Alert Buzzer</h3>
                        <p>Audible alarm system</p>
                    </div>
                </div>
                <div class="sensor-value" id="buzzerValue">
                    <?php 
                    if($latest_data) {
                        $isMotion = $latest_data['pesan'] == 1;
                        echo ($isMotion) ? 'ALARM BUNYI' : 'OFF';
                    } else { echo 'OFF'; }
                    ?>
                </div>
                <div class="sensor-status <?php echo ($latest_data && $latest_data['pesan'] == 1) ? 'triggered' : 'active'; ?>" id="buzzerStatus">
                    <?php 
                    if($latest_data) {
                        $isMotion = $latest_data['pesan'] == 1;
                        echo ($isMotion) ? 'ALERTING' : 'STANDBY';
                    } else { echo 'STANDBY'; }
                    ?>
                </div>
                <div style="margin-top: 20px;">
                    <p style="font-size: 14px; color: var(--gray-700);">
                        <i class="fas fa-info-circle"></i> Buzzer bunyi jika ada gerakan. Pompa nyala jika kering.
                    </p>
                </div>
            </div>
        </div>

        <div class="charts-container">
            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-chart-line"></i> Soil Moisture History</h3>
                    <select id="timeRange" class="btn btn-secondary" style="padding: 8px 15px;">
                        <option value="10">Last 10 readings</option>
                        <option value="20">Last 20 readings</option>
                    </select>
                </div>
                <div class="chart-container"><canvas id="soilChart"></canvas></div>
            </div>
            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-chart-bar"></i> Motion Detection Events</h3>
                    <div class="btn btn-secondary" onclick="refreshCharts()"><i class="fas fa-redo"></i> Refresh</div>
                </div>
                <div class="chart-container"><canvas id="motionChart"></canvas></div>
            </div>
        </div>

        <div class="data-container">
            <div class="section-header">
                <h2><i class="fas fa-table"></i> Recent Sensor Data</h2>
                <div class="controls">
                    <select id="timeFilter" class="btn btn-secondary">
                        <option value="all">Semua Data</option>
                        <option value="1h">1 Jam Terakhir</option>
                        <option value="24h">24 Jam Terakhir</option>
                        <option value="7d">7 Hari Terakhir</option>
                    </select>
                    <button class="btn btn-secondary" onclick="toggleAutoRefresh()" id="autoRefreshBtn"><i class="fas fa-pause"></i> Pause Auto-refresh</button>
                    <button class="btn btn-primary" onclick="loadData()"><i class="fas fa-redo"></i> Refresh Now</button>
                    <button class="btn btn-primary" onclick="window.location.href='export_pdf.php'">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </button>

                </div>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th><i class="far fa-clock"></i> Timestamp</th>
                            <th><i class="fas fa-running"></i> Motion</th>
                            <th><i class="fas fa-tint"></i> Soil Value</th>
                            <th><i class="fas fa-info-circle"></i> Details</th>
                        </tr>
                    </thead>
                    <tbody id="dataTable">
                        </tbody>
                </table>
            </div>
        </div>

        <div class="alert-history">
            <h3 style="margin-bottom: 20px;"><i class="fas fa-history"></i> Recent Alerts</h3>
            <div id="alertList"></div>
        </div>

        <footer class="dashboard-footer">
            <p>IoT Security Monitoring System &copy; <?php echo date('Y'); ?></p>
            <p>Status: <span id="connectionStatus">Connected</span> | Last Update: <span id="serverTime"><?php echo date('H:i:s'); ?></span></p>
        </footer>
    </div>

    <script>
        // SETTING BATAS KERING
        const BATAS_KERING = 500; // Jika > 500 maka pompa nyala

        let soilChart = null;
        let motionChart = null;
        let autoRefresh = true;
        let refreshInterval;

        // Helpers Format Waktu
        function formatDateTime(str) { try { return new Date(str).toLocaleString('id-ID'); } catch(e){ return str; } }
        function formatTimeShort(str) { try { return new Date(str).toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'}); } catch(e){ return '--:--'; } }

        // --- FUNGSI UPDATE TAMPILAN (Bagian Terpenting) ---
        function updateSensorUI(data) {
            if (!data || data.length === 0) return;

            const latest = data[0];
            const isMotion = latest.pesan === '1';
            const soilValue = parseInt(latest.kelembapan) || 0;
            
            // 1. Update Motion
            const mVal = document.getElementById('motionValue');
            const mStat = document.getElementById('motionStatus');
            if (isMotion) {
                mVal.textContent = 'Motion Detected!'; mVal.style.color = 'var(--danger)';
                mStat.textContent = 'TRIGGERED'; mStat.className = 'sensor-status triggered blink';
            } else {
                mVal.textContent = 'No Motion'; mVal.style.color = 'var(--success)';
                mStat.textContent = 'INACTIVE'; mStat.className = 'sensor-status active';
            }

            // 2. Update Soil & Pompa Logic
            const sVal = document.getElementById('moistureValue');
            const sStat = document.getElementById('soilStatus');
            const gauge = document.getElementById('moistureGauge');
            
            sVal.textContent = soilValue;

            // Visual Gauge
            const percentage = Math.min(100, (soilValue / 1023) * 100);
            gauge.style.background = `conic-gradient(#10b981 0deg ${percentage * 3.6}deg, #e5e7eb ${percentage * 3.6}deg 360deg)`;

            // Logic Pompa
            if (soilValue > BATAS_KERING) {
                // Kering -> Pompa ON
                sVal.style.color = 'var(--warning)';
                sStat.innerHTML = '<i class="fas fa-faucet"></i> KERING - POMPA ON';
                sStat.className = 'sensor-status triggered'; // Merah/Orange
            } else {
                // Basah -> Pompa OFF
                sVal.style.color = 'var(--success)';
                sStat.innerHTML = '<i class="fas fa-check"></i> LEMBAB - POMPA OFF';
                sStat.className = 'sensor-status active'; // Hijau
            }

            // 3. Update Buzzer (Hanya Bunyi jika Ada Gerakan)
            const bVal = document.getElementById('buzzerValue');
            const bStat = document.getElementById('buzzerStatus');
            
            if (isMotion) {
                bVal.textContent = 'ALARM BUNYI!'; bVal.style.color = 'var(--danger)';
                bStat.textContent = 'ALERTING'; bStat.className = 'sensor-status triggered blink';
            } else {
                bVal.textContent = 'OFF'; bVal.style.color = 'var(--success)';
                bStat.textContent = 'STANDBY'; bStat.className = 'sensor-status active';
            }

            // Update Time
            const now = new Date();
            document.getElementById('lastUpdate').textContent = now.toLocaleTimeString('id-ID');
        }

        // --- FUNGSI LOAD DATA DARI SERVER ---
        async function loadData() {
            try {
                const ts = new Date().getTime();
                const range = document.getElementById('timeFilter')?.value || 'all';

                const response = await fetch(`data.php?limit=10&range=${range}&_=${ts}`);
                if (!response.ok) throw new Error("Gagal load data");

                const data = await response.json();

                updateSensorUI(data);
                updateCharts(data);
                updateDataTable(data);
                updateAlertHistory(data);

            } catch (error) {
                console.error(error);
                document.getElementById('systemStatus').className = 'status-indicator offline';
                document.getElementById('systemStatus')
                    .querySelector('span').innerText = 'Disconnect';
            }
        }


        // --- FUNGSI CHART & TABLE (Minimalisir perubahan) ---
        function updateCharts(data) {
            if(!data || data.length === 0) return;
            const limit = parseInt(document.getElementById('timeRange').value);
            const chartData = data.slice(0, limit).reverse();
            const labels = chartData.map(d => formatTimeShort(d.waktu));
            const soils = chartData.map(d => parseInt(d.kelembapan));
            const motions = chartData.map(d => parseInt(d.pesan));

            // Setup Soil Chart
            const ctxS = document.getElementById('soilChart').getContext('2d');
            if(soilChart) soilChart.destroy();
            soilChart = new Chart(ctxS, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Soil Moisture', data: soils,
                        borderColor: '#2563eb', backgroundColor: 'rgba(37, 99, 235, 0.1)', fill: true, tension: 0.4
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { max: 1023 } } }
            });

            // Setup Motion Chart
            const ctxM = document.getElementById('motionChart').getContext('2d');
            if(motionChart) motionChart.destroy();
            motionChart = new Chart(ctxM, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Motion', data: motions,
                        backgroundColor: motions.map(v => v==1 ? '#ef4444' : '#10b981')
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { max: 1, ticks: { callback: v => v==1?'Yes':'No' } } } }
            });
        }

        function updateDataTable(data) {
            const tbody = document.getElementById('dataTable');
            if(!data || data.length === 0) { tbody.innerHTML = '<tr><td colspan="4">No Data</td></tr>'; return; }
            
            let html = '';
            data.forEach(item => {
                const isM = item.pesan == 1;
                const soil = parseInt(item.kelembapan);
                const isDry = soil > BATAS_KERING;
                
                html += `<tr>
                    <td>${formatDateTime(item.waktu)}</td>
                    <td>${isM ? '<b style="color:red">MOTION</b>' : 'No'}</td>
                    <td>${soil} (${isDry ? 'Kering' : 'Basah'})</td>
                    <td>
                        ${isM ? '<span class="sensor-status triggered">INTRUDER</span>' : ''}
                        ${isDry ? '<span class="sensor-status triggered">PUMP ON</span>' : '<span class="sensor-status active">OK</span>'}
                    </td>
                </tr>`;
            });
            tbody.innerHTML = html;
        }

        function updateAlertHistory(data) {
            const list = document.getElementById('alertList');
            const alerts = data.filter(d => d.pesan == 1 || parseInt(d.kelembapan) > BATAS_KERING).slice(0,5);
            
            if(alerts.length === 0) { list.innerHTML = '<p style="color:gray">No recent alerts</p>'; return; }
            
            let html = '';
            alerts.forEach(a => {
                const isM = a.pesan == 1;
                html += `<div class="alert-item">
                    <div class="alert-icon ${isM ? 'security' : 'moisture'}"><i class="fas ${isM ? 'fa-user' : 'fa-tint'}"></i></div>
                    <div class="alert-content">
                        <h4>${isM ? 'Motion Detected' : 'Soil Dry - Pump ON'}</h4>
                        <p>${isM ? 'Sensor PIR Triggered' : 'Soil Value: '+a.kelembapan}</p>
                    </div>
                    <div class="alert-time">${formatTimeShort(a.waktu)}</div>
                </div>`;
            });
            list.innerHTML = html;
        }

        // Auto Refresh Control
        function toggleAutoRefresh() {
            const btn = document.getElementById('autoRefreshBtn');
            if(autoRefresh) {
                autoRefresh = false; clearInterval(refreshInterval);
                btn.innerHTML = '<i class="fas fa-play"></i> Start Auto-refresh';
                btn.className = 'btn btn-primary';
            } else {
                autoRefresh = true; startAutoRefresh();
                btn.innerHTML = '<i class="fas fa-pause"></i> Pause Auto-refresh';
                btn.className = 'btn btn-secondary';
            }
        }
        function startAutoRefresh() { refreshInterval = setInterval(loadData, 2000); }

        // Init
        document.addEventListener('DOMContentLoaded', () => {
            loadData();
            startAutoRefresh();

            document.getElementById('timeRange').addEventListener('change', loadData);

            // FILTER WAKTU
            document.getElementById('timeFilter').addEventListener('change', loadData);
        });

    </script>
</body>
</html>