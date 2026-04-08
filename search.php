<?php include 'header.php';

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $code = $_POST['code'];

    if(empty($name)){
        echo "Course name required";
    } else {
        $stmt = $conn->prepare("INSERT INTO courses(course_name,course_code) VALUES (?,?)");
        $stmt->bind_param("ss",$name,$code);
        $stmt->execute();
        echo "<div class='alert alert-success'>Added!</div>";
    }
}
?>

<form method="POST" class="card p-3">
<h3>Add Course</h3>
<input type="text" name="name" class="form-control mb-2" placeholder="Course Name" required>
<input type="text" name="code" class="form-control mb-2" placeholder="Course Code">
<button name="add" class="btn btn-success">Add</button>
</form>

<?php include 'footer.php'; ?>