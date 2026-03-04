<?php include 'header.php'; ?>

<div class="card shadow">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0"><i class="bi bi-search"></i> Search & Filter Interns</h4>
    </div>
    
    <div class="card-body">
        <!-- Search Form -->
        <div class="card mb-4 border-primary">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Search by Name or Institute</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" name="search" 
                                   placeholder="Enter name or institute..." 
                                   value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label">Institute Filter</label>
                        <select name="institute_filter" class="form-select">
                            <option value="">All Institutes</option>
                            <?php
                            $institutes = mysqli_query($conn, "SELECT DISTINCT institute FROM interns ORDER BY institute");
                            while($inst = mysqli_fetch_assoc($institutes)) {
                                $selected = (isset($_GET['institute_filter']) && $_GET['institute_filter'] == $inst['institute']) ? 'selected' : '';
                                echo "<option value='" . htmlspecialchars($inst['institute']) . "' $selected>" . 
                                     htmlspecialchars($inst['institute']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label">Start Date From</label>
                        <input type="date" class="form-control" name="start_date_from" 
                               value="<?php echo $_GET['start_date_from'] ?? ''; ?>">
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label">Start Date To</label>
                        <input type="date" class="form-control" name="start_date_to" 
                               value="<?php echo $_GET['start_date_to'] ?? ''; ?>">
                    </div>
                    
                    <div class="col-md-12 mt-3">
                        <div class="d-flex gap-2">
                            <button type="submit" name="filter" class="btn btn-primary px-4">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <a href="search.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </a>
                            <div class="ms-auto">
                                <a href="add_intern.php" class="btn btn-success">
                                    <i class="bi bi-person-plus"></i> Add New Intern
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <?php
        // Build search query
        $where = [];
        
        if(isset($_GET['search']) && !empty($_GET['search'])) {
            $search = mysqli_real_escape_string($conn, $_GET['search']);
            $where[] = "(name LIKE '%$search%' OR institute LIKE '%$search%')";
        }
        
        if(isset($_GET['institute_filter']) && !empty($_GET['institute_filter'])) {
            $institute = mysqli_real_escape_string($conn, $_GET['institute_filter']);
            $where[] = "institute = '$institute'";
        }
        
        if(isset($_GET['start_date_from']) && !empty($_GET['start_date_from'])) {
            $where[] = "start_date >= '" . $_GET['start_date_from'] . "'";
        }
        
        if(isset($_GET['start_date_to']) && !empty($_GET['start_date_to'])) {
            $where[] = "start_date <= '" . $_GET['start_date_to'] . "'";
        }
        
        $sql = "SELECT * FROM interns";
        if(!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY name";
        
        $result = mysqli_query($conn, $sql);
        $count = mysqli_num_rows($result);
        ?>
        
        <!-- Results Summary -->
        <div class="alert alert-info d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-info-circle"></i> 
                <strong>Search Results:</strong> Found <?php echo $count; ?> intern(s)
            </div>
            <div>
                <?php if($count > 0): ?>
                    <span class="badge bg-success">
                        <i class="bi bi-check-circle"></i> Results found
                    </span>
                <?php else: ?>
                    <span class="badge bg-warning">
                        <i class="bi bi-exclamation-circle"></i> No results
                    </span>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if($count > 0): ?>
            <!-- Results Table -->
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
                        $today = date('Y-m-d');
                        while($row = mysqli_fetch_assoc($result)) {
                            // Status badge
                            $status = ($row['end_date'] >= $today) ? 
                                '<span class="badge bg-success">Active</span>' : 
                                '<span class="badge bg-secondary">Completed</span>';
                            
                            // Certificate badge
                            $cert_badge = $row['certificate_issued'] ? 
                                '<span class="badge bg-warning ms-1"><i class="bi bi-award"></i></span>' : '';
                            
                            echo "<tr>
                                    <td>
                                        <span class='badge bg-dark'>#" . $row['intern_id'] . "</span>
                                    </td>
                                    <td>
                                        <div class='fw-bold'>" . htmlspecialchars($row['name']) . "</div>
                                        $cert_badge
                                    </td>
                                    <td>" . htmlspecialchars($row['institute']) . "</td>
                                    <td>
                                        <span class='text-primary'>" . $row['start_date'] . "</span>
                                    </td>
                                    <td>
                                        <span class='text-info'>" . $row['end_date'] . "</span>
                                    </td>
                                    <td>$status</td>
                                    <td>
                                        <div class='btn-group btn-group-sm'>
                                            <a href='intern_report.php?id=" . $row['intern_id'] . "' 
                                               class='btn btn-info' title='View Report'>
                                                <i class='bi bi-file-text'></i>
                                            </a>
                                            <a href='add_performance.php?intern_id=" . $row['intern_id'] . "' 
                                               class='btn btn-warning' title='Add Evaluation'>
                                                <i class='bi bi-star'></i>
                                            </a>
                                            <a href='edit_intern.php?id=" . $row['intern_id'] . "' 
                                               class='btn btn-primary' title='Edit'>
                                                <i class='bi bi-pencil'></i>
                                            </a>
                                            <a href='certificate_data.php?intern_id=" . $row['intern_id'] . "' 
                                               class='btn btn-success' title='Certificate'>
                                                <i class='bi bi-award'></i>
                                            </a>
                                        </div>
                                    </td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
          
            
            
        <?php else: ?>
            <!-- No Results Found -->
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="bi bi-search display-1 text-muted"></i>
                </div>
                <h4 class="text-muted mb-3">No interns found matching your criteria</h4>
                <p class="text-muted mb-4">Try adjusting your search filters or add new interns</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="add_intern.php" class="btn btn-primary">
                        <i class="bi bi-person-plus"></i> Add New Intern
                    </a>
                    <a href="view_interns.php" class="btn btn-outline-info">
                        <i class="bi bi-people"></i> View All Interns
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="card-footer bg-light">
        <div class="row">
            <div class="col-md-6">
                
            </div>
            <div class="col-md-6 text-end">
                <a href="index.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-house"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

