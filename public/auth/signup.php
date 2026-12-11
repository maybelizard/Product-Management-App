<?php $title = 'Sign Up';
require __DIR__ . '/../partials/header.php'; ?>

<body>
    <h1 class="title">Sign Up</h1>
    <div class="zigzag">
        <form class="auth" action="/signup" method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="255" required
                value="<?= htmlspecialchars($old['username'] ?? '') ?>">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="255" required
                value="<?= htmlspecialchars($old['email'] ?? '') ?>">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" maxlength="255" required>

            <button type="submit">Sign Up</button>
            <div id="log-in">
                <span>Already have an account? </span>
                <a href="/login">Log in</a>
            </div>
        </form>
    </div>
    <?php require __DIR__ . '/../partials/errors.php'; ?>

</body>

</html>