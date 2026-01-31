<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>GATE REGISTRATION</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function toggleFields(type) {
            document.getElementById('lrn_field').style.display = (type === 'PARENT') ? 'block' : 'none';
        }
    </script>
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm mb-3">
                <h6>IMPORT STUDENT LRN (CSV)</h6>
                <form action="import_lrn.php" method="post" enctype="multipart/form-data">
                    <input type="file" name="file" class="form-control mb-2" accept=".csv" required>
                    <button type="submit" name="import" class="btn btn-sm btn-success w-100">UPLOAD RECORDS</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-dark text-white text-center"><h5>GATE ENTRY REGISTRATION</h5></div>
                <div class="card-body">
                    <form action="process_registration.php" method="POST">
                        <div class="mb-3">
                            <label class="fw-bold">SELECT TYPE:</label>
                            <select name="visitor_type" class="form-select" onchange="toggleFields(this.value)" required>
                                <option value="VISITOR">WALK-IN VISITOR</option>
                                <option value="PARENT">PARENT / GUARDIAN</option>
                            </select>
                        </div>
                        <div id="lrn_field" style="display:none;" class="mb-3">
                            <label class="fw-bold text-primary">ENTER STUDENT LRN:</label>
                            <input type="text" name="lrn" class="form-control border-primary">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">NAME:</label>
                                <input type="text" name="name" class="form-control" style="text-transform:uppercase" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">PHONE NUMBER:</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">PURPOSE:</label>
                            <select name="purpose" class="form-select" required>
                                <option value="PICK-UP">PICK-UP STUDENT</option>
                                <option value="MEET TEACHER">MEET TEACHER</option>
                                <option value="OFFICE">OFFICE TRANSACTION</option>
                                <option value="OTHERS">OTHERS (WALK-IN)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">PLATE NUMBER:</label>
                            <input type="text" name="plate" class="form-control" style="text-transform:uppercase">
                        </div>
                        <button type="submit" name="register" class="btn btn-dark w-100">REGISTER & GENERATE QR</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>