<?php
// I-save ito bilang process_action.php
include 'db.php';
date_default_timezone_set('Asia/Manila');

if (isset($_GET['id'])) {
    // Linisin ang ID para sa security
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $now = date('Y-m-d H:i:s');

    // I-update ang status sa COMPLETED at itala ang time_out
    $sql = "UPDATE visitors SET 
            status = 'COMPLETED', 
            time_out = '$now' 
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        // Matagumpay ang update, babalik sa dashboard
        header("Location: monitoring.php?status=success_timeout");
        exit();
    } else {
        // Kung may error sa database
        die("Error updating record: " . mysqli_error($conn));
    }
} else {
    // Kung walang ID na nakuha, balik sa dashboard
    header("Location: monitoring.php");
    exit();
}
?>