<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DCDNHS - Parent QR Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

<div id="wrapper">
    <nav id="sidebar" class="no-print">
        <div class="sidebar-header text-center">
            <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
            <h6 class="mb-0 fw-bold">DCDNHS GATE</h6>
        </div>
        <ul class="list-unstyled components">
            <li><a href="monitoring.php"><i class="fas fa-desktop me-2"></i> Monitoring</a></li>
            <li class="active"><a href="generate_qr.php"><i class="fas fa-qrcode me-2"></i> QR Generator</a></li>
            <li><a href="export_reports.php"><i class="fas fa-file-export me-2"></i> Export Logs</a></li>
        </ul>
    </nav>

    <div id="content">
        <div class="container-fluid">
            <div class="row g-4">
                
                <div class="col-md-7 no-print">
                    <div class="card border-0 shadow-sm p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-user-graduate me-2 text-primary"></i> STUDENT DIRECTORY</h5>
                            <span class="badge bg-soft-primary text-primary px-3">Masterlist</span>
                        </div>

                        <div class="search-container mb-4">
                            <i class="fas fa-search"></i>
                            <input type="text" id="studentSearch" class="form-control" placeholder="Search by LRN or Name..." onkeyup="filterStudents()">
                        </div>
                        
                        <div class="table-responsive" style="max-height: 550px; overflow-y: auto;">
                            <table class="table table-hover align-middle" id="studentTable">
                                <thead>
                                    <tr>
                                        <th>LRN</th>
                                        <th>STUDENT NAME</th>
                                        <th class="text-center">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $res = mysqli_query($conn, "SELECT * FROM students ORDER BY student_name ASC");
                                    while($row = mysqli_fetch_assoc($res)):
                                    ?>
                                    <tr>
                                        <td class="lrn-text text-muted"><?php echo $row['student_lrn']; ?></td>
                                        <td class="fw-bold text-uppercase"><?php echo $row['student_name']; ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-dark px-3" 
                                                    onclick="prepareID('<?php echo $row['student_lrn']; ?>', '<?php echo addslashes($row['student_name']); ?>', '<?php echo addslashes($row['section']); ?>')">
                                                SELECT
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    
                    <div class="card border-0 shadow-sm p-4 mb-4 no-print" id="inputSection" style="display:none; border-left: 5px solid var(--accent) !important;">
                        <h6 class="fw-bold text-primary mb-4"><i class="fas fa-edit me-2"></i> ASSIGN GUARDIAN DETAILS</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">PARENT / GUARDIAN NAME</label>
                            <input type="text" id="parentInput" class="form-control text-uppercase" placeholder="Juan Dela Cruz">
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label">PHONE NUMBER</label>
                                <input type="text" id="phoneInput" class="form-control" placeholder="09123456789">
                            </div>
                            <div class="col-6">
                                <label class="form-label">PLATE NUMBER</label>
                                <input type="text" id="plateInput" class="form-control text-uppercase" placeholder="ABC 123">
                            </div>
                        </div>

                        <button class="btn btn-primary w-100 fw-bold py-3" onclick="generateFinalQR()">
                            <i class="fas fa-sync-alt me-2"></i> GENERATE PASS
                        </button>
                    </div>

                    <div id="idContainer" style="display:none;">
                        <div class="id-card mx-auto text-center border-0">
                            <div class="school-header text-center mb-3">
                                <h6 class="mb-0 fw-bold text-primary">DCDNHS GATE PRO</h6>
                                <div class="authorized-label mt-1">OFFICIAL GATE PASS</div>
                            </div>
                            
                            <div id="qrcode" class="my-4"></div>
                            
                            <div class="mb-3">
                                <h5 id="displayParent" class="fw-bold mb-0 text-uppercase text-dark"></h5>
                                <small class="text-muted fw-bold" style="letter-spacing: 1px;">AUTHORIZED GUARDIAN</small>
                            </div>

                            <div class="info-grid text-start mb-4">
                                <div class="mb-2">
                                    <small class="text-muted d-block" style="font-size: 0.65rem; font-weight: 700;">STUDENT NAME</small>
                                    <span id="displayStudent" class="fw-bold text-primary text-uppercase" style="font-size: 0.9rem;"></span>
                                </div>
                                <div class="row g-0">
                                    <div class="col-6">
                                        <small class="text-muted d-block" style="font-size: 0.65rem; font-weight: 700;">PHONE</small>
                                        <b id="displayPhone" style="font-size: 0.85rem;"></b>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block" style="font-size: 0.65rem; font-weight: 700;">PLATE NO.</small>
                                        <b id="displayPlate" style="font-size: 0.85rem;"></b>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-primary text-white py-2 rounded-4 mb-4">
                                <small id="displayLrn" class="fw-bold" style="letter-spacing: 2px;"></small>
                            </div>
                            
                            <div class="no-print">
                                <button class="btn btn-dark w-100 fw-bold shadow-sm py-3" onclick="window.print()">
                                    <i class="fas fa-print me-2"></i> PRINT GATE PASS
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="placeholderText" class="text-center p-5 no-print" style="border: 2px dashed #cbd5e1; border-radius: 24px;">
                        <i class="fas fa-qrcode fa-4x text-muted mb-3 opacity-25"></i>
                        <p class="text-muted small">Select a student from the directory to generate a QR Pass</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // --- LIVE SEARCH FUNCTION ---
    function filterStudents() {
        let input = document.getElementById("studentSearch");
        let filter = input.value.toUpperCase();
        let table = document.getElementById("studentTable");
        let tr = table.getElementsByTagName("tr");

        for (let i = 1; i < tr.length; i++) {
            let tdLRN = tr[i].getElementsByTagName("td")[0];
            let tdName = tr[i].getElementsByTagName("td")[1];
            if (tdLRN || tdName) {
                let txtValueLRN = tdLRN.textContent || tdLRN.innerText;
                let txtValueName = tdName.textContent || tdName.innerText;
                if (txtValueLRN.toUpperCase().indexOf(filter) > -1 || txtValueName.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }

    let currentLrn = "";
    let currentStudent = "";
    let currentSection = "";

    let qrcode = new QRCode(document.getElementById("qrcode"), {
        width: 180,
        height: 180,
        colorDark : "#0f172a",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.H
    });

    function prepareID(lrn, name, section) {
        currentLrn = lrn;
        currentStudent = name;
        currentSection = section;
        
        document.getElementById('inputSection').style.display = 'block';
        document.getElementById('idContainer').style.display = 'none';
        document.getElementById('placeholderText').style.display = 'none';
        
        document.getElementById('parentInput').value = "";
        document.getElementById('phoneInput').value = "";
        document.getElementById('plateInput').value = "";
        document.getElementById('parentInput').focus();
    }

    function generateFinalQR() {
        let parentName = document.getElementById('parentInput').value.trim().toUpperCase();
        let phone = document.getElementById('phoneInput').value.trim();
        let plate = document.getElementById('plateInput').value.trim().toUpperCase();
        
        if(parentName === "" || phone === "") {
            alert("Please provide Parent Name and Phone Number.");
            return;
        }

        document.getElementById('idContainer').style.display = 'block';
        document.getElementById('displayParent').innerText = parentName;
        document.getElementById('displayStudent').innerText = currentStudent;
        document.getElementById('displayLrn').innerText = currentLrn;
        document.getElementById('displayPhone').innerText = phone;
        document.getElementById('displayPlate').innerText = plate !== "" ? plate : "N/A";
        
        let qrData = currentLrn + "|" + parentName + "|" + phone + "|" + plate;
        qrcode.clear();
        qrcode.makeCode(qrData); 

        if(window.innerWidth < 768) {
            document.getElementById('idContainer').scrollIntoView({ behavior: 'smooth' });
        }
    }
</script>

</body>
</html>