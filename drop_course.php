<?php include 'header.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$user = $_SESSION['user'];
?>

<div class="card p-4 shadow">
<h3>Welcome, <?= $user['username']; ?></h3>

<?php if($user['role']=='admin'){ ?>
<a href="add_course.php" class="btn btn-success mt-2">Add Course</a>
<?php } ?>

<a href="courses.php" class="btn btn-primary mt-2">View Courses</a>
</div>

<?php include 'footer.php'; ?>