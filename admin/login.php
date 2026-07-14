<?php
include '../includes/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | GlowVilla</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<div class="login-container">

    <div class="login-box">

        <h2>Admin Login</h2>

        <form action="" method="POST">

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn">Login</button>

        </form>

    </div>

</div>

</body>
</html>