<?php
session_start();
include 'db_config.php';

// Handle Registration
if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $cnic = mysqli_real_escape_string($conn, $_POST['cnic']);
    $role = 'student'; // Default role

    $check_email = "SELECT * FROM users WHERE email='$email'";
    $res = mysqli_query($conn, $check_email);

    if (mysqli_num_rows($res) > 0) {
        $error = "Email already exists!";
    } else {
        $query = "INSERT INTO users (name, email, password, cnic, role) VALUES ('$name', '$email', '$password', '$cnic', '$role')";
        if (mysqli_query($conn, $query)) {
            $success = "Registration successful! Please login.";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

// Handle Login
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admin_panel.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        } else {
            $login_error = "Invalid password!";
        }
    } else {
        $login_error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Scholarship Portal - Login</title>
</head>
<body>
    <h1>Welcome to the Student Scholarship Portal</h1>

    <!-- Display Messages -->
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <?php if(isset($success)) echo "<p style='color:green'>$success</p>"; ?>
    <?php if(isset($login_error)) echo "<p style='color:red'>$login_error</p>"; ?>

    <table border="1" cellpadding="20" width="100%">
        <tr>
            <td width="50%" valign="top">
                <h2>Login</h2>
                <form method="POST" action="">
                    <label>Email:</label><br>
                    <input type="email" name="email" required><br><br>
                    
                    <label>Password:</label><br>
                    <input type="password" name="password" required><br><br>
                    
                    <button type="submit" name="login">Login</button>
                </form>
            </td>
            <td width="50%" valign="top">
                <h2>Register</h2>
                <form method="POST" action="">
                    <label>Full Name:</label><br>
                    <input type="text" name="name" required><br><br>
                    
                    <label>CNIC:</label><br>
                    <input type="text" name="cnic" required><br><br>
                    
                    <label>Email:</label><br>
                    <input type="email" name="email" required><br><br>
                    
                    <label>Password:</label><br>
                    <input type="password" name="password" required><br><br>
                    
                    <button type="submit" name="register">Register</button>
                </form>
            </td>
        </tr>
    </table>
</body>
</html>
