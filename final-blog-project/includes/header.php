<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Final Blog Project</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>

    <h1>📝 Final Blog Project</h1>

    <nav>

        <a href="index.php">Home</a>

        <a href="posts/create.php">Create Post</a>

        <a href="search.php">Search</a>

        <?php if(isset($_SESSION['user_id'])){ ?>

            <span style="color:white;">
                Welcome,
                <?php echo $_SESSION['name']; ?>
                (<?php echo ucfirst($_SESSION['role']); ?>)
            </span>

            <a href="auth/logout.php">Logout</a>

        <?php } else { ?>

            <a href="auth/login.php">Login</a>

            <a href="auth/register.php">Register</a>

        <?php } ?>

    </nav>

</header>

<div class="container">