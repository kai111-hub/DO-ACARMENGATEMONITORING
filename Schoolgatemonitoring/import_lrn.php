<?php
include 'db.php';

if (isset($_POST['import'])) {
    $filename = $_FILES['file']['tmp_name'];

    if ($_FILES['file']['size'] > 0) {
        $file = fopen($filename, "r");
        
        // Laktawan ang unang row kung ito ay header (LRN, Name, Section)
        fgetcsv($file); 

        $successCount = 0;
        $errorCount = 0;

        while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
            // Siguraduhin na may laman ang columns bago i-insert
            if(!isset($column[0]) || !isset($column[1])) continue;

            $lrn = mysqli_real_escape_string($conn, $column[0]);
            $name = mysqli_real_escape_string($conn, $column[1]);
            $section = mysqli_real_escape_string($conn, $column[2]);

            // INSERT query gamit ang bagong column name: student_lrn
            $sql = "INSERT INTO students (student_lrn, student_name, section) 
                    VALUES ('$lrn', '$name', '$section') 
                    ON DUPLICATE KEY UPDATE student_name='$name', section='$section'";
            
            if (mysqli_query($conn, $sql)) {
                $successCount++;
            } else {
                $errorCount++;
            }
        }
        
        fclose($file);
        // I-redirect pabalik sa dashboard na may result message
        header("Location: monitoring.php?imported=$successCount&errors=$errorCount");
        exit();
    }
}
?>