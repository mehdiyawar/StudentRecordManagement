<?php include 'header.php'; ?>

<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0"><i class="bi bi-calendar-check"></i> Mark Attendance</h4>
    </div>
    
    <div class="card-body">
        <!-- Date Selection -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST" class="row align-items-end">
                    <div class="col-md-6">
                        <label class="form-label">Select Date</label>
                        <input type="date" class="form-control" name="att_date" 
                               value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" name="load" class="btn btn-primary w-100">
                            <i class="bi bi-people"></i> Load Interns for Attendance
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <?php
        if(isset($_POST['load'])) {
            $att_date = $_POST['att_date'];
            ?>
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Attendance for: <?php echo $att_date; ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="att_date" value="<?php echo $att_date; ?>">
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Intern Name</th>
                                        <th>Institute</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT * FROM interns ORDER BY name";
                                    $result = mysqli_query($conn, $sql);
                                    while($row = mysqli_fetch_assoc($result)) {
                                        echo "<tr>
                                                <td>#" . $row['intern_id'] . "</td>
                                                <td>" . $row['name'] . "</td>
                                                <td>" . $row['institute'] . "</td>
                                                <td>
                                                    <select name='status[" . $row['intern_id'] . "]' class='form-select'>
                                                        <option value='Present'>✅ Present</option>
                                                        <option value='Absent'>❌ Absent</option>
                                                        <option value='Leave'>📝 Leave</option>
                                                    </select>
                                                </td>
                                              </tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-3 text-center">
                            <button type="submit" name="save_attendance" class="btn btn-success px-5">
                                <i class="bi bi-save"></i> Save Attendance
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <?php
        }
        
        if(isset($_POST['save_attendance'])) {
            $att_date = $_POST['att_date'];
            $statuses = $_POST['status'];
            
            foreach($statuses as $intern_id => $status) {
                $sql = "INSERT INTO attendance (intern_id, date, status) 
                        VALUES ($intern_id, '$att_date', '$status') 
                        ON DUPLICATE KEY UPDATE status='$status'";
                mysqli_query($conn, $sql);
            }
            
            echo '<div class="alert alert-success mt-3">
                    <i class="bi bi-check-circle"></i> Attendance saved for ' . $att_date . '
                  </div>';
        }
        ?>
    </div>
    
    <div class="card-footer">
        <a href="view_attendence.php" class="btn btn-outline-primary">
            <i class="bi bi-list"></i> View Attendance Records
        </a>
    </div>
</div>

