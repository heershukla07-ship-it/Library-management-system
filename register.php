<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Library</title>
<link rel="stylesheet" href="style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<?php include("../PHP-website/navbar.php"); ?>

<div class="page">
    <form class="auth-box" onsubmit="return registerUser()">
        <h2>📝 Register</h2>

        <input type="text" id="regName" placeholder="Full Name" required>
        <input type="email" id="regEmail" placeholder="Email" required>
        <input type="password" id="regPassword" placeholder="Password" required>

        <button type="submit" class="auth-btn">Register</button>

        <p class="switch-link">
            Already have account? <a href="login.php">Login</a>
        </p>
    </form>
</div>

<?php include("../PHP-website/footer.php"); ?>

<script>
function registerUser(){
    const name = document.getElementById("regName").value;
    const email = document.getElementById("regEmail").value;
    const password = document.getElementById("regPassword").value;

    const user = {name,email,password};
    localStorage.setItem("user", JSON.stringify(user));

    alert("✅ Registration successful!");
    window.location.href="login.php";
    return false;
}
</script>

</body>
</html>