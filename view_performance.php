<?php
 include 'header.php';
 include 'config.php'; ?>
<h3>📈 Performance Records</h3>

<?php
$sql = "SELECT p.*, i.name, i.institute 
        FROM performance p 
        JOIN interns i ON p.intern_id = i.intern_id 
        ORDER BY p.eval_date DESC";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0) {
    echo "<table border='1' style='width:100%;'>
            <tr>
                <th>Date</th>
                <th>Intern</th>
                <th>Institute</th>
                <th>Rating</th>
                <th>Remarks</th>
            </tr>";
    
    while($row = mysqli_fetch_assoc($result)) {
        $stars = str_repeat('⭐', $row['rating']) . str_repeat('☆', 5-$row['rating']);
        echo "<tr>
                <td>" . $row['eval_date'] . "</td>
                <td>" . $row['name'] . "</td>
                <td>" . $row['institute'] . "</td>
                <td>" . $stars . " ($row[rating]/5)</td>
                <td>" . $row['remarks'] . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No performance evaluations yet.</p>";
}
?>
<br>
<a href="add_performance.php">Add New Evaluation</a> | 
<a href="index.php">Dashboard</a>