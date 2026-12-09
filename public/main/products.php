<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $mine ? 'My Products' : 'Products' ?></title>
</head>
<body>
    <h1><?= $mine ? 'My Products' : 'Products' ?></h1>

    <?php require __DIR__ . '/../partials/productList.php'; ?>
</body>
</html>