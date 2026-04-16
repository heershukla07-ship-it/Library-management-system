<?php
session_start();

// 🔹 DB CONNECTION
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 🔹 REGISTER
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($check->num_rows > 0){
        echo "<script>alert('❌ Email already exists');</script>";
    } else {
        $conn->query("INSERT INTO users(name,email,password)
                      VALUES('$name','$email','$password')");
        echo "<script>alert('✅ Registration successful');</script>";
    }
}

// 🔹 LOGIN
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){
            $_SESSION['user'] = $user['name'];

            echo "<script>
                alert('✅ Login successful');
                window.location.href='index.php';
            </script>";
        } else {
            echo "<script>alert('❌ Wrong password');</script>";
        }
    } else {
        echo "<script>alert('❌ User not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Library</title>
<link rel="stylesheet" href="style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* ⚠️ SAME CSS (NO CHANGE) */
.page{
    min-height:80vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#f4f6fb;
}
.auth-box{
    width:360px;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    text-align:center;
}
.auth-box h2{margin-bottom:20px;}
.auth-box input{
    width:100%;
    padding:12px;
    margin:8px 0;
    border:1px solid #ddd;
    border-radius:6px;
}
.auth-btn{
    width:100%;
    padding:12px;
    background:#2980b9;
    color:white;
    border:none;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
}
.switch-link{margin-top:15px;font-size:14px;}
.hidden{display:none;}
</style>
</head>

<body>

<?php include("../PHP-website/navbar.php"); ?>

<div class="page">

<!-- 🔐 LOGIN -->
<form method="POST" class="auth-box" id="loginForm">
    <h2>🔐 Login</h2>

    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="login" class="auth-btn">Login</button>

    <p class="switch-link">
        New user?
        <a href="#" onclick="showRegister()">Register</a>
    </p>
</form>

<!-- 📝 REGISTER -->
<form method="POST" class="auth-box hidden" id="registerForm">
    <h2>📝 Register</h2>

    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="register" class="auth-btn">Register</button>

    <p class="switch-link">
        Already have account?
        <a href="#" onclick="showLogin()">Login</a>
    </p>
</form>

</div>

<?php include("../PHP-website/footer.php"); ?>

<script>
// 🔄 FORM SWITCH (SAME)
function showRegister(){
    document.getElementById("loginForm").classList.add("hidden");
    document.getElementById("registerForm").classList.remove("hidden");
}
function showLogin(){
    document.getElementById("registerForm").classList.add("hidden");
    document.getElementById("loginForm").classList.remove("hidden");
}
</script>

</body>
</html>