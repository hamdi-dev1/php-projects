<?php
session_start();

// Haddii login la'aan → ku celi login page
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$name = $_SESSION['name'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background:#f1f5f9; }
.sidebar{
    width:230px;
    height:100vh;
    position:fixed;
    background:#1e293b;
    color:white;
}
.sidebar a{
    display:block;
    color:white;
    padding:12px;
    text-decoration:none;
}
.sidebar a:hover{ background:#334155; }
.content{
    margin-left:240px;
    padding:20px;
}
.card-icon{ font-size:30px; }
</style>
</head>

<body>

<div class="sidebar">
    <h4 class="text-center py-3">SCHOOL SYS</h4>
    <a href="#"><i class="bi bi-house"></i> Dashboard</a>
    <a href="#"><i class="bi bi-people"></i> Students</a>
    <a href="#"><i class="bi bi-person"></i> Teachers</a>
    <a href="#"><i class="bi bi-calendar"></i> Attendance</a>
    <a href="#"><i class="bi bi-journal"></i> Exams</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <h3>Welcome, <?= $name ?></h3>
    <p class="text-muted">Role: <?= $role ?></p>

    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <i class="bi bi-people-fill text-primary card-icon"></i>
                    <h5>Students</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <i class="bi bi-person-badge text-success card-icon"></i>
                    <h5>Teachers</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <i class="bi bi-calendar-check text-warning card-icon"></i>
                    <h5>Attendance</h5>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
