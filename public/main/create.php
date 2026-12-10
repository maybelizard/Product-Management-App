<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add product</title>
</head>
<body>
    <h1>Add product</h1>
    <?php $isEditing = false; ?>
    <?php require __DIR__ . '/../partials/product-form.php'; ?>
    <?php require __DIR__ . '/../partials/errors.php'; ?>
</body>
</html>