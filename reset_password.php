<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST['email'];

        // Here you would typically check if the email exists in your database
        // and send a password reset link to the user's email address.

        echo "<p>If an account with that email exists, a password reset link has been sent.</p>";
    }?>
    <div class="container">
        <h2>Reset Password</h2>
        <form action="reset_password.php" method="POST">
            <input type="email" name="email" placeholder="Enter your email" required><br>
            <input type="submit" value="Reset Password">
        </form>
    </div>
</body>
</html>