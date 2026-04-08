<?php
include 'header.php';

if(isset($_POST['register'])){
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    if(empty($user) || empty($_POST['password'])){
        echo "All fields required";
    } else {
        $stmt = $conn->prepare("INSERT INTO users(username,password,role) VALUES (?,?,?)");
        $stmt->bind_param("sss", $user, $pass, $role);
        $stmt->execute();

        echo "<div class='alert alert-success'>Registered!</div>";
    }
}
?>

<form method="POST" class="card p-4">
<h3>Register</h3>
<input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Username"  required>

<select name="role" class="form-control mb-2">
<option value="student">Student</option>
<option value="admin">Admin</option>
</select>

<button name="register" class="btn btn-success">Register</button>
<p>Have an account? <a href="login.php">Login here</a></p>
</form>

<?php include 'footer.php'; ?>