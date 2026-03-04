<?php include 'header.php'; ?>

<div class="card shadow">
    <div class="card-header bg-warning text-white">
        <h4 class="mb-0"><i class="bi bi-star-fill"></i> Performance Evaluation</h4>
    </div>
    
    <div class="card-body">
        <?php
        if(isset($_POST['save'])) {
            $intern_id = $_POST['intern_id'];
            $rating = $_POST['rating'];
            $remarks = mysqli_real_escape_string($conn, $_POST['remarks']);
            
            $sql = "INSERT INTO performance (intern_id, rating, remarks) 
                    VALUES ($intern_id, $rating, '$remarks')";
            
            if(mysqli_query($conn, $sql)) {
                echo '<div class="alert alert-success">
                        <i class="bi bi-check-circle"></i> Performance evaluation saved!
                      </div>';
            }
        }
        ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Select Intern *</label>
                    <select name="intern_id" class="form-select" required>
                        <option value="">-- Choose Intern --</option>
                        <?php
                        $sql = "SELECT * FROM interns ORDER BY name";
                        $result = mysqli_query($conn, $sql);
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<option value='" . $row['intern_id'] . "'>" . 
                                 $row['name'] . " - " . $row['institute'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Rating (1-5 Stars) *</label><br>
                    <div class="btn-group" role="group">
                        <?php for($i=1; $i<=5; $i++): ?>
                            <input type="radio" class="btn-check" name="rating" value="<?php echo $i; ?>" 
                                   id="rating<?php echo $i; ?>" required>
                            <label class="btn btn-outline-warning" for="rating<?php echo $i; ?>">
                                <?php echo str_repeat('⭐', $i); ?>
                            </label>
                        <?php endfor; ?>
                    </div>
                </div>
                
                <div class="col-12 mb-3">
                    <label class="form-label">Remarks *</label>
                    <textarea name="remarks" class="form-control" rows="4" 
                              placeholder="Enter performance comments..." required></textarea>
                </div>
            </div>
            
            <div class="mt-4">
                <button type="submit" name="save" class="btn btn-warning px-4">
                    <i class="bi bi-save"></i> Save Evaluation
                </button>
                <a href="view_performance.php" class="btn btn-secondary">View All Evaluations</a>
            </div>
        </form>
    </div>
</div>

