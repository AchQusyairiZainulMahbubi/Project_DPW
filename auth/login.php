
<?php
    session_start();

    $error = $_SESSION["error"] ?? [];
    $username = $_SESSION["login_username"] ?? "";

    unset($_SESSION["error"]);
    unset($_SESSION["login_username"]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1>Login Akun</h1>
    </header>

    <main>
        <form action="proses_login.php" method="POST">

            <label>Username</label><br>

            <input type="text" name="username"
                value="<?php echo htmlspecialchars($username); ?>">

            <?php
            if (isset($error["username"])) {
                echo "<span class='error'>" .
                     htmlspecialchars($error["username"]) .
                     "</span>";
            }
            ?>

            <br><br>

            <label>Password</label><br>

            <input type="password" name="password">

            <?php
            if (isset($error["password"])) {
                echo "<span class='error'>" .
                     htmlspecialchars($error["password"]) .
                     "</span>";
            }
            ?>

            <br><br>

            <button type="submit" name="login">Login</button>

        </form>

        <p>Belum punya akun? <a href="register.php">Register</a></p>

        <a href="../index.php">Kembali ke Homepage</a>
    </main>

</body>
</html>
