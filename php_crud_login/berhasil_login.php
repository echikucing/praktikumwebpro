<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit(); // hentikan skrip setelah pengalihan
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Login berhasil!</title>
</head>

<body>
    <div class="container">
        <form action="logout.php" method="POST" class="login-email">
            <h1>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <div class="input-group">
                <button type="submit" class="btn">Logout</button>
            </div>
        </form>
    </div>
</body>

</html>
