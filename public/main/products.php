<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $mine ? 'My Products' : 'Products' ?></title>
</head>
<body>
    <?php $username = Auth::isLoggedIn() ? htmlspecialchars(Auth::getUser()['username']) : null; ?>
    <?php $currentUserId = Auth::isLoggedIn() ? htmlspecialchars(Auth::getUser()['id']) : null; ?>
    <?php require __DIR__ . '/../partials/nav.php'; ?>
    <?php require __DIR__ . '/../partials/productList.php'; ?>
</body>
</html>