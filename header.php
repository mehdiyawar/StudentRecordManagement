<?php
// Start session if not started
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirect to login if not logged in (except login page)
if(!isset($_SESSION['admin']) && basename($_SERVER['PHP_SELF']) != 'login.php') {
    header("Location: login.php");
    exit();
}

include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intern Record Management System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        .sidebar {
            background: #2c3e50;
            min-height: 100vh;
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            border-radius: 5px;
            margin: 5px 10px;
            transition: all 0.3s;
        }
        .sidebar a:hover {
            background: #3498db;
            transform: translateX(5px);
        }
        .sidebar a.active {
            background: #2980b9;
            font-weight: bold;
        }
        .sidebar .nav-item i {
            width: 25px;
            text-align: center;
        }
        .content-area {
            padding: 20px;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: none;
            margin-bottom: 20px;
        }
        .card-header {
            border-radius: 10px 10px 0 0 !important;
            font-weight: bold;
        }
        .table th {
            background-color: #2c3e50;
            color: white;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .welcome-text {
            color: white;
            padding: 8px 15px;
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
        }
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                padding: 10px;
            }
            .sidebar a {
                margin: 2px 0;
                padding: 8px 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Main Container -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-md-3 col-lg-2 sidebar d-md-block">
                <div class="text-center mb-4">
                    <h4 class="mb-3">🎓 Intern System</h4>
                    <div class="welcome-text">
                        <i class="bi bi-person-circle"></i> 
                        <?php echo isset($_SESSION['admin']) ? $_SESSION['admin'] : 'Admin'; ?>
                    </div>
                </div>
                
                <nav class="nav flex-column">
                    <a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="add_intern.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'add_intern.php' ? 'active' : ''; ?>">
                        <i class="bi bi-person-plus"></i> Add Intern
                    </a>
                    <a href="view_interns.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'view_interns.php' ? 'active' : ''; ?>">
                        <i class="bi bi-people-fill"></i> View Interns
                    </a>
                    <a href="mark_attendence.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'mark_attendence.php' ? 'active' : ''; ?>">
                        <i class="bi bi-calendar-check"></i> Attendance
                    </a>
                    <a href="add_performance.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'add_performance.php' ? 'active' : ''; ?>">
                        <i class="bi bi-star-fill"></i> Performance
                    </a>
                    <a href="search.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'search.php' ? 'active' : ''; ?>">
                        <i class="bi bi-search"></i> Search
                    </a>
                    <a href="certificate_data.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'certificate_data.php' ? 'active' : ''; ?>">
                        <i class="bi bi-award"></i> Certificates
                    </a>
                    
                    
                     
    <a href="report_interns.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'report_interns.php' ? 'active' : ''; ?>">
        <i class="bi bi-file-text"></i> Interns Report
    </a>
    <a href="report_attendance.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'report_attendance.php' ? 'active' : ''; ?>">
        <i class="bi bi-calendar-check"></i> Attendance Report
    </a>
    <a href="report_certificates.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'report_certificates.php' ? 'active' : ''; ?>">
        <i class="bi bi-award"></i> Certificates Report
    </a>
                    
                    <div class="mt-4 pt-4 border-top">
                     <a href="logout.php" class="nav-link text-danger">
                     <i class="bi bi-box-arrow-right"></i> Logout
                     </a>
                    </div>
                    </nav>
                  </div>
            
            <!-- Main Content Area -->
            <div class="col-md-9 col-lg-10 content-area">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-primary">
                        <?php 
                        $page = basename($_SERVER['PHP_SELF']);
                        $titles = [
                            'index.php' => 'Dashboard',
                            'add_intern.php' => 'Add New Intern',
                            'view_interns.php' => 'All Interns',
                            'mark_attendence.php' => 'Mark Attendance',
                            'view_attendance.php' => 'Attendance Records',
                            'add_performance.php' => 'Performance Evaluation',
                            'view_performance.php' => 'Performance Records',
                            'search.php' => 'Search Interns',
                            'intern_report.php' => 'Intern Report',
                            'certificate_data.php' => 'Certificate Management',
                            'generate_certificate.php' => 'View Certificate',
                            'report_interns.php' => 'Interns Report',
                            'report_attendance.php' => 'Attendance Report',
                            'report_certificates.php' => 'Certificates Report'
                        ];
                        echo $titles[$page] ?? 'Intern Management System';
                        ?>
                    </h2>
                    <div class="text-muted">
                        <i class="bi bi-calendar"></i> <?php echo date('F d, Y'); ?>
                    </div>
                </div>
                
                <!-- Content will be inserted here -->
                <div class="container-fluid p-0">