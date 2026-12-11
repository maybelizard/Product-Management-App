<?php $title = $mine ? 'My Products' : 'Products';
require __DIR__ . '/../partials/header.php'; ?>

<body>
    <?php $username = Auth::isLoggedIn() ? htmlspecialchars(Auth::getUser()['username']) : null; ?>
    <?php $currentUserId = Auth::isLoggedIn() ? htmlspecialchars(Auth::getUser()['id']) : null; ?>
    <?php require __DIR__ . '/../partials/nav.php'; ?>
    <div class="filter">
        <?php require __DIR__ . '/../partials/productList.php'; ?>
    </div>
</body>

</html>