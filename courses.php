<?php
require_once __DIR__ . '/../config.php';

$q = isset($_GET['q']) ? $_GET['q'] : '';
$search = "%$q%";

// Ambil course unik sahaja
$stmt = $conn->prepare("
    SELECT MIN(id) as id, course_name 
    FROM courses 
    WHERE course_name LIKE ? 
    GROUP BY course_name
");
$stmt->bind_param("s", $search);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){

    echo "<table class='table table-bordered'>";
    echo "<tr><th>Course</th><th>Action</th></tr>";

    while($row = $result->fetch_assoc()){
        echo "<tr>";
        echo "<td>".$row['course_name']."</td>";
        echo "<td>
            <a href='register_course.php?id=".$row['id']."' class='btn btn-success btn-sm'>Register</a>
        </td>";
        echo "</tr>";
    }

    echo "</table>";

} else {
    echo "<p class='text-danger'>No result found</p>";
}
?>
