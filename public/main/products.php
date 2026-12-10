<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $mine ? 'My Products' : 'Products' ?></title>
</head>
<body>
    <?php $username = isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['username']) : null; ?>
    <?php require __DIR__ . '/../partials/nav.php'; ?>
    <?php require __DIR__ . '/../partials/productList.php'; ?>
</body>
</html>