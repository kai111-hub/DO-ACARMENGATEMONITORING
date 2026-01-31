<?php
include 'db.php';
date_default_timezone_set('Asia/Manila');

if(isset($_POST['register'])) {
    $type = mysqli_real_escape_string($conn, $_POST['visitor_type']);
    $name = strtoupper(mysqli_real_escape_string($conn, $_POST['name']));
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $purpose = mysqli_real_escape_string($conn, $_POST['purpose']);
    $plate = strtoupper(mysqli_real_escape_string($conn, $_POST['plate']));
    $now = date('Y-m-d H:i:s');

    $sql = "INSERT INTO visitors (visitor_type, parent_name, phone_number, purpose, plate_number, time_in, status) 
            VALUES ('$type', '$name', '$phone', '$purpose', '$plate', '$now', 'INSIDE')";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: monitoring.php?success=1");
        exit();
    }
}
?>