<?php
session_start();

// Initialize error variable
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check if inputs exist
    if (isset($_POST['username']) && isset($_POST['password'])) {

        $user = trim($_POST['username']);
        $pass = trim($_POST['password']);

        if ($user === "admin" && $pass === "1234") {

            $_SESSION['admin'] = $user;

            echo "<script>
                alert('Login Successful!');
                window.location='admin.php';
            </script>";
            exit();

        } else {
            $error = "Invalid Username or Password!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(to right, #667eea, #764ba2);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.box {
    background: white;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
    width: 300px;
}

input {
    width: 90%;
    padding: 8px;
    margin: 8px;
}

button {
    padding: 8px 15px;
    background: #667eea;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    background: #5a67d8;
}

.error {
    color: red;
}
</style>

</head>

<body>

<div class="box">
<h2>Admin Login</h2>

<?php if ($error != "") echo "<p class='error'>$error</p>"; ?>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>

<p><b>Demo:</b> admin / 1234</p>
</div>

</body>
</html>