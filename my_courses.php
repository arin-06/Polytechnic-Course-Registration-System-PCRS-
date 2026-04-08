<?php
include 'header.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
   
    if($row = $result->fetch_assoc()){
        if(password_verify($password, $row['password'])){
            $_SESSION['user']=$row;
            header("Location:dashboard.php");
        
        } else {
            echo"<div class='alert alert-danger'>Wrong password</div>";
        }
    }
}
?>

<h2>Login</h2>
<form method="POST" class="card p-4">
    Username: <input type="text" name="username" class="form control mb-2" required><br>
    Password: <input type="password" name="password" class="form control mb-2" required><br>
    <button name="login" class="btn btn-primary">Login</button>
    <p>No account? <a href="register.php">Register here</a></p>
</form>

<?php include 'footer.php'; ?>

    