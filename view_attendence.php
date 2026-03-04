<?php include 'header.php'; ?>

<div class="card shadow">
    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="bi bi-calendar-check"></i> Attendance Records</h4>
        <span class="badge bg-light text-dark">
            <i class="bi bi-clock-history"></i> View All Records
        </span>
    </div>
    
    <div class="card-body">
        <!-- Filter Section -->
        <div class="card mb-4 border-primary">
            <div class="card-body">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Filter by Date</label>
                        <input type="date" class="form-control" name="filter_date" 
                               value="<?php echo isset($_GET['filter_date']) ? $_GET['filter_date'] : ''; ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-filter"></i> Apply Filter
                        </button>
                    </div>
                    <div class="col-md-2">
                        <a href="view_attendence.php" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-clockwise"></i> Reset
                        </a>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="btn-group">
                            <a href="mark_attendence.php" class="btn btn-success">
                                <i class="bi bi-calendar-plus"></i> Mark Today's Attendance
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Statistics -->
        <?php
        $today = date('Y-m-d');
        $today_stats = mysqli_fetch_assoc(mysqli_query($conn, 
            "SELECT 
             SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present,
             SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent,
             SUM(CASE WHEN status = 'Leave' THEN 1 ELSE 0 END) as leave_days
             FROM attendance WHERE date = '$today'"));
        ?>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-success border-3">
                    <div class="card-body text-center">
                        <h5 class="card-title text-success">Today's Present</h5>
                        <h2 class="display-5 text-success"><?php echo $today_stats['present'] ?? 0; ?></h2>
                        <i class="bi bi-check-circle-fill fs-1 text-success opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-danger border-3">
                    <div class="card-body text-center">
                        <h5 class="card-title text-danger">Today's Absent</h5>
                        <h2 class="display-5 text-danger"><?php echo $today_stats['absent'] ?? 0; ?></h2>
                        <i class="bi bi-x-circle-fill fs-1 text-danger opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-warning border-3">
                    <div class="card-body text-center">
                        <h5 class="card-title text-warning">Today's Leave</h5>
                        <h2 class="display-5 text-warning"><?php echo $today_stats['leave_days'] ?? 0; ?></h2>
                        <i class="bi bi-info-circle-fill fs-1 text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-primary border-3">
                    <div class="card-body text-center">
                        <h5 class="card-title text-primary">Total Records</h5>
                        <h2 class="display-5 text-primary">
                            <?php
                            $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM attendance"))['total'];
                            echo $total;
                            ?>
                        </h2>
                        <i class="bi bi-database-fill fs-1 text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Attendance Records Table -->
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Intern ID</th>
                        <th>Name</th>
                        <th>Institute</th>
                        <th>Status</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $filter = "";
                    if(isset($_GET['filter_date']) && !empty($_GET['filter_date'])) {
                        $filter_date = $_GET['filter_date'];
                        $filter = " WHERE a.date = '$filter_date'";
                    }

                    $sql = "SELECT a.*, i.name, i.institute 
                            FROM attendance a 
                            JOIN interns i ON a.intern_id = i.intern_id 
                            $filter 
                            ORDER BY a.date DESC 
                            LIMIT 50";

                    $result = mysqli_query($conn, $sql);

                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $status_badge = '';
                            if($row['status'] == 'Present') {
                                $status_badge = '<span class="badge bg-success"><i class="bi bi-check-circle"></i> Present</span>';
                            } elseif($row['status'] == 'Absent') {
                                $status_badge = '<span class="badge bg-danger"><i class="bi bi-x-circle"></i> Absent</span>';
                            } else {
                                $status_badge = '<span class="badge bg-warning"><i class="bi bi-info-circle"></i> Leave</span>';
                            }
                            
                            echo "<tr>
                                    <td>
                                        <div class='fw-bold'>" . $row['date'] . "</div>
                                        <small class='text-muted'>" . date('l', strtotime($row['date'])) . "</small>
                                    </td>
                                    <td>
                                        <span class='badge bg-secondary'>#" . $row['intern_id'] . "</span>
                                    </td>
                                    <td>
                                        <div class='fw-bold'>" . htmlspecialchars($row['name']) . "</div>
                                        <a href='intern_report.php?id=" . $row['intern_id'] . "' class='text-decoration-none'>
                                            <small><i class='bi bi-person-lines-fill'></i> View Profile</small>
                                        </a>
                                    </td>
                                    <td>" . htmlspecialchars($row['institute']) . "</td>
                                    <td>$status_badge</td>
                                    
                                  </tr>";
                        }
                    } else {
                        echo "<tr>
                                <td colspan='6' class='text-center py-5'>
                                    <div class='text-muted'>
                                        <i class='bi bi-calendar-x display-4'></i><br>
                                        No attendance records found.
                                        <div class='mt-3'>
                                            <a href='mark_attendance.php' class='btn btn-primary'>
                                                <i class='bi bi-calendar-plus'></i> Mark First Attendance
                                            </a>
                                        </div>
                                    </div>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted">
                Showing latest 50 records
            </div>
            <div>
                <a href="report_attendance.php" class="btn btn-outline-info">
                    <i class="bi bi-file-text"></i> View Detailed Report
                </a>
            </div>
        </div>
    </div>
    
    <div class="card-footer bg-light">
        <div class="row">
            <div class="col-md-6">
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i> 
                    Attendance records are stored permanently. Use filters to find specific records.
                </small>
            </div>
            <div class="col-md-6 text-end">
                <a href="index.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-house"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for editing -->
<script>
function editAttendance(internId, date) {
    if(confirm('Change attendance status for this date?')) {
        window.location.href = 'mark_attendance.php?edit=' + internId + '&date=' + date;
    }
}
</script>

