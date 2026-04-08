<?php include 'header.php';

$user_id = $_SESSION['user']['id'];

$stmt = $conn->prepare("
SELECT courses.course_name, courses.id 
FROM registrations 
JOIN courses ON registrations.course_id = courses.id 
WHERE registrations.user_id=?
");

$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h3>My Courses</h3>

<table class="table table-striped">
<tr><th>Course</th><th>Action</th></tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['course_name']; ?></td>
<td>
<a href="drop_course.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm">Drop</a>
</td>
</tr>
<?php } ?>

</table>

<?php include 'footer.php'; ?>