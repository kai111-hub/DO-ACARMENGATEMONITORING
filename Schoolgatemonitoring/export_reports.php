<?php 
include 'db.php'; 

// Filters - PINANATILI ANG IYONG LOGIC
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';

// Main Query - PINANATILI ANG IYONG QUERY
$query = "SELECT v.*, s.student_name, s.section FROM visitors v 
          LEFT JOIN students s ON v.student_lrn = s.student_lrn WHERE 1=1";

if(!empty($search)) {
    $query .= " AND (v.parent_name LIKE '%$search%' OR v.student_lrn LIKE '%$search%' OR v.plate_number LIKE '%$search%')";
}
if(!empty($from_date) && !empty($to_date)) {
    $query .= " AND DATE(v.time_in) BETWEEN '$from_date' AND '$to_date'";
}
$query .= " ORDER BY v.time_in DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DCDNHS - Gate Logs Archive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div id="wrapper">
    <nav id="sidebar">
        <div class="sidebar-header text-center">
            <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
            <h6 class="mb-0 fw-bold">DCDNHS GATE</h6>
        </div>
        <ul class="list-unstyled components mt-3">
            <li>
                <a href="monitoring.php"><i class="fas fa-desktop me-2"></i> Live Monitoring</a>
            </li>
            <li>
                <a href="generate_qr.php"><i class="fas fa-qrcode me-2"></i> QR Generator</a>
            </li>
            <li class="active">
                <a href="export_reports.php"><i class="fas fa-file-archive me-2"></i> Logs Archive</a>
            </li>
        </ul>
    </nav>

    <div id="content">
        <div class="container-fluid">
            
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Visitor Logs Archive</h4>
                    <p class="text-muted small">Review historical entry data.</p>
                </div>
                <a href="download_excel.php?search=<?php echo urlencode($search); ?>&from_date=<?php echo $from_date; ?>&to_date=<?php echo $to_date; ?>" 
                   class="btn btn-success fw-bold px-4 shadow-sm">
                    <i class="fas fa-file-excel me-2"></i> EXPORT TO EXCEL
                </a>
            </div>

            <div class="card border-0 shadow-sm p-4 mb-4">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Search Details</label>
                        <input type="text" name="search" class="form-control" value="<?php echo htmlspecialchars($search); ?>" placeholder="Name, LRN, or Plate">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" class="form-control" value="<?php echo $from_date; ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-control" value="<?php echo $to_date; ?>">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="fas fa-filter me-2"></i> Filter
                        </button>
                    </div>
                </form>
            </div>

            <div class="table-container shadow-sm">
                <div class="mb-3">
                    <span class="badge bg-soft-primary text-primary px-3 py-2">
                        Found <?php echo mysqli_num_rows($result); ?> records
                    </span>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Visitor</th>
                                <th>Student</th>
                                <th>Purpose</th>
                                <th>Plate</th>
                                <th>Phone</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td data-label="Date & Time" class="small fw-bold">
                                    <?php echo date('M d, Y h:i A', strtotime($row['time_in'])); ?>
                                </td>
                                <td data-label="Visitor" class="fw-bold text-uppercase"><?php echo $row['parent_name']; ?></td>
                                <td data-label="Student">
                                    <div class="fw-bold"><?php echo $row['student_name']; ?></div>
                                    <small class="text-muted"><?php echo $row['section']; ?></small>
                                </td>
                                <td data-label="Purpose" class="small fw-bold text-primary"><?php echo $row['purpose']; ?></td>
                                <td data-label="Plate"><?php echo $row['plate_number'] ?: '---'; ?></td>
                                <td data-label="Phone"><?php echo $row['phone_number'] ?: '---'; ?></td>
                                <td data-label="Status">
                                    <span class="badge <?php echo $row['status']=='INSIDE' ? 'badge-inside' : 'badge-completed'; ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>