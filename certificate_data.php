<?php include 'header.php'; ?>

<div class="card shadow">
    <div class="card-header bg-warning text-white">
        <h4 class="mb-0"><i class="bi bi-award"></i> Certificate Management</h4>
    </div>
    
    <div class="card-body">
        <!-- Issue Certificate Form -->
        <div class="card mb-4 border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Issue New Certificate</h5>
            </div>
            <div class="card-body">
                <?php
                if(isset($_POST['issue_cert'])) {
                    $intern_id = $_POST['intern_id'];
                    $certificate_id = $_POST['certificate_id'];
                    $issue_date = $_POST['issue_date'];
                    $skills_learned = mysqli_real_escape_string($conn, $_POST['skills_learned']);
                    
                    // Auto-generate ID if empty
                    if(empty($certificate_id)) {
                        $certificate_id = "CERT-" . date('Ym') . "-" . str_pad($intern_id, 3, '0', STR_PAD_LEFT);
                    }
                    
                    $sql = "UPDATE interns SET 
                            certificate_issued = TRUE,
                            certificate_id = '$certificate_id',
                            issue_date = '$issue_date',
                            skills_learned = '$skills_learned'
                            WHERE intern_id = $intern_id";
                    
                    if(mysqli_query($conn, $sql)) {
                        echo '<div class="alert alert-success">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-check-circle-fill fs-3 me-3"></i>
                                    <div>
                                        <h5 class="mb-1">Certificate Issued Successfully!</h5>
                                        <p class="mb-0">
                                            <strong>Certificate ID:</strong> ' . $certificate_id . '<br>
                                            <strong>Issue Date:</strong> ' . $issue_date . '
                                        </p>
                                    </div>
                                </div>
                              </div>';
                    } else {
                        echo '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
                    }
                }
                ?>
                
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Select Intern *</label>
                            <select name="intern_id" class="form-select" required>
                                <option value="">-- Select Intern --</option>
                                <?php
                                $sql = "SELECT * FROM interns WHERE certificate_issued = 0 ORDER BY name";
                                $result = mysqli_query($conn, $sql);
                                $available = mysqli_num_rows($result);
                                
                                if($available > 0) {
                                    while($row = mysqli_fetch_assoc($result)) {
                                        echo "<option value='" . $row['intern_id'] . "'>" . 
                                             htmlspecialchars($row['name']) . " - " . 
                                             htmlspecialchars($row['institute']) . "</option>";
                                    }
                                } else {
                                    echo "<option value='' disabled>No interns available for certificate</option>";
                                }
                                ?>
                            </select>
                            <small class="text-muted">Available interns: <?php echo $available; ?></small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Certificate ID</label>
                            <div class="input-group">
                                <span class="input-group-text">CERT-</span>
                                <input type="text" class="form-control" name="certificate_id" 
                                       value="CERT-<?php echo date('Ym'); ?>-" 
                                       placeholder="Auto-generated if empty">
                            </div>
                            <small class="text-muted">Leave empty for auto-generation</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Issue Date *</label>
                            <input type="date" class="form-control" name="issue_date" 
                                   value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Internship Duration</label>
                            <?php
                            if(isset($_POST['intern_id'])) {
                                $intern_info = mysqli_fetch_assoc(mysqli_query($conn, 
                                    "SELECT start_date, end_date FROM interns WHERE intern_id = " . $_POST['intern_id']));
                                echo '<div class="form-control bg-light">' . 
                                     ($intern_info['start_date'] ?? '') . ' to ' . 
                                     ($intern_info['end_date'] ?? '') . '</div>';
                            } else {
                                echo '<div class="form-control bg-light">Select an intern to see duration</div>';
                            }
                            ?>
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label class="form-label">Skills Learned *</label>
                            <textarea name="skills_learned" class="form-control" rows="3" 
                                      placeholder="PHP, MySQL, Web Development, HTML, CSS, JavaScript, etc." 
                                      required></textarea>
                            <small class="text-muted">Enter skills separated by commas</small>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" name="issue_cert" class="btn btn-success px-4">
                            <i class="bi bi-award"></i> Issue Certificate
                        </button>
                        <button type="reset" class="btn btn-outline-secondary">Reset Form</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-primary">
                    <div class="card-body text-center py-3">
                        <h2 class="text-primary mb-1">
                            <?php
                            $total = mysqli_fetch_assoc(mysqli_query($conn, 
                                "SELECT COUNT(*) as total FROM interns"))['total'];
                            echo $total;
                            ?>
                        </h2>
                        <small class="text-muted">Total Interns</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body text-center py-3">
                        <h2 class="text-success mb-1">
                            <?php
                            $issued = mysqli_fetch_assoc(mysqli_query($conn, 
                                "SELECT COUNT(*) as issued FROM interns WHERE certificate_issued = TRUE"))['issued'];
                            echo $issued;
                            ?>
                        </h2>
                        <small class="text-muted">Certificates Issued</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-warning">
                    <div class="card-body text-center py-3">
                        <h2 class="text-warning mb-1">
                            <?php
                            $pending = $total - $issued;
                            echo $pending;
                            ?>
                        </h2>
                        <small class="text-muted">Pending Certificates</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-info">
                    <div class="card-body text-center py-3">
                        <h2 class="text-info mb-1">
                            <?php
                            $this_month = mysqli_fetch_assoc(mysqli_query($conn, 
                                "SELECT COUNT(*) as monthly FROM interns 
                                 WHERE certificate_issued = TRUE 
                                 AND MONTH(issue_date) = MONTH(CURDATE()) 
                                 AND YEAR(issue_date) = YEAR(CURDATE())"))['monthly'];
                            echo $this_month;
                            ?>
                        </h2>
                        <small class="text-muted">This Month</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Issued Certificates Table -->
        <div class="card border-info">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-list-check"></i> Issued Certificates</h5>
                <span class="badge bg-light text-dark">Total: <?php echo $issued; ?></span>
            </div>
            <div class="card-body">
                <?php
                $sql = "SELECT * FROM interns WHERE certificate_issued = TRUE ORDER BY issue_date DESC";
                $result = mysqli_query($conn, $sql);
                
                if(mysqli_num_rows($result) > 0) {
                    ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Certificate ID</th>
                                    <th>Intern Details</th>
                                    <th>Issue Date</th>
                                    <th>Skills</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>
                                            <td>
                                                <div class='fw-bold text-primary'>" . $row['certificate_id'] . "</div>
                                                <small class='text-muted'>#" . $row['intern_id'] . "</small>
                                            </td>
                                            <td>
                                                <div class='fw-bold'>" . htmlspecialchars($row['name']) . "</div>
                                                <small>" . htmlspecialchars($row['institute']) . "</small><br>
                                                <small class='text-muted'>" . $row['start_date'] . " to " . $row['end_date'] . "</small>
                                            </td>
                                            <td>
                                                <span class='badge bg-info'>" . $row['issue_date'] . "</span><br>
                                                <small>" . date('l', strtotime($row['issue_date'])) . "</small>
                                            </td>
                                            <td>
                                                <div class='badge bg-light text-dark mb-1'>" . 
                                                substr($row['skills_learned'], 0, 50) . "...</div>
                                            </td>
                                            <td>
                                                <div class='btn-group btn-group-sm'>
                                                    <a href='generate_certificate.php?id=" . $row['intern_id'] . "' 
                                                       class='btn btn-success' title='View/Print'>
                                                        <i class='bi bi-printer'></i>
                                                    </a>
                                                    <a href='certificate_data.php?revoke=" . $row['intern_id'] . "' 
                                                       class='btn btn-danger' 
                                                       title='Revoke'
                                                       onclick='return confirm(\"Are you sure you want to revoke this certificate?\")'>
                                                        <i class='bi bi-x-circle'></i>
                                                    </a>
                                                    <a href='intern_report.php?id=" . $row['intern_id'] . "' 
                                                       class='btn btn-info' title='View Report'>
                                                        <i class='bi bi-file-text'></i>
                                                    </a>
                                                </div>
                                            </td>
                                          </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <?php
                } else {
                    echo '<div class="text-center py-5">
                            <i class="bi bi-award display-1 text-muted"></i>
                            <h5 class="mt-3 text-muted">No certificates issued yet</h5>
                            <p class="text-muted">Issue your first certificate using the form above</p>
                          </div>';
                }
                
                // Revoke certificate
                if(isset($_GET['revoke'])) {
                    $revoke_id = $_GET['revoke'];
                    $revoke_sql = "UPDATE interns SET certificate_issued = FALSE, 
                                  certificate_id = NULL, issue_date = NULL, skills_learned = NULL 
                                  WHERE intern_id = $revoke_id";
                    mysqli_query($conn, $revoke_sql);
                    echo '<script>window.location.href = "certificate_data.php";</script>';
                }
                ?>
            </div>
        </div>
    </div>
    
    <div class="card-footer bg-light">
        <div class="row">
            <div class="col-md-6">
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i> 
                    Certificates can be revoked if needed. Revoked certificates can be re-issued.
                </small>
            </div>
            <div class="col-md-6 text-end">
                <a href="index.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-house"></i> Back to Dashboard
                </a>
                <a href="report_certificates.php" class="btn btn-outline-info btn-sm ms-2">
                    <i class="bi bi-file-text"></i> Certificates Report
                </a>
            </div>
        </div>
    </div>
</div>

