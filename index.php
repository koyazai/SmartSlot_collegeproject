<?php
session_start();
require "db.php";

$error = "";
$success = "";

// Handle login
if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = $conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");
    if ($q->num_rows == 1) {
        $user = $q->fetch_assoc();
        $_SESSION['id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['username'];

        header("Location: " . ($user['role']=="admin" ? "admin.php" : "booking.php"));
        exit;
    } else {
        $error = "Invalid username or password";
    }
}

// Handle registration
if (isset($_POST['register'])) {
    $u = $_POST['reg_username'];
    $p = $_POST['reg_password'];
    $cp = $_POST['reg_confirm_password'];
    
    if ($p !== $cp) {
        $error = "Passwords do not match";
    } else {
        // Check if username exists
        $check = $conn->query("SELECT id FROM users WHERE username='$u'");
        if ($check->num_rows > 0) {
            $error = "Username already exists";
        } else {
            $role = "user";
            if ($conn->query("INSERT INTO users (username, password, role) VALUES ('$u','$p','$role')")) {
                $success = "Registration successful! Please login.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
<div class="card p-4 shadow col-11 col-md-4">
<h2 class="text-center">SmartSlot Login</h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div id="loginSection">
<form method="post" id="loginForm">
<input type="hidden" name="login" value="1">
<input class="form-control mb-2" name="username" placeholder="Username" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
<button type="submit" class="btn btn-primary w-100">Login</button>
</form>

<div class="text-center mt-3">
<p class="mb-0">Don't have an account? <a href="#" id="showRegister">Register now</a></p>
</div>
</div>

<!-- Register Form (Hidden by default) -->
<div id="registerForm" style="display:none;" class="mt-3">
<hr>
<h5 class="text-center">Register</h5>
<form method="post" id="registerFormElement">
<input type="hidden" name="register" value="1">
<input class="form-control mb-2" name="reg_username" placeholder="Username" required>
<input class="form-control mb-2" type="password" name="reg_password" placeholder="Password" required>
<input class="form-control mb-2" type="password" name="reg_confirm_password" placeholder="Confirm Password" required>
<button type="submit" class="btn btn-success w-100">Register</button>
</form>
<div class="text-center mt-2">
<p class="mb-0"><a href="#" id="showLogin">Back to Login</a></p>
</div>
</div>
</div>

<script>
document.getElementById('showRegister').addEventListener('click', function(e) {
    e.preventDefault();
    document.getElementById('registerForm').style.display = 'block';
    document.getElementById('loginSection').style.display = 'none';
});

document.getElementById('showLogin').addEventListener('click', function(e) {
    e.preventDefault();
    document.getElementById('registerForm').style.display = 'none';
    document.getElementById('loginSection').style.display = 'block';
});
</script>
</body>
</html>
