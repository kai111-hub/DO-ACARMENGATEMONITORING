<?php
include 'db.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';

$filename = "Gate_Logs_" . ($from_date ?: date('Y-m-d')) . ".xls";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");

$query = "SELECT v.*, s.student_name, s.section FROM visitors v 
          LEFT JOIN students s ON v.student_lrn = s.student_lrn WHERE 1=1";

if(!empty($search)) { $query .= " AND (v.parent_name LIKE '%$search%' OR v.student_lrn LIKE '%$search%')"; }
if(!empty($from_date) && !empty($to_date)) { $query .= " AND DATE(v.time_in) BETWEEN '$from_date' AND '$to_date'"; }
$query .= " ORDER BY v.time_in DESC";

$result = mysqli_query($conn, $query);

// Excel Column Headers
echo "DATE_TIME_IN\tPARENT_NAME\tSTUDENT_NAME\tSECTION\tPURPOSE\tPLATE_NO\tPHONE\tSTATUS\n";

while($row = mysqli_fetch_assoc($result)) {
    echo $row['time_in'] . "\t" . 
         $row['parent_name'] . "\t" . 
         $row['student_name'] . "\t" . 
         $row['section'] . "\t" . 
         $row['purpose'] . "\t" . 
         $row['plate_number'] . "\t" . 
         $row['phone_number'] . "\t" . 
         $row['status'] . "\n";
}
exit;
?>