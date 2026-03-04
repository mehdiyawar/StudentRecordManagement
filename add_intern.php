<?php include 'header.php'; ?>

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0"><i class="bi bi-person-plus"></i> Add New Intern</h4>
    </div>
    
    <div class="card-body">
        <?php
        if(isset($_POST['save'])) {
            $name = mysqli_real_escape_string($conn, $_POST['name']);
            $institute = mysqli_real_escape_string($conn, $_POST['institute']);
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
            
            // Validation
            if(strtotime($end_date) < strtotime($start_date)) {
                echo '<div class="alert alert-danger">End date must be after start date!</div>';
            } else {
                $sql = "INSERT INTO interns (name, institute, start_date, end_date) 
                        VALUES ('$name', '$institute', '$start_date', '$end_date')";
                
                if(mysqli_query($conn, $sql)) {
                    echo '<div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> Intern added successfully!
                            <a href="view_interns.php" class="btn btn-sm btn-outline-success ms-3">View All Interns</a>
                          </div>';
                } else {
                    echo '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
                }
            }
        }
        ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Institute/College *</label>
                    <input type="text" class="form-control" name="institute" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Start Date *</label>
                    <input type="date" class="form-control" name="start_date" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">End Date *</label>
                    <input type="date" class="form-control" name="end_date" required>
                </div>
            </div>
            
            <div class="mt-4">
                <button type="submit" name="save" class="btn btn-success px-4">
                    <i class="bi bi-save"></i> Save Intern
                </button>
                <a href="view_interns.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

