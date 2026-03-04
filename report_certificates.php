<?php include 'header.php'; ?>

<div class="card shadow">
    <div class="card-header bg-warning text-white">
        <h4 class="mb-0"><i class="bi bi-award"></i> Certificates Report</h4>
    </div>
    
    <div class="card-body">
        <!-- Filters -->
        <div class="card mb-4 border-info">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-filter"></i> Report Filters</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Certificate Status</label>
                        <select name="status" class="form-select">
                            <option value="all" <?php echo (!isset($_GET['status']) || $_GET['status'] == 'all') ? 'selected' : ''; ?>>All Certificates</option>
                            <option value="issued" <?php echo (isset($_GET['status']) && $_GET['status'] == 'issued') ? 'selected' : ''; ?>>Issued Only</option>
                            <option value="pending" <?php echo (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : ''; ?>>Pending Only</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label">Issue Date From</label>
                        <input type="date" name="from_date" class="form-control" 
                               value="<?php echo $_GET['from_date'] ?? ''; ?>">
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label">Issue Date To</label>
                        <input type="date" name="to_date" class="form-control" 
                               value="<?php echo $_GET['to_date'] ?? ''; ?>">
                    </div>
                    
                    <div class="col-md-12 mt-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-filter"></i> Apply Filters
                            </button>
                            <a href="report_certificates.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <?php
        // Get statistics
        $total_interns = mysqli_fetch_assoc(mysqli_query($conn, 
            "SELECT COUNT(*) as total FROM interns"))['total'];
        $issued_count = mysqli_fetch_assoc(mysqli_query($conn, 
            "SELECT COUNT(*) as issued FROM interns WHERE certificate_issued = TRUE"))['issued'];
        $pending_count = $total_interns - $issued_count;
        
        // This month statistics
        $this_month = mysqli_fetch_assoc(mysqli_query($conn, 
            "SELECT COUNT(*) as monthly FROM interns 
             WHERE certificate_issued = TRUE 
             AND MONTH(issue_date) = MONTH(CURDATE()) 
             AND YEAR(issue_date) = YEAR(CURDATE())"))['monthly'];
        ?>
        
        <!-- Statistics -->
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
                        <h5 class="text-success">Certificates Issued</h5>
                        <h2 class="display-5 text-success"><?php echo $issued_count; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <h5 class="text-warning">Pending Certificates</h5>
                        <h2 class="display-5 text-warning"><?php echo $pending_count; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <h5 class="text-info">This Month</h5>
                        <h2 class="display-5 text-info"><?php echo $this_month; ?></h2>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Progress Bar -->
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Certificate Completion Progress</h5>
                <div class="progress" style="height: 30px;">
                    <div class="progress-bar bg-success" role="progressbar" 
                         style="width: <?php echo ($total_interns > 0) ? ($issued_count/$total_interns)*100 : 0; ?>%">
                        Issued: <?php echo $issued_count; ?> (<?php echo round(($issued_count/$total_interns)*100, 1); ?>%)
                    </div>
                    <div class="progress-bar bg-warning" role="progressbar" 
                         style="width: <?php echo ($total_interns > 0) ? ($pending_count/$total_interns)*100 : 0; ?>%">
                        Pending: <?php echo $pending_count; ?> (<?php echo round(($pending_count/$total_interns)*100, 1); ?>%)
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Report Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Intern Details</th>
                        <th>Internship Period</th>
                        <th>Certificate Status</th>
                        <th>Certificate Details</th>
                        <th>Issue Date</th>
                        <th>Skills Acquired</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Build query
                    $where = [];
                    if(isset($_GET['status']) && $_GET['status'] == 'issued') {
                        $where[] = "certificate_issued = TRUE";
                    } elseif(isset($_GET['status']) && $_GET['status'] == 'pending') {
                        $where[] = "certificate_issued = FALSE";
                    }
                    
                    if(isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                        $where[] = "issue_date >= '" . $_GET['from_date'] . "'";
                    }
                    
                    if(isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                        $where[] = "issue_date <= '" . $_GET['to_date'] . "'";
                    }
                    
                    $sql = "SELECT * FROM interns";
                    if(!empty($where)) {
                        $sql .= " WHERE " . implode(' AND ', $where);
                    }
                    $sql .= " ORDER BY issue_date DESC, name";
                    
                    $result = mysqli_query($conn, $sql);
                    $total = mysqli_num_rows($result);
                    
                    if($total > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            if($row['certificate_issued']) {
                                $status_badge = '<span class="badge bg-success"><i class="bi bi-check-circle"></i> Issued</span>';
                                $cert_details = '
                                    <div class="fw-bold text-primary">' . $row['certificate_id'] . '</div>
                                    <small class="text-muted">Certificate ID</small>';
                                $issue_date = '<span class="badge bg-info">' . $row['issue_date'] . '</span>';
                                $skills = '<div class="badge bg-light text-dark">' . 
                                         (strlen($row['skills_learned']) > 50 ? 
                                          substr($row['skills_learned'], 0, 50) . '...' : 
                                          $row['skills_learned']) . '</div>';
                                $action_btn = '<a href="generate_certificate.php?id=' . $row['intern_id'] . '" 
                                               class="btn btn-sm btn-success" title="View Certificate">
                                                <i class="bi bi-eye"></i> View
                                              </a>';
                            } else {
                                $status_badge = '<span class="badge bg-warning"><i class="bi bi-clock"></i> Pending</span>';
                                $cert_details = '<span class="text-muted">Not issued</span>';
                                $issue_date = '<span class="text-muted">---</span>';
                                $skills = '<span class="text-muted">---</span>';
                                $action_btn = '<a href="certificate_data.php" 
                                               class="btn btn-sm btn-primary" title="Issue Certificate">
                                                <i class="bi bi-award"></i> Issue
                                              </a>';
                            }
                            
                            echo "<tr>
                                    <td>
                                        <div class='fw-bold'>" . htmlspecialchars($row['name']) . "</div>
                                        <small>" . htmlspecialchars($row['institute']) . "</small><br>
                                        <small class='text-muted'>ID: #" . $row['intern_id'] . "</small>
                                    </td>
                                    <td>
                                        " . $row['start_date'] . " to " . $row['end_date'] . "<br>
                                        <small>" . date('M Y', strtotime($row['start_date'])) . " - " . 
                                               date('M Y', strtotime($row['end_date'])) . "</small>
                                    </td>
                                    <td>$status_badge</td>
                                    <td>$cert_details</td>
                                    <td>$issue_date</td>
                                    <td>$skills</td>
                                    <td>
                                        $action_btn
                                        <a href='intern_report.php?id=" . $row['intern_id'] . "' 
                                           class='btn btn-sm btn-info' title='View Report'>
                                            <i class=bi bi-file-text'></i>
                                        </a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr>
                                <td colspan='7' class='text-center py-4'>
                                    <i class='bi bi-award display-4 text-muted'></i><br>
                                    No certificates found matching your criteria
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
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
                    
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-footer">
        <small class="text-muted">
            <i class="bi bi-clock"></i> Report generated on: <?php echo date('F d, Y h:i A'); ?>
        </small>
    </div>
</div>

