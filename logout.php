<?php
include 'config.php';
?>
<!DOCTYPE html>
<html>
    <head>
        <title>PCRS</title>
        <link href ="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class ="navbar navbar-dark bg-dark">
        <div class = "container">
            <a class = "navbar-brand">PCRS System</a>

            <div>
                <a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
               <a href="courses.php" class="btn btn-info btn-sm">Courses</a>
               <a href="my_courses.php" class="btn btn-warning btn-sm">My Courses</a>
               <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>

        </div>
    </nav>

    <div class="container mt-4">