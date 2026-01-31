<?php
include 'db.php';

// Siguraduhin na may ID na galing sa URL
if(!isset($_GET['id'])) {
    die("Error: No ID provided.");
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Updated Query: Gagamit tayo ng LEFT JOIN para gumana kahit walang LRN (Walk-in Visitor)
$sql = "SELECT v.*, s.student_name 
        FROM visitors v 
        LEFT JOIN students s ON v.student_lrn = s.lrn 
        WHERE v.id = '$id'";

$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

// Kung walang nahanap na record, itigil ang script
if(!$data) {
    die("Error: Record not found in database.");
}

// Configuration para sa QR Code
$server_ip = "192.168.1.15"; // Palitan ito ng iyong Static IP
$qr_link = "http://$server_ip/Gate/scan_handler.php?id=$id";
$badge_color = ($data['visitor_type'] == 'PARENT') ? '#1a5928' : '#343a40';
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $data['visitor_type']; ?> PASS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Inter', sans-serif; }
        .pass-card { 
            max-width: 380px; margin: 30px auto; background: white; 
            border: 2px solid #ddd; border-radius: 15px; overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .header { background: <?php echo $badge_color; ?>; color: white; padding: 20px; text-align: center; }
        .qr-box { padding: 20px; text-align: center; background: #fff; }
        .info-box { padding: 20px; border-top: 1px dashed #ccc; text-transform: uppercase; font-size: 0.9rem; }
        .label { font-weight: 800; color: #666; font-size: 0.7rem; }
        .value { font-weight: 700; color: #111; margin-bottom: 10px; }
        @media print { .no-print { display: none; } body { background: white; } .pass-card { margin: 0; box-shadow: none; } }
    </style>
</head>
<body onload="window.print()">

    <div class="pass-card">
        <div class="header">
            <h5 class="mb-0 fw-bold"><?php echo $data['visitor_type']; ?> ENTRY PASS</h5>
            <small class="opacity-75">DCDNHS GATE MANAGEMENT</small>
        </div>

        <div class="qr-box">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=<?php echo urlencode($qr_link); ?>" alt="QR">
            <p class="mt-2 mb-0 small fw-bold">SCAN TO CHECK-IN / CHECK-OUT</p>
        </div>

        <div class="info-box">
            <div class="row">
                <div class="col-12">
                    <div class="label">NAME</div>
                    <div class="value"><?php echo $data['parent_name']; ?></div>
                </div>
                
                <?php if($data['visitor_type'] == 'PARENT'): ?>
                <div class="col-12">
                    <div class="label">STUDENT</div>
                    <div class="value"><?php echo $data['student_name']; ?></div>
                </div>
                <div class="col-6">
                    <div class="label">LRN</div>
                    <div class="value"><?php echo $data['student_lrn']; ?></div>
                </div>
                <?php endif; ?>

                <div class="col-6 <?php echo ($data['visitor_type'] == 'VISITOR') ? 'col-12' : ''; ?>">
                    <div class="label">PURPOSE</div>
                    <div class="value text-primary"><?php echo $data['purpose']; ?></div>
                </div>

                <div class="col-6">
                    <div class="label">PLATE NO.</div>
                    <div class="value"><?php echo !empty($data['plate_number']) ? $data['plate_number'] : 'N/A'; ?></div>
                </div>
            </div>
        </div>

        <div class="p-3 no-print text-center bg-light">
            <button onclick="window.print()" class="btn btn-dark btn-sm w-100 mb-2">PRINT PASS</button>
            <a href="monitoring.php" class="btn btn-link btn-sm text-decoration-none text-muted">BACK TO DASHBOARD</a>
        </div>
    </div>

</body>
</html>