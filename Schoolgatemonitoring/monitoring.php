<?php 
include 'db.php'; 

// Siguraduhin na Manila Time ang gamit para magtugma sa oras ng computer mo
date_default_timezone_set('Asia/Manila');
$today = date('Y-m-d');

// 1. Total Visitors Today - Binago para mas accurate (naghahanap ng records ngayong petsa)
$total_today_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM visitors WHERE time_in LIKE '$today%'");
$total_today = ($total_today_query) ? mysqli_fetch_assoc($total_today_query)['count'] : 0;

// 2. Currently Inside - Kinukuha lahat ng records na wala pang Time Out
$currently_inside_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM visitors WHERE status = 'INSIDE'");
$currently_inside = ($currently_inside_query) ? mysqli_fetch_assoc($currently_inside_query)['count'] : 0;

// 3. Completed Today - Binibilang yung mga nag-Time Out sa loob ng araw na ito
$completed_today_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM visitors WHERE status = 'COMPLETED' AND time_out LIKE '$today%'");
$completed_today = ($completed_today_query) ? mysqli_fetch_assoc($completed_today_query)['count'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DCDNHS GATE - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        #reader__scan_region svg { display: none !important; }
        #reader__scan_region div { border: none !important; background: transparent !important; }
        #reader video { object-fit: cover !important; }
        
        @media (max-width: 768px) {
            #sidebar { display: none !important; }
            #wrapper { display: block !important; }
            #content { width: 100% !important; padding: 10px !important; }
        }
    </style>
</head>
<body>

<div id="wrapper">
    <nav id="sidebar">
        <div class="sidebar-header text-center">
            <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
            <h6 class="mb-0 fw-bold">DCDNHS GATE</h6>
        </div>
        <ul class="list-unstyled components mt-3">
            <li class="active"><a href="#"><i class="fas fa-desktop me-2"></i> Dashboard</a></li>
            <li><a href="generate_qr.php"><i class="fas fa-id-card me-2"></i> Parent QR Gen</a></li>
            <li><a href="export_reports.php"><i class="fas fa-file-export me-2"></i> Export Logs</a></li>
            <li class="mt-4 px-3">
                <button class="btn btn-sm btn-success w-100 fw-bold" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="fas fa-upload me-1"></i> Import Students
                </button>
            </li>
        </ul>
    </nav>

    <div id="content">
        <div id="stats-container">
            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="card stat-card shadow-sm bg-primary text-white h-100">
                        <div class="card-body py-3">
                            <h6 class="small text-uppercase mb-1 fw-bold">Total Visitors Today</h6>
                            <h3 class="mb-0 fw-bold" id="stat-total"><?php echo $total_today; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="card stat-card shadow-sm bg-success text-white h-100">
                        <div class="card-body py-3">
                            <h6 class="small text-uppercase mb-1 fw-bold">Currently Inside</h6>
                            <h3 class="mb-0 fw-bold" id="stat-inside"><?php echo $currently_inside; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-4">
                    <div class="card stat-card shadow-sm bg-secondary text-white h-100">
                        <div class="card-body py-3">
                            <h6 class="small text-uppercase mb-1 fw-bold">Completed Today</h6>
                            <h3 class="mb-0 fw-bold" id="stat-completed"><?php echo $completed_today; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-4">
                <div class="card mb-3 border-0 shadow-sm overflow-hidden">
                    <div class="card-header bg-primary text-white py-2 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold small"><i class="fas fa-qrcode me-2"></i> QR SCANNER</h6>
                    </div>
                    <div class="p-2 bg-dark text-white">
                        <label class="small fw-bold mb-1" style="font-size: 10px;">CHOOSE CAMERA:</label>
                        <select id="cameraSelection" class="form-select form-select-sm bg-dark text-white border-secondary mb-2"></select>
                        <label class="small fw-bold mb-1" style="font-size: 10px;">PURPOSE:</label>
                        <select id="qrPurpose" class="form-select form-select-sm bg-secondary text-white border-0">
                            <option value="STUDENT PICK-UP">STUDENT PICK-UP</option>
                            <option value="SUBMIT DOCUMENTS">SUBMIT DOCUMENTS</option>
                            <option value="MEETING WITH TEACHER">MEETING WITH TEACHER</option>
                            <option value="ENROLLMENT">ENROLLMENT</option>
                            <option value="INQUIRY">INQUIRY</option>
                        </select>
                    </div>
                    <div id="reader"></div>
                    <div class="card-footer bg-white py-1 text-center">
                        <small id="scan-result" class="text-muted" style="font-size: 10px;">Ready to scan...</small>
                    </div>
                </div>

                <div class="card border-0 shadow-sm p-3">
                    <h5 class="fw-bold mb-3 text-primary border-bottom pb-2 small">NEW MANUAL ENTRY</h5>
                    <form id="regForm" action="process_registration.php" method="POST">
                        <div class="mb-2">
                            <label class="form-label small fw-bold">VISITOR TYPE</label>
                            <select name="visitor_type" id="vType" class="form-select form-select-sm" onchange="toggleLrn()" required>
                                <option value="VISITOR">WALK-IN VISITOR</option>
                                <option value="PARENT">PARENT / GUARDIAN</option>
                            </select>
                        </div>
                        <div id="lrnGroup" class="mb-2" style="display:none;">
                            <label class="form-label small fw-bold">STUDENT LRN</label>
                            <input type="text" name="lrn" class="form-control form-control-sm border-primary" placeholder="Enter LRN">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">FULL NAME</label>
                            <input type="text" name="name" class="form-control form-control-sm text-uppercase" placeholder="JUAN DELA CRUZ" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">PURPOSE</label>
                            <select id="purposeSelect" class="form-select form-select-sm" onchange="toggleOthers()" required>
                                <option value="" selected disabled>Select Purpose...</option>
                                <option value="SUBMIT DOCUMENTS">SUBMIT DOCUMENTS</option>
                                <option value="MEETING WITH TEACHER">MEETING WITH TEACHER</option>
                                <option value="ENROLLMENT">ENROLLMENT</option>
                                <option value="OFFICIAL BUSINESS">OFFICIAL BUSINESS</option>
                                <option value="INQUIRY">INQUIRY</option>
                                <option value="OTHERS">OTHERS (SPECIFY)</option>
                            </select>
                            <input type="hidden" name="purpose" id="finalPurpose">
                        </div>
                        <div id="othersGroup" class="mb-2" style="display:none;">
                            <input type="text" id="purposeOthers" class="form-control form-control-sm border-danger" placeholder="Specify reason">
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6"><input type="text" name="plate" class="form-control form-control-sm" placeholder="PLATE NO."></div>
                            <div class="col-6"><input type="text" name="phone" class="form-control form-control-sm" placeholder="PHONE" required></div>
                        </div>
                        <button type="submit" name="register" class="btn btn-primary btn-sm w-100 fw-bold">REGISTER</button>
                    </form>
                </div>
            </div>

            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <h5 class="fw-bold mb-3 text-dark small"><i class="fas fa-stream me-2 text-primary"></i> LIVE MONITORING</h5>
                    <div class="search-box position-relative w-100 mb-3">
                        <i class="fas fa-search position-absolute text-muted" style="left: 12px; top: 10px; font-size: 12px;"></i>
                        <input type="text" id="searchInput" class="form-control form-control-sm ps-5" placeholder="Search..." onkeyup="loadMonitoringTable()">
                    </div>
                    <div class="table-responsive" id="live_table"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-2">
                <h6 class="modal-title fw-bold">Import Student Records</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="import_lrn.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body py-3">
                    <div class="alert alert-info py-2 small"><b>CSV:</b> LRN | Name | Section</div>
                    <input type="file" name="file" class="form-control form-control-sm" accept=".csv" required>
                </div>
                <div class="modal-footer py-1"><button type="submit" name="import" class="btn btn-success btn-sm fw-bold">Upload</button></div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleLrn() {
        document.getElementById('lrnGroup').style.display = (document.getElementById('vType').value === 'PARENT') ? 'block' : 'none';
    }

    function toggleOthers() {
        document.getElementById('othersGroup').style.display = (document.getElementById('purposeSelect').value === 'OTHERS') ? 'block' : 'none';
    }

    document.getElementById('regForm').onsubmit = function() {
        var s = document.getElementById('purposeSelect');
        document.getElementById('finalPurpose').value = (s.value === 'OTHERS') ? document.getElementById('purposeOthers').value.toUpperCase() : s.value;
    };

    function loadMonitoringTable() {
        let s = document.getElementById("searchInput").value;
        fetch('fetch_monitoring.php?search=' + encodeURIComponent(s))
            .then(res => res.text())
            .then(data => { document.getElementById("live_table").innerHTML = data; });
    }
    
    setInterval(loadMonitoringTable, 3000); 
    window.onload = loadMonitoringTable;

    let isLocked = false;

    function onScanSuccess(decodedText) {
        if (isLocked) return; 
        
        isLocked = true; 
        let p = document.getElementById("qrPurpose").value;
        
        fetch(`scan_handler.php?lrn=${encodeURIComponent(decodedText)}&purpose=${encodeURIComponent(p)}`)
            .then(res => res.text())
            .then(data => {
                document.getElementById('scan-result').innerHTML = `<b>${data}</b>`;
                
                // VOICE ALERT
                let speech = new SpeechSynthesisUtterance();
                if (data.includes("EXIT")) {
                    speech.text = "Goodbye! Thank you for visiting.";
                } else if (data.includes("ENTRY")) {
                    speech.text = "Welcome to DOÑA CARMEN NATIONAL HIGH SCHOOL!";
                } else {
                    speech.text = "Scan processed.";
                }
                window.speechSynthesis.speak(speech);

                // AUTO-REFRESH STATS & TABLE
                loadMonitoringTable();
                fetch(window.location.href)
                    .then(response => response.text())
                    .then(html => {
                        let parser = new DOMParser();
                        let doc = parser.parseFromString(html, 'text/html');
                        let newStats = doc.getElementById('stats-container').innerHTML;
                        document.getElementById('stats-container').innerHTML = newStats;
                    });
                
                setTimeout(() => { isLocked = false; }, 3000); 
            })
            .catch(err => {
                isLocked = false;
            });
    }

    let html5QrCode;
    Html5Qrcode.getCameras().then(devices => {
        if (devices && devices.length) {
            const sel = document.getElementById('cameraSelection');
            devices.forEach(d => {
                let opt = document.createElement('option');
                opt.value = d.id; opt.text = d.label || "Camera";
                sel.appendChild(opt);
            });
            startScanning(devices[0].id);
        }
    });

    function startScanning(id) {
        if (html5QrCode) {
            html5QrCode.stop().then(() => initScanner(id)).catch(() => initScanner(id));
        } else { initScanner(id); }
    }

    function initScanner(id) {
        html5QrCode = new Html5Qrcode("reader");
        html5QrCode.start(id, { fps: 20, qrbox: 250 }, onScanSuccess);
    }

    document.getElementById('cameraSelection').onchange = function() { startScanning(this.value); };
</script>
</body>
</html>