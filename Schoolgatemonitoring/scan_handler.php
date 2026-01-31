<?php
include 'db.php';
date_default_timezone_set('Asia/Manila');

if(isset($_GET['lrn'])) {
    $raw_qr = trim($_GET['lrn']);
    
    // 1. Hatiin ang QR data para makuha ang malinis na LRN
    $parts = explode('|', $raw_qr);
    
    // Kunin ang LRN (unang part ng QR string)
    $lrn = mysqli_real_escape_string($conn, trim($parts[0]));
    $purpose = isset($_GET['purpose']) ? mysqli_real_escape_string($conn, $_GET['purpose']) : 'VISIT';
    $now = date('Y-m-d H:i:s');

    // 2. Hanapin ang PINAKABAGONG 'INSIDE' record para sa LRN na ito
    // Dinagdag natin ang 'ORDER BY time_in DESC' para mahanap ang active status mo
    $check_query = "SELECT id, time_in, parent_name FROM visitors WHERE student_lrn = '$lrn' AND status = 'INSIDE' ORDER BY time_in DESC LIMIT 1";
    $check_result = mysqli_query($conn, $check_query);

    if($check_result && mysqli_num_rows($check_result) > 0) {
        // --- TIME OUT LOGIC ---
        $row = mysqli_fetch_assoc($check_result);
        $p_name = $row['parent_name'];
        
        // Safety lock: Dapat lumagpas muna ng 3 seconds bago maka-Time Out para iwas spam
        if((time() - strtotime($row['time_in'])) > 3) {
            $update = "UPDATE visitors SET status = 'COMPLETED', time_out = '$now' WHERE id = " . $row['id'];
            if(mysqli_query($conn, $update)) {
                echo "EXIT SUCCESS: $p_name";
            } else {
                echo "ERROR ON EXIT: " . mysqli_error($conn);
            }
        } else {
            echo "STAY: Katatapos lang i-scan. Maghintay ng 3 segundo.";
        }
    } else {
        // --- TIME IN LOGIC ---
        // Hanapin muna ang data sa students table para sa Phone at Plate
        $student_query = mysqli_query($conn, "SELECT * FROM students WHERE student_lrn = '$lrn'");
        
        if($student_query && mysqli_num_rows($student_query) > 0) {
            $s = mysqli_fetch_assoc($student_query);
            
            // Priority: QR Data > Database Data > Default text
            $p_name = !empty($parts[1]) ? strtoupper(trim($parts[1])) : (!empty($s['parent_name']) ? $s['parent_name'] : "PARENT OF ".$s['student_name']);
            $phone  = !empty($parts[2]) ? trim($parts[2]) : (!empty($s['phone_number']) ? $s['phone_number'] : "N/A");
            $plate  = !empty($parts[3]) ? strtoupper(trim($parts[3])) : (!empty($s['plate_number']) ? $s['plate_number'] : "N/A");

            $insert = "INSERT INTO visitors (visitor_type, parent_name, student_lrn, purpose, phone_number, plate_number, time_in, status) 
                       VALUES ('PARENT', '$p_name', '$lrn', '$purpose', '$phone', '$plate', '$now', 'INSIDE')";
            
            if(mysqli_query($conn, $insert)) {
                echo "ENTRY SUCCESS: $p_name";
            }
        } else {
            // Lalabas ito kung yung LRN sa QR ay wala sa 'students' table mo
            echo "ERROR: Student LRN ($lrn) not found in records.";
        }
    }
}
?>