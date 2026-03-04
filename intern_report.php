<?php include 'header.php'; 

// Check if intern ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])) {
    echo '<div class="alert alert-danger">Intern ID is required</div>';
    echo '<a href="view_interns.php" class="btn btn-primary">Go to All Interns</a>';
    include 'footer.php';
    exit();
}

$intern_id = intval($_GET['id']);

// Get intern basic info
$intern_sql = "SELECT * FROM interns WHERE intern_id = $intern_id";
$intern_result = mysqli_query($conn, $intern_sql);

if(mysqli_num_rows($intern_result) == 0) {
    echo '<div class="alert alert-danger">Intern not found</div>';
    echo '<a href="view_interns.php" class="btn btn-primary">Go to All Interns</a>';
    include 'footer.php';
    exit();
}

$intern = mysqli_fetch_assoc($intern_result);
?>

<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="bi bi-person-badge"></i> Intern Report: <?php echo htmlspecialchars($intern['name']); ?></h4>
        <div>
            <span class="badge bg-light text-dark">ID: #<?php echo $intern['intern_id']; ?></span>
            <a href="edit_intern.php?id=<?php echo $intern_id; ?>" class="btn btn-warning btn-sm ms-2">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
    </div>
    
    <div class="card-body">
        <!-- Basic Information -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Full Name:</th>
                                <td><?php echo htmlspecialchars($intern['name']); ?></td>
                            </tr>
                            <tr>
                                <th>Institute:</th>
                                <td><?php echo htmlspecialchars($intern['institute']); ?></td>
                            </tr>
                            <tr>
                                <th>Internship Period:</th>
                                <td>
                                    <?php echo $intern['start_date']; ?> to <?php echo $intern['end_date']; ?><br>
                                    <small class="text-muted">
                                        <?php 
                                        $start = strtotime($intern['start_date']);
                                        $end = strtotime($intern['end_date']);
                                        $days = ($end - $start) / (60 * 60 * 24);
                                        echo ceil($days) . ' days';
                                        ?>
                                    </small>
                                </td>
                            </tr>
                            <tr>
                                <th>Current Status:</th>
                                <td>
                                    <?php
                                    $today = date('Y-m-d');
                                    if($intern['end_date'] >= $today) {
                                        $remaining = (strtotime($intern['end_date']) - strtotime($today)) / (60 * 60 * 24);
                                        echo '<span class="badge bg-success">Active</span> (' . ceil($remaining) . ' days remaining)';
                                    } else {
                                        echo '<span class="badge bg-secondary">Completed</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="bi bi-award"></i> Certificate Status</h5>
                    </div>
                    <div class="card-body">
                        <?php if($intern['certificate_issued']): ?>
                            <div class="alert alert-success">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-check-circle-fill fs-3 me-3"></i>
                                    <div>
                                        <h5>Certificate Issued</h5>
                                        <p class="mb-1">
                                            <strong>Certificate ID:</strong> <?php echo $intern['certificate_id']; ?><br>
                                            <strong>Issue Date:</strong> <?php echo $intern['issue_date']; ?><br>
                                            <strong>Skills Learned:</strong> <?php echo $intern['skills_learned']; ?>
                                        </p>
                                        <a href="generate_certificate.php?id=<?php echo $intern_id; ?>" 
                                           class="btn btn-sm btn-success mt-2">
                                            <i class="bi bi-printer"></i> View/Print Certificate
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-clock fs-3 me-3"></i>
                                    <div>
                                        <h5>Certificate Pending</h5>
                                        <p>No certificate has been issued for this intern yet.</p>
                                        <a href="certificate_data.php" class="btn btn-sm btn-warning">
                                            <i class="bi bi-award"></i> Issue Certificate
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Attendance Summary -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Attendance Summary</h5>
            </div>
            <div class="card-body">
                <?php
                $att_sql = "SELECT 
                            COUNT(*) as total_days,
                            SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_days,
                            SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent_days,
                            SUM(CASE WHEN status = 'Leave' THEN 1 ELSE 0 END) as leave_days
                            FROM attendance WHERE intern_id = $intern_id";
                $att_result = mysqli_query($conn, $att_sql);
                $att_summary = mysqli_fetch_assoc($att_result);
                
                if($att_summary['total_days'] > 0) {
                    $attendance_rate = round(($att_summary['present_days'] / $att_summary['total_days']) * 100, 2);
                    ?>
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <h3 class="text-success"><?php echo $att_summary['present_days']; ?></h3>
                            <small class="text-muted">Present Days</small>
                        </div>
                        <div class="col-md-3 text-center">
                            <h3 class="text-danger"><?php echo $att_summary['absent_days']; ?></h3>
                            <small class="text-muted">Absent Days</small>
                        </div>
                        <div class="col-md-3 text-center">
                            <h3 class="text-warning"><?php echo $att_summary['leave_days']; ?></h3>
                            <small class="text-muted">Leave Days</small>
                        </div>
                        <div class="col-md-3 text-center">
                            <h3 class="text-primary"><?php echo $attendance_rate; ?>%</h3>
                            <small class="text-muted">Attendance Rate</small>
                        </div>
                    </div>
                    
                    <!-- Progress Bar -->
                    <div class="progress mt-3" style="height: 25px;">
                        <div class="progress-bar bg-success" style="width: <?php echo $attendance_rate; ?>%">
                            <?php echo $attendance_rate; ?>% Attendance
                        </div>
                    </div>
                    <?php
                } else {
                    echo '<p class="text-muted text-center">No attendance records found.</p>';
                }
                ?>
            </div>
        </div>
        
        <!-- Performance Evaluations -->
        <div class="card mb-4">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0"><i class="bi bi-star"></i> Performance Evaluations</h5>
            </div>
            <div class="card-body">
                <?php
                $perf_sql = "SELECT * FROM performance WHERE intern_id = $intern_id ORDER BY eval_date DESC";
                $perf_result = mysqli_query($conn, $perf_sql);
                
                if(mysqli_num_rows($perf_result) > 0) {
                    while($perf = mysqli_fetch_assoc($perf_result)) {
                        $stars = str_repeat('⭐', $perf['rating']) . str_repeat('☆', 5-$perf['rating']);
                        echo '<div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <strong>Date:</strong> ' . $perf['eval_date'] . '<br>
                                            <strong>Rating:</strong> ' . $stars . ' (' . $perf['rating'] . '/5)
                                        </div>
                                        <span class="badge bg-info">Evaluation</span>
                                    </div>
                                    <div class="mt-2">
                                        <strong>Remarks:</strong><br>
                                        ' . htmlspecialchars($perf['remarks']) . '
                                    </div>
                                </div>
                              </div>';
                    }
                } else {
                    echo '<p class="text-muted text-center">No performance evaluations yet.</p>';
                    echo '<a href="add_performance.php?intern_id=' . $intern_id . '" class="btn btn-sm btn-warning">
                            <i class="bi bi-plus-circle"></i> Add First Evaluation
                          </a>';
                }
                ?>
            </div>
        </div>
        
        <!-- Recent Attendance -->
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-calendar-week"></i> Recent Attendance (Last 10 records)</h5>
            </div>
            <div class="card-body">
                <?php
                $recent_sql = "SELECT * FROM attendance WHERE intern_id = $intern_id 
                               ORDER BY date DESC LIMIT 10";
                $recent_result = mysqli_query($conn, $recent_sql);
                
                if(mysqli_num_rows($recent_result) > 0) {
                    echo '<div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Day</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>';
                    
                    while($rec = mysqli_fetch_assoc($recent_result)) {
                        $color = '';
                        if($rec['status'] == 'Present') {
                            $color = 'success';
                        } elseif($rec['status'] == 'Absent') {
                            $color = 'danger';
                        } else {
                            $color = 'warning';
                        }
                        
                        echo '<tr>
                                <td>' . $rec['date'] . '</td>
                                <td>' . date('l', strtotime($rec['date'])) . '</td>
                                <td><span class="badge bg-' . $color . '">' . $rec['status'] . '</span></td>
                              </tr>';
                    }
                    
                    echo '</tbody></table></div>';
                } else {
                    echo '<p class="text-muted text-center">No attendance records.</p>';
                }
                ?>
            </div>
        </div>
    </div>
    
    <div class="card-footer bg-light">
        <div class="d-flex justify-content-between">
            <a href="view_interns.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to All Interns
            </a>
            <div>
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="bi bi-printer"></i> Print This Report
                </button>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>