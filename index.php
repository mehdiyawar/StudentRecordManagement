<?php include 'header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow">
            <div class="card-body text-center py-4">
                <h1 class="display-5 text-primary">🎓 Welcome to Intern Management System</h1>
                <p class="lead text-muted">Manage interns, attendance, performance, and certificates efficiently</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-primary shadow-sm">
            <div class="card-body text-center">
                <h2 class="display-4 text-primary">
                    <?php
                    $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM interns"))['total'];
                    echo $total;
                    ?>
                </h2>
                <h5 class="card-title text-muted">Total Interns</h5>
                <i class="bi bi-people display-6 text-primary opacity-50"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-success shadow-sm">
            <div class="card-body text-center">
                <h2 class="display-4 text-success">
                    <?php
                    $today = date('Y-m-d');
                    $present = mysqli_fetch_assoc(mysqli_query($conn, 
                        "SELECT COUNT(DISTINCT intern_id) as present FROM attendance WHERE date='$today' AND status='Present'"))['present'];
                    echo $present;
                    ?>
                </h2>
                <h5 class="card-title text-muted">Today's Present</h5>
                <i class="bi bi-calendar-check display-6 text-success opacity-50"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-warning shadow-sm">
            <div class="card-body text-center">
                <h2 class="display-4 text-warning">
                    <?php
                    $issued = mysqli_fetch_assoc(mysqli_query($conn, 
                        "SELECT COUNT(*) as issued FROM interns WHERE certificate_issued = TRUE"))['issued'];
                    echo $issued;
                    ?>
                </h2>
                <h5 class="card-title text-muted">Certificates Issued</h5>
                <i class="bi bi-award display-6 text-warning opacity-50"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-info shadow-sm">
            <div class="card-body text-center">
                <h2 class="display-4 text-info">
                    <?php
                    $evaluations = mysqli_fetch_assoc(mysqli_query($conn, 
                        "SELECT COUNT(*) as evals FROM performance"))['evals'];
                    echo $evaluations;
                    ?>
                </h2>
                <h5 class="card-title text-muted">Performance Evaluations</h5>
                <i class="bi bi-star display-6 text-info opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h4>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="add_intern.php" class="btn btn-primary w-100 py-3">
                            <i class="bi bi-person-plus fs-4"></i><br>
                            Add Intern
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="mark_attendence.php" class="btn btn-success w-100 py-3">
                            <i class="bi bi-calendar-check fs-4"></i><br>
                            Mark Attendance
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="add_performance.php" class="btn btn-warning w-100 py-3">
                            <i class="bi bi-star fs-4"></i><br>
                            Add Performance
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="certificate_data.php" class="btn btn-info w-100 py-3">
                            <i class="bi bi-award fs-4"></i><br>
                            Issue Certificate
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reports Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="bi bi-file-text"></i> Reports</h4>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="intern_report.php" class="btn btn-outline-success w-100 py-3">
                            <i class="bi bi-people fs-4"></i><br>
                            Interns Report
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="report_attendance.php" class="btn btn-outline-success w-100 py-3">
                            <i class="bi bi-calendar-check fs-4"></i><br>
                            Attendance Report
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="report_certificates.php" class="btn btn-outline-success w-100 py-3">
                            <i class="bi bi-award fs-4"></i><br>
                            Certificates Report
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0"><i class="bi bi-clock-history"></i> Recent Interns</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Institute</th>
                                <th>Start Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM interns ORDER BY intern_id DESC LIMIT 5";
                            $result = mysqli_query($conn, $sql);
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                        <td>" . htmlspecialchars($row['name']) . "</td>
                                        <td>" . htmlspecialchars($row['institute']) . "</td>
                                        <td>" . $row['start_date'] . "</td>
                                      </tr>";
                            }
                            if(mysqli_num_rows($result) == 0) {
                                echo "<tr><td colspan='3' class='text-center'>No interns yet</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <a href="view_interns.php" class="btn btn-sm btn-outline-info">View All Interns</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h4 class="mb-0"><i class="bi bi-activity"></i> Recent Attendance</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Present</th>
                                <th>Absent</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT date, 
                                   SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present,
                                   SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent
                                   FROM attendance 
                                   GROUP BY date 
                                   ORDER BY date DESC 
                                   LIMIT 5";
                            $result = mysqli_query($conn, $sql);
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                        <td>" . $row['date'] . "</td>
                                        <td><span class='badge bg-success'>" . $row['present'] . "</span></td>
                                        <td><span class='badge bg-danger'>" . $row['absent'] . "</span></td>
                                      </tr>";
                            }
                            if(mysqli_num_rows($result) == 0) {
                                echo "<tr><td colspan='3' class='text-center'>No attendance records</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <a href="view_attendence.php" class="btn btn-sm btn-outline-warning">View All Attendance</a>
            </div>
        </div>
    </div>
</div>

<!-- System Info -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 bg-light">
            <div class="card-body text-center">
                <p class="mb-0 text-muted">
                    <i class="bi bi-info-circle"></i> 
                    System Status: <span class="text-success">●</span> Operational | 
                    Total Interns: <?php echo $total; ?> | 
                    Last Login: Today
                </p>
            </div>
        </div>
    </div>
</div>

