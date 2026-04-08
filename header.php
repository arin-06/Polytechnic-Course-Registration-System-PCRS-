<?php
include 'config.php';

$user = $_SESSION['user']['id'];
$course = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM registrations WHERE user_id=? AND course_id=?");
$stmt->bind_param("ii",$user,$course);
$stmt->execute();

header("Location: my_courses.php");