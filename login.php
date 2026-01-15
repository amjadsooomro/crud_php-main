<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<form method="post">
    Username: <input type="text" name="username"><br>
    Password: <input type="text" name="password"><br>
    <button name="login">Login</button>
</form>
</body>
</html>

<?php 

session_start();
$conn = mysqli_connect("localhost","root","","crud_db");

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Fetch user from database
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if($data = mysqli_fetch_assoc($result)>0) {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $data['role']; // get role from DB

        if($data['role'] == 1){
            header(header: "Location: admin.php");
     
        } else if($data['role'] == 2){
            header("Location: user.php");

        } 
    } else {
        echo "Invalid username or password!";
    }
}
?>

