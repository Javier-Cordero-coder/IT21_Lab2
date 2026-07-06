<?php
session_start();
include("db.php");

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        $error = "Please fill in all fields.";
    }else{

        $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
        $stmt->bind_param("s",$username);
        $stmt->execute();

        $result = $stmt->get_result();

        if($result->num_rows==1){

            $user = $result->fetch_assoc();

            if(password_verify($password,$user['password'])){

                session_regenerate_id(true);

                $_SESSION['user']=$user['username'];

                header("Location: dashboard.php");
                exit();

            }else{
                $error="Invalid Password";
            }

        }else{
            $error="User not found";
        }

    }

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Admin Login</h2>

<?php
if(isset($error)){
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<br>

<input
type="password"
name="password"
placeholder="Password"
required>

<br>

<button type="submit" name="login">
Login
</button>

</form>

</div>

</body>
</html>