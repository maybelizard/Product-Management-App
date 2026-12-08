<?php
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log In</title>
</head>
<body>
    <h1>Log In</h1>

    <form action="/login" method="post">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required value="<?= htmlspecialchars($old['username'] ?? '') ?>">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Log in</button>
        <a href="/signup">Don't have an account? Sign up</a>
    </form>

    <div>
        <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>

</body>
</html>