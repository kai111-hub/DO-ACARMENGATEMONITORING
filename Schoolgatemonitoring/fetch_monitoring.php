<?php
include 'db.php';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// QUERY FIX: Siniguro nating lalabas ang records kahit wala ang LRN sa 'students' table gamit ang COALESCE
$query = "SELECT v.*, s.student_name, s.section, s.parent_name AS student_db_parent 
          FROM visitors v 
          LEFT JOIN students s ON v.student_lrn = s.student_lrn 
          WHERE (v.parent_name LIKE '%$search%' 
          OR v.student_lrn LIKE '%$search%' 
          OR s.student_name LIKE '%$search%'
          OR s.parent_name LIKE '%$search%')
          AND DATE(v.time_in) = CURDATE()
          ORDER BY v.id DESC";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}

echo '<table class="table table-hover align-middle shadow-sm" style="border-radius: 12px; overflow: hidden;">';
echo '<thead class="table-dark">
        <tr>
            <th>TYPE</th>
            <th>INFO</th>
            <th>PURPOSE</th>
            <th>LOGS</th>
            <th>VEHICLE</th>
            <th>STATUS</th>
            <th>ACTION</th>
        </tr>
      </thead>
      <tbody>';

if(mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        
        // LOGIC FIX: Kung walang name sa students table, gamitin ang name na galing sa QR scan record
        $displayName = (!empty($row['student_db_parent'])) ? $row['student_db_parent'] : $row['parent_name'];
        
        // COLOR FIX: Green kung Inside, Orange/Yellow kung Completed
        $statusBadge = ($row['status'] == 'INSIDE') ? 'bg-success' : 'bg-warning text-dark';
        
        $action = ($row['status'] == 'INSIDE') ? 
            ($row['visitor_type'] == 'VISITOR' ? 
                "<a href='process_action.php?id=".$row['id']."&action=out' class='btn btn-danger btn-sm w-100 fw-bold'>TIME OUT</a>" : 
                "<span class='badge bg-info text-dark d-block fw-bold' style='font-size: 10px;'>RE-SCAN TO OUT</span>") : 
            "<i class='fas fa-check-circle text-success'></i> DONE";

        echo "<tr>
                <td data-label='TYPE'><span class='badge ".($row['visitor_type']=='PARENT'?'bg-primary':'bg-secondary')."'>{$row['visitor_type']}</span></td>
                <td data-label='INFO'>
                    <b class='text-uppercase d-block'>" . htmlspecialchars($displayName) . "</b>
                    <small class='text-muted' style='font-size: 10px;'>
                        <i class='fas fa-user-grad me-1'></i>Student: ".($row['student_name'] ?? 'NOT FOUND')." | 
                        <i class='fas fa-door-open ms-1 me-1'></i>Section: ".($row['section'] ?? '---')."
                    </small>
                </td>
                <td data-label='PURPOSE'><span class='text-primary fw-bold small text-uppercase'>".htmlspecialchars($row['purpose'])."</span></td>
                <td data-label='LOGS' class='small text-nowrap'>
                    <span class='text-success'><i class='fas fa-sign-in-alt me-1'></i>{$row['time_in']}</span><br>
                    <span class='text-danger'><i class='fas fa-sign-out-alt me-1'></i>".($row['time_out'] ?: '---')."</span>
                </td>
                <td data-label='VEHICLE' class='small'>
                    <i class='fas fa-car-side me-1'></i>Plate: ".($row['plate_number'] ?: 'N/A')."<br>
                    <i class='fas fa-phone me-1'></i>Phone: ".($row['phone_number'] ?: 'N/A')."
                </td>
                <td data-label='STATUS'><span class='badge $statusBadge px-3'>{$row['status']}</span></td>
                <td data-label='ACTION'>$action</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='7' class='text-center py-4 text-muted'>No scans found today.</td></tr>";
}
echo '</tbody></table>';
?>