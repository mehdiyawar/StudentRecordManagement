<?php include 'header.php'; 

// Check if ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])) {
    echo '<div class="alert alert-danger">Intern ID is required</div>';
    echo '<a href="view_interns.php" class="btn btn-primary">Go to All Interns</a>';
    include 'footer.php';
    exit();
}

$id = intval($_GET['id']);

// Fetch intern data
$sql = "SELECT * FROM interns WHERE intern_id = $id";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0) {
    echo '<div class="alert alert-danger">Intern not found</div>';
    echo '<a href="view_interns.php" class="btn btn-primary">Go to All Interns</a>';
    include 'footer.php';
    exit();
}

$intern = mysqli_fetch_assoc($result);

// Handle form submission
if(isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $institute = mysqli_real_escape_string($conn, $_POST['institute']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    
    // Basic validation
    $error = '';
    if(empty($name) || empty($institute)) {
        $error = "Name and Institute are required!";
    } elseif(strtotime($end_date) < strtotime($start_date)) {
        $error = "End date must be after start date!";
    } else {
        $update_sql = "UPDATE interns SET 
                       name = '$name',
                       institute = '$institute',
                       start_date = '$start_date',
                       end_date = '$end_date'
                       WHERE intern_id = $id";
        
        if(mysqli_query($conn, $update_sql)) {
            echo '<script>
                    Swal.fire({
                        icon: "success",
                        title: "Success!",
                        text: "Intern updated successfully!",
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = "view_interns.php";
                    });
                  </script>';
        } else {
            $error = "Update failed: " . mysqli_error($conn);
        }
    }
}
?>

<div class="card shadow">
    <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Intern</h4>
        <div>
            <span class="badge bg-light text-dark">ID: #<?php echo $intern['intern_id']; ?></span>
            <a href="intern_report.php?id=<?php echo $id; ?>" class="btn btn-info btn-sm ms-2">
                <i class="bi bi-eye"></i> View Report
            </a>
        </div>
    </div>
    
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Current Info Summary -->
        <div class="card mb-4 border-info">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Current Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th width="40%">Name:</th>
                                <td><?php echo htmlspecialchars($intern['name']); ?></td>
                            </tr>
                            <tr>
                                <th>Institute:</th>
                                <td><?php echo htmlspecialchars($intern['institute']); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th width="40%">Start Date:</th>
                                <td><?php echo $intern['start_date']; ?></td>
                            </tr>
                            <tr>
                                <th>End Date:</th>
                                <td><?php echo $intern['end_date']; ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Edit Form -->
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-pencil"></i> Edit Details</h5>
            </div>
            <div class="card-body">
                <form method="POST" id="editInternForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" 
                                   value="<?php echo htmlspecialchars($intern['name']); ?>" 
                                   required placeholder="Enter full name">
                            <div class="form-text">Full name of the intern</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Institute/College <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="institute" 
                                   value="<?php echo htmlspecialchars($intern['institute']); ?>" 
                                   required placeholder="Enter institute name">
                            <div class="form-text">Name of educational institution</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="start_date" 
                                   value="<?php echo $intern['start_date']; ?>" required>
                            <div class="form-text">Internship start date</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="end_date" 
                                   value="<?php echo $intern['end_date']; ?>" required>
                            <div class="form-text">Internship end date</div>
                        </div>
                        
                        <!-- Certificate Status (Readonly) -->
                        <div class="col-12 mb-3">
                            <label class="form-label">Certificate Status</label>
                            <div class="form-control bg-light">
                                <?php if($intern['certificate_issued']): ?>
                                    <span class="text-success">
                                        <i class="bi bi-check-circle"></i> Certificate Issued 
                                        (ID: <?php echo $intern['certificate_id']; ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="text-warning">
                                        <i class="bi bi-clock"></i> Certificate Pending
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="form-text">
                                <?php if($intern['certificate_issued']): ?>
                                    To modify certificate details, go to <a href="certificate_data.php">Certificate Management</a>
                                <?php else: ?>
                                    Issue certificate from <a href="certificate_data.php">Certificate Management</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Duration Warning -->
                    <?php
                    if(strtotime($intern['end_date']) < strtotime($intern['start_date'])) {
                        echo '<div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i>
                                <strong>Warning:</strong> End date is before start date. Please correct this.
                              </div>';
                    }
                    
                    // Calculate internship duration
                    $start = strtotime($intern['start_date']);
                    $end = strtotime($intern['end_date']);
                    $days = ($end - $start) / (60 * 60 * 24);
                    ?>
                    
                    <div class="alert alert-info">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-calendar"></i>
                                <strong>Internship Duration:</strong> <?php echo ceil($days); ?> days
                            </div>
                            <div>
                                <?php if($days < 0): ?>
                                    <span class="badge bg-danger">Invalid Duration</span>
                                <?php elseif($days < 30): ?>
                                    <span class="badge bg-warning">Short Term (<?php echo ceil($days); ?> days)</span>
                                <?php elseif($days >= 30 && $days < 90): ?>
                                    <span class="badge bg-info">Medium Term (<?php echo ceil($days/30); ?> months)</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Long Term (<?php echo ceil($days/30); ?> months)</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" name="update" class="btn btn-warning px-4">
                            <i class="bi bi-save"></i> Update Intern
                        </button>
                        <a href="view_interns.php" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <a href="intern_report.php?id=<?php echo $id; ?>" class="btn btn-outline-info ms-auto">
                            <i class="bi bi-eye"></i> Preview Changes
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Danger Zone -->
        <div class="card mt-4 border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Danger Zone</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">These actions cannot be undone. Proceed with caution.</p>
                <div class="d-flex gap-2">
                    <a href="delete_intern.php?id=<?php echo $id; ?>" 
                       class="btn btn-outline-danger"
                       onclick="return confirmDelete()">
                        <i class="bi bi-trash"></i> Delete This Intern
                    </a>
                    <?php if($intern['certificate_issued']): ?>
                        <a href="certificate_data.php?revoke=<?php echo $id; ?>" 
                           class="btn btn-outline-warning"
                           onclick="return confirm('Are you sure you want to revoke the certificate?')">
                            <i class="bi bi-x-circle"></i> Revoke Certificate
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-footer bg-light">
        <div class="row">
            <div class="col-md-6">
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i> 
                    Last updated: <?php echo $intern['created_at'] ?? 'Not available'; ?>
                </small>
            </div>
            <div class="col-md-6 text-end">
                <a href="view_interns.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Back to All Interns
                </a>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert for confirmation -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete() {
    return Swal.fire({
        title: 'Are you sure?',
        text: "This will delete the intern and all related records (attendance, performance). This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        return result.isConfirmed;
    });
}

// Date validation
document.getElementById('editInternForm').addEventListener('submit', function(e) {
    const startDate = new Date(document.querySelector('input[name="start_date"]').value);
    const endDate = new Date(document.querySelector('input[name="end_date"]').value);
    
    if(endDate < startDate) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Invalid Dates',
            text: 'End date must be after start date!',
            confirmButtonText: 'OK'
        });
    }
});
</script>

<?php include 'footer.php'; ?>