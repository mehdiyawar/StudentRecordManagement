<?php include 'config.php'; 
if(!isset($_GET['id'])) die("Intern ID required");

$intern_id = $_GET['id'];
$sql = "SELECT * FROM interns WHERE intern_id = $intern_id AND certificate_issued = TRUE";
$result = mysqli_query($conn, $sql);
$intern = mysqli_fetch_assoc($result);

if(!$intern) die("Certificate not found or not issued");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Certificate: <?php echo $intern['name']; ?></title>
    <style>
        body { font-family: Arial, sans-serif; }
        .certificate { 
            border: 15px solid #4CAF50; 
            padding: 50px; 
            text-align: center; 
            width: 800px; 
            margin: 20px auto;
            background: #fff;
            position: relative;
        }
        .header { font-size: 40px; color: #2E7D32; margin-bottom: 30px; }
        .subheader { font-size: 20px; color: #555; margin-bottom: 40px; }
        .name { font-size: 36px; color: #000; margin: 30px 0; padding: 10px; border-bottom: 2px solid #4CAF50; }
        .details { font-size: 18px; margin: 20px 0; line-height: 1.6; }
        .footer { margin-top: 40px; font-size: 16px; color: #666; }
        .print-btn { 
            display: block; 
            width: 200px; 
            margin: 20px auto; 
            padding: 10px; 
            background: #4CAF50; 
            color: white; 
            text-align: center; 
            cursor: pointer; 
            border: none;
        }
        @media print {
            .print-btn { display: none; }
            .certificate { border: 20px solid #4CAF50; }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">🖨️ Print Certificate</button>
    
    <div class="certificate">
        <div class="header">CERTIFICATE OF COMPLETION</div>
        <div class="subheader">This is to certify that</div>
        
        <div class="name"><?php echo strtoupper($intern['name']); ?></div>
        
        <div class="details">
            has successfully completed the internship program<br>
            from <strong><?php echo $intern['start_date']; ?></strong> to <strong><?php echo $intern['end_date']; ?></strong><br>
            at <strong><?php echo $intern['institute']; ?></strong>
        </div>
        
        <div class="details" style="margin-top:30px;">
            <strong>Skills Acquired:</strong><br>
            <?php echo $intern['skills_learned']; ?>
        </div>
        
        <div class="footer" style="margin-top:50px;">
            <div style="float:left; width:40%; text-align:center;">
                <hr style="width:200px;">
                <strong>Authorized Signature</strong>
            </div>
            <div style="float:right; width:40%; text-align:center;">
                <hr style="width:200px;">
                <strong>Date: <?php echo $intern['issue_date']; ?></strong>
            </div>
            <div style="clear:both;"></div>
        </div>
        
        <div class="footer" style="margin-top:20px;">
            Certificate ID: <strong><?php echo $intern['certificate_id']; ?></strong>
        </div>
    </div>
    
    <div style="text-align:center; margin-top:20px;">
        <a href="certificate_data.php">← Back to Certificate Management</a> | 
        <a href="index.php">🏠 Dashboard</a>
    </div>
</body>
</html>