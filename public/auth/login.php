<?php $title = 'Log In';
require __DIR__ . '/../partials/header.php'; ?>

<body>
    <h1 class="title">Log In</h1>
    <div class="zigzag">
        <form class="auth" action="/login" method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required
                value="<?= htmlspecialchars($old['username'] ?? '') ?>">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Log in</button>
            <div id="sign-up">
                <span>Don't have an account? </span>
                <a href="/signup">Sign up</a>
            </div>
        </form>
    </div>

    <?php require __DIR__ . '/../partials/errors.php'; ?>

</body>

</html>