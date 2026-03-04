<?php include 'header.php'; ?>

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0"><i class="bi bi-file-text"></i> Interns Report</h4>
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
                        <label class="form-label">Institute</label>
                        <select name="institute" class="form-select">
                            <option value="">All Institutes</option>
                            <?php
                            $inst_sql = "SELECT DISTINCT institute FROM interns ORDER BY institute";
                            $inst_result = mysqli_query($conn, $inst_sql);
                            while($inst = mysqli_fetch_assoc($inst_result)) {
                                $selected = (isset($_GET['institute']) && $_GET['institute'] == $inst['institute']) ? 'selected' : '';
                                echo "<option value='" . htmlspecialchars($inst['institute']) . "' $selected>" . 
                                     htmlspecialchars($inst['institute']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" <?php echo (isset($_GET['status']) && $_GET['status'] == 'active') ? 'selected' : ''; ?>>Active Only</option>
                            <option value="completed" <?php echo (isset($_GET['status']) && $_GET['status'] == 'completed') ? 'selected' : ''; ?>>Completed Only</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-filter"></i> Generate Report
                        </button>
                    </div>
                </form>
                <div class="mt-2 text-end">
                    <a href="report_interns.php" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-clockwise"></i> Reset Filters
                    </a>
                </div>
            </div>
        </div>
        
        <?php
        // Build query
        $where = [];
        $today = date('Y-m-d');
        
        if(isset($_GET['institute']) && !empty($_GET['institute'])) {
            $where[] = "institute = '" . mysqli_real_escape_string($conn, $_GET['institute']) . "'";
        }
        
        if(isset($_GET['status']) && !empty($_GET['status'])) {
            if($_GET['status'] == 'active') {
                $where[] = "end_date >= '$today'";
            } elseif($_GET['status'] == 'completed') {
                $where[] = "end_date < '$today'";
            }
        }
        
        $sql = "SELECT * FROM interns";
        if(!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY name";
        
        $result = mysqli_query($conn, $sql);
        $total = mysqli_num_rows($result);
        
        // Get statistics
        $active_count = mysqli_fetch_assoc(mysqli_query($conn, 
            "SELECT COUNT(*) as active FROM interns WHERE end_date >= '$today'"))['active'];
        $completed_count = mysqli_fetch_assoc(mysqli_query($conn, 
            "SELECT COUNT(*) as completed FROM interns WHERE end_date < '$today'"))['completed'];
        $certified_count = mysqli_fetch_assoc(mysqli_query($conn, 
            "SELECT COUNT(*) as certified FROM interns WHERE certificate_issued = TRUE"))['certified'];
        ?>
        
        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <h5 class="text-primary">Total Interns</h5>
                        <h2 class="display-5 text-primary"><?php echo $total; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <h5 class="text-success">Active</h5>
                        <h2 class="display-5 text-success"><?php echo $active_count; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <h5 class="text-warning">Completed</h5>
                        <h2 class="display-5 text-warning"><?php echo $completed_count; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <h5 class="text-info">Certified</h5>
                        <h2 class="display-5 text-info"><?php echo $certified_count; ?></h2>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Results Alert -->
        <div class="alert alert-info d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-info-circle"></i> 
                <strong>Report Summary:</strong> Found <?php echo $total; ?> intern(s) matching your criteria
            </div>
            <div>
                <span class="badge bg-primary">Generated: <?php echo date('M d, Y'); ?></span>
            </div>
        </div>
        
        <!-- Report Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Institute</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Certificate</th>
                        <th>Days Remaining</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if($total > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $status = ($row['end_date'] >= $today) ? 
                                '<span class="badge bg-success">Active</span>' : 
                                '<span class="badge bg-secondary">Completed</span>';
                            
                            $cert_status = $row['certificate_issued'] ? 
                                '<span class="badge bg-success"><i class="bi bi-award"></i> Issued</span>' : 
                                '<span class="badge bg-warning"><i class="bi bi-clock"></i> Pending</span>';
                            
                            // Calculate days remaining
                            $days_remaining = '';
                            if($row['end_date'] >= $today) {
                                $days = (strtotime($row['end_date']) - strtotime($today)) / (60 * 60 * 24);
                                $days_remaining = '<span class="badge bg-info">' . ceil($days) . ' days</span>';
                            } else {
                                $days_remaining = '<span class="badge bg-secondary">Completed</span>';
                            }
                            
                            // Duration
                            $start_date = date('M Y', strtotime($row['start_date']));
                            $end_date = date('M Y', strtotime($row['end_date']));
                            
                            echo "<tr>
                                    <td>
                                        <span class='badge bg-dark'>#" . $row['intern_id'] . "</span>
                                    </td>
                                    <td>
                                        <strong>" . htmlspecialchars($row['name']) . "</strong>
                                    </td>
                                    <td>" . htmlspecialchars($row['institute']) . "</td>
                                    <td>
                                        <div>" . $row['start_date'] . " to " . $row['end_date'] . "</div>
                                        <small class='text-muted'>$start_date - $end_date</small>
                                    </td>
                                    <td>$status</td>
                                    <td>$cert_status</td>
                                    <td>$days_remaining</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr>
                                <td colspan='7' class='text-center py-5'>
                                    <div class='text-muted'>
                                        <i class='bi bi-people display-4'></i><br>
                                        <h5 class='mt-3'>No interns found</h5>
                                        <p>Try adjusting your filters or add new interns</p>
                                        <a href='add_intern.php' class='btn btn-primary'>
                                            <i class='bi bi-person-plus'></i> Add New Intern
                                        </a>
                                    </div>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <!-- Export Options -->
        <div class="card mt-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="bi bi-download"></i> Export Options</h5>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-3">
                    <button class="btn btn-primary px-4" onclick="window.print()">
                        <i class="bi bi-printer"></i> Print Report
                    </button>
                    
                    <a href="view_interns.php" class="btn btn-info px-4">
                        <i class="bi bi-people"></i> View in Table Format
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-footer bg-light">
        <div class="row">
            <div class="col-md-6">
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i> 
                    This report shows all interns based on your filter criteria.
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

