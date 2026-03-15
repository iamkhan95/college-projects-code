<!DOCTYPE html>
<html>
    <head>
        <title>Regeister</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="register-box">
            <h2>Create Account</h2>
            <form action="register_process.php" method="POST">
                <input type="text" name="name" placeholder="FULL NAME" required>
                <input type="email" name="email" placeholder="EMAIL" required>
                <input type="text" name="phone" placeholder="PHONE NUMBER" required>
                <input type="password" name="password" placeholder="ENTER PASS" required>
                <button type="submit">REGISTER</button>
            </form>

        </div>
    </body>
</html>