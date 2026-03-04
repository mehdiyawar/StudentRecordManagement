<?php include 'header.php'; ?>

<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0"><i class="bi bi-calendar-check"></i> Attendance Report</h4>
    </div>
    
    <div class="card-body">
        <!-- Filters -->
        <div class="card mb-4 border-info">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-filter"></i> Select Period</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Month</label>
                        <input type="month" name="month" class="form-control" 
                               value="<?php echo isset($_GET['month']) ? $_GET['month'] : date('Y-m'); ?>" required>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label">Institute</label>
                        <select name="institute" class="form-select">
                            <option value="">All Institutes</option>
                            <?php
                            $inst_sql = "SELECT DISTINCT institute FROM interns ORDER BY institute";
                            $inst_result = mysqli_query($conn, $inst_sql);
                            while($inst = mysqli_fetch_assoc($inst_result)) {
                                $selected = (isset($_GET['institute']) && $_GET['institute'] == $inst['institute']) ? 'selected' : '';
                                echo "<option value='" . $inst['institute'] . "' $selected>" . $inst['institute'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-calendar-week"></i> Generate Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <?php
        if(isset($_GET['month'])) {
            $month = $_GET['month'];
            $institute_filter = isset($_GET['institute']) ? $_GET['institute'] : '';
            
            // Get month name
            $month_name = date('F Y', strtotime($month . '-01'));
            $start_date = $month . '-01';
            $end_date = date('Y-m-t', strtotime($start_date));
            
            echo "<div class='alert alert-info'>
                    <h5><i class='bi bi-calendar'></i> Attendance Report for: $month_name</h5>
                  </div>";
            
            // Get interns
            $intern_sql = "SELECT * FROM interns";
            if(!empty($institute_filter)) {
                $intern_sql .= " WHERE institute = '" . mysqli_real_escape_string($conn, $institute_filter) . "'";
            }
            $intern_sql .= " ORDER BY name";
            
            $intern_result = mysqli_query($conn, $intern_sql);
            $total_interns = mysqli_num_rows($intern_result);
            
            if($total_interns > 0) {
                ?>
                <!-- Summary Statistics -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <h5 class="text-primary">Total Interns</h5>
                                <h2 class="display-5 text-primary"><?php echo $total_interns; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <h5 class="text-success">Working Days</h5>
                                <h2 class="display-5 text-success">
                                    <?php
                                    // Calculate working days in month (excluding weekends)
                                    $working_days = 0;
                                    $current = strtotime($start_date);
                                    $last = strtotime($end_date);
                                    
                                    while($current <= $last) {
                                        $day = date('N', $current);
                                        if($day < 6) { // 6=Saturday, 7=Sunday
                                            $working_days++;
                                        }
                                        $current = strtotime('+1 day', $current);
                                    }
                                    echo $working_days;
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-warning">
                            <div class="card-body text-center">
                                <h5 class="text-warning">Total Present</h5>
                                <h2 class="display-5 text-warning">
                                    <?php
                                    $total_present = mysqli_fetch_assoc(mysqli_query($conn, 
                                        "SELECT SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present
                                         FROM attendance 
                                         WHERE date BETWEEN '$start_date' AND '$end_date'"))['present'] ?? 0;
                                    echo $total_present;
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-info">
                            <div class="card-body text-center">
                                <h5 class="text-info">Attendance %</h5>
                                <h2 class="display-5 text-info">
                                    <?php
                                    $total_entries = mysqli_fetch_assoc(mysqli_query($conn, 
                                        "SELECT COUNT(*) as total FROM attendance 
                                         WHERE date BETWEEN '$start_date' AND '$end_date'"))['total'] ?? 0;
                                    
                                    $attendance_percent = ($total_entries > 0 && $working_days > 0) ? 
                                        round(($total_present / ($total_interns * $working_days)) * 100, 1) : 0;
                                    echo $attendance_percent . '%';
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Detailed Report -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Intern Name</th>
                                <th>Institute</th>
                                <th>Present Days</th>
                                <th>Absent Days</th>
                                <th>Leave Days</th>
                                <th>Total Days</th>
                                <th>Attendance %</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total_present_all = 0;
                            $total_absent_all = 0;
                            $total_leave_all = 0;
                            $total_days_all = 0;
                            
                            while($intern = mysqli_fetch_assoc($intern_result)) {
                                $intern_id = $intern['intern_id'];
                                
                                // Get attendance stats
                                $att_sql = "SELECT 
                                            COUNT(*) as total_days,
                                            SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present,
                                            SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent,
                                            SUM(CASE WHEN status = 'Leave' THEN 1 ELSE 0 END) as leave_days
                                            FROM attendance 
                                            WHERE intern_id = $intern_id 
                                            AND date BETWEEN '$start_date' AND '$end_date'";
                                
                                $att_result = mysqli_query($conn, $att_sql);
                                $att = mysqli_fetch_assoc($att_result);
                                
                                $present = $att['present'] ?? 0;
                                $absent = $att['absent'] ?? 0;
                                $leave = $att['leave_days'] ?? 0;
                                $total_days = $att['total_days'] ?? 0;
                                
                                $attendance_percent = ($total_days > 0) ? round(($present / $total_days) * 100, 1) : 0;
                                
                                // Status color
                                if($attendance_percent >= 90) {
                                    $status_color = 'success';
                                    $status_text = 'Excellent';
                                } elseif($attendance_percent >= 75) {
                                    $status_color = 'info';
                                    $status_text = 'Good';
                                } elseif($attendance_percent >= 60) {
                                    $status_color = 'warning';
                                    $status_text = 'Average';
                                } else {
                                    $status_color = 'danger';
                                    $status_text = 'Poor';
                                }
                                
                                echo "<tr>
                                        <td>
                                            <strong>" . htmlspecialchars($intern['name']) . "</strong><br>
                                            <small>ID: #" . $intern['intern_id'] . "</small>
                                        </td>
                                        <td>" . htmlspecialchars($intern['institute']) . "</td>
                                        <td class='text-success fw-bold'>$present</td>
                                        <td class='text-danger'>$absent</td>
                                        <td class='text-warning'>$leave</td>
                                        <td>$total_days</td>
                                        <td>
                                            <div class='progress' style='height: 20px;'>
                                                <div class='progress-bar bg-$status_color' 
                                                     role='progressbar' 
                                                     style='width: $attendance_percent%'>
                                                    $attendance_percent%
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class='badge bg-$status_color'>$status_text</span>
                                        </td>
                                      </tr>";
                                
                                $total_present_all += $present;
                                $total_absent_all += $absent;
                                $total_leave_all += $leave;
                                $total_days_all += $total_days;
                            }
                            
                            // Total row
                            $overall_percent = ($total_days_all > 0) ? round(($total_present_all / $total_days_all) * 100, 1) : 0;
                            ?>
                        </tbody>
                        <tfoot class="table-secondary fw-bold">
                            <tr>
                                <td colspan="2">TOTAL</td>
                                <td class="text-success"><?php echo $total_present_all; ?></td>
                                <td class="text-danger"><?php echo $total_absent_all; ?></td>
                                <td class="text-warning"><?php echo $total_leave_all; ?></td>
                                <td><?php echo $total_days_all; ?></td>
                                <td>
                                    <div class='progress' style='height: 25px;'>
                                        <div class='progress-bar bg-primary' 
                                             role='progressbar' 
                                             style='width: <?php echo $overall_percent; ?>%'>
                                            <?php echo $overall_percent; ?>%
                                        </div>
                                    </div>
                                </td>
                                <td>Overall</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <!-- Export Options -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-download"></i> Export Report</h5>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary" onclick="window.print()">
                                <i class="bi bi-printer"></i> Print Report
                            </button>
                            <a href="export_csv.php?type=attendance&month=<?php echo $month; ?>" class="btn btn-success">
                                <i class="bi bi-file-excel"></i> Export to CSV
                            </a>
                            <a href="export_pdf.php?type=attendance&month=<?php echo $month; ?>" class="btn btn-danger">
                                <i class="bi bi-file-pdf"></i> Export to PDF
                            </a>
                        </div>
                    </div>
                </div>
                <?php
            } else {
                echo "<div class='alert alert-warning text-center py-5'>
                        <i class='bi bi-people display-4'></i><br>
                        <h4>No interns found</h4>
                        <p>There are no interns for the selected criteria.</p>
                      </div>";
            }
        } else {
            echo "<div class='alert alert-info text-center py-5'>
                    <i class='bi bi-calendar-check display-4'></i><br>
                    <h4>Select Month to Generate Report</h4>
                    <p>Please select a month and click 'Generate Report' to view attendance data.</p>
                  </div>";
        }
        ?>
    </div>
    
    <div class="card-footer">
        <small class="text-muted">
            <i class="bi bi-clock"></i> Report generated on: <?php echo date('F d, Y h:i A'); ?>
        </small>
    </div>
</div>
