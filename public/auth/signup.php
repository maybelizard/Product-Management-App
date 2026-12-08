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
    <title>Sign Up</title>
</head>
<body>
    <h1>Sign Up</h1>

    <form action="/signup" method="post">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="255" required value="<?= htmlspecialchars($old['username'] ?? '') ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="255" required value="<?= htmlspecialchars($old['email'] ?? '') ?>">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" maxlength="255" required>

        <button type="submit">Sign Up</button>
        <a href="/login">Already have an account? Log in</a>
    </form>

    <div>
        <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>

</body>
</html>