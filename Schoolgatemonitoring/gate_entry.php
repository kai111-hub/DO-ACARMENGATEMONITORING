<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>GATE - MANUAL VISITOR ENTRY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-secondary">
    <div class="container mt-5">
        <div class="card shadow mx-auto" style="max-width: 500px; border-top: 5px solid #198754;">
            <div class="card-header bg-white text-center text-success"><h5>GUARD: MANUAL REGISTRATION</h5></div>
            <div class="card-body bg-light">
                <form action="process_gate.php" method="POST">
                    <input type="hidden" name="type" value="WALK-IN">
                    <div class="mb-3">
                        <label class="small fw-bold">VISITOR FULL NAME</label>
                        <input type="text" name="visitor_name" class="form-control" style="text-transform:uppercase" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">PURPOSE</label>
                        <input type="text" name="purpose" class="form-control" placeholder="e.g. VISITING PRINCIPAL" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">PLATE NUMBER</label>
                        <input type="text" name="plate" class="form-control" style="text-transform:uppercase">
                    </div>
                    <button type="submit" class="btn btn-success w-100">LOG TIME-IN</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>