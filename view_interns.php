<?php include 'header.php'; ?>

<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="bi bi-people-fill"></i> All Interns</h4>
        <a href="add_intern.php" class="btn btn-light btn-sm">
            <i class="bi bi-person-plus"></i> Add New Intern
        </a>
    </div>
    
    <div class="card-body">
        <!-- Search and Filter Bar -->
        <div class="row mb-4">
            <div class="col-md-8">
                <form method="GET" class="d-flex">
                    <input type="text" class="form-control me-2" name="search" placeholder="Search by name or institute..." 
                           value="<?php echo $_GET['search'] ?? ''; ?>">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-search"></i> Search
                    </button>
                </form>
            </div>
            <div class="col-md-4 text-end">
                <span class="badge bg-info fs-6">
                    Total: <?php 
                    $count_sql = "SELECT COUNT(*) as total FROM interns";
                    $count_result = mysqli_query($conn, $count_sql);
                    $count = mysqli_fetch_assoc($count_result)['total'];
                    echo $count;
                    ?>
                </span>
            </div>
        </div>
        
        <!-- Interns Table -->
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Institute</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Build search query
                    $where = [];
                    if(isset($_GET['search']) && !empty($_GET['search'])) {
                        $search = mysqli_real_escape_string($conn, $_GET['search']);
                        $where[] = "(name LIKE '%$search%' OR institute LIKE '%$search%')";
                    }
                    
                    $sql = "SELECT * FROM interns";
                    if(!empty($where)) {
                        $sql .= " WHERE " . implode(' AND ', $where);
                    }
                    $sql .= " ORDER BY intern_id DESC";
                    
                    $result = mysqli_query($conn, $sql);
                    
                    if(mysqli_num_rows($result) > 0) {
                        $today = date('Y-m-d');
                        while($row = mysqli_fetch_assoc($result)) {
                            // Determine status
                            $end_date = $row['end_date'];
                            $status = ($end_date >= $today) ? 
                                '<span class="badge bg-success">Active</span>' : 
                                '<span class="badge bg-secondary">Completed</span>';
                            
                            echo "<tr>
                                    <td><strong>#" . $row['intern_id'] . "</strong></td>
                                    <td>
                                        <div class='fw-bold'>" . htmlspecialchars($row['name']) . "</div>
                                        " . ($row['certificate_issued'] ? '<small class="text-success"><i class="bi bi-award"></i> Certified</small>' : '') . "
                                    </td>
                                    <td>" . htmlspecialchars($row['institute']) . "</td>
                                    <td>" . $row['start_date'] . "</td>
                                    <td>" . $row['end_date'] . "</td>
                                    <td>$status</td>
                                    <td>
                                        <div class='btn-group btn-group-sm'>
                                            <a href='intern_report.php?id=" . $row['intern_id'] . "' class='btn btn-info' title='View Report'>
                                                <i class='bi bi-eye'></i>
                                            </a>
                                            <a href='edit_intern.php?id=" . $row['intern_id'] . "' class='btn btn-warning' title='Edit'>
                                                <i class='bi bi-pencil'></i>
                                            </a>
                                            <a href='delete_intern.php?id=" . $row['intern_id'] . "' 
                                               class='btn btn-danger' 
                                               title='Delete'
                                               onclick='return confirm(\"Are you sure you want to delete this intern?\")'>
                                                <i class='bi bi-trash'></i>
                                            </a>
                                        </div>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr>
                                <td colspan='7' class='text-center py-4'>
                                    <div class='text-muted'>
                                        <i class='bi bi-people display-4'></i><br>
                                        No interns found.
                                        <a href='add_intern.php' class='d-block mt-2'>Add your first intern</a>
                                    </div>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <!-- Quick Stats -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card bg-light border">
                    <div class="card-body text-center py-2">
                        <small class="text-muted">Active Interns</small>
                        <h5 class="mb-0 text-success">
                            <?php
                            $active = mysqli_fetch_assoc(mysqli_query($conn, 
                                "SELECT COUNT(*) as active FROM interns WHERE end_date >= CURDATE()"))['active'];
                            echo $active;
                            ?>
                        </h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light border">
                    <div class="card-body text-center py-2">
                        <small class="text-muted">Completed</small>
                        <h5 class="mb-0 text-secondary">
                            <?php
                            $completed = mysqli_fetch_assoc(mysqli_query($conn, 
                                "SELECT COUNT(*) as completed FROM interns WHERE end_date < CURDATE()"))['completed'];
                            echo $completed;
                            ?>
                        </h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light border">
                    <div class="card-body text-center py-2">
                        <small class="text-muted">Certificates Issued</small>
                        <h5 class="mb-0 text-primary">
                            <?php
                            $certified = mysqli_fetch_assoc(mysqli_query($conn, 
                                "SELECT COUNT(*) as certified FROM interns WHERE certificate_issued = TRUE"))['certified'];
                            echo $certified;
                            ?>
                        </h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light border">
                    <div class="card-body text-center py-2">
                        <small class="text-muted">Total Institutes</small>
                        <h5 class="mb-0 text-info">
                            <?php
                            $institutes = mysqli_fetch_assoc(mysqli_query($conn, 
                                "SELECT COUNT(DISTINCT institute) as institutes FROM interns"))['institutes'];
                            echo $institutes;
                            ?>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-footer text-muted">
        <small>
            <i class="bi bi-info-circle"></i> Showing all interns. Click on action buttons to manage.
        </small>
    </div>
</div>

