<?php $title = 'Add product';
require __DIR__ . '/../partials/header.php'; ?>

<body>
    <h1>Add product</h1>
    <?php $isEditing = false; ?>
    <?php require __DIR__ . '/../partials/product-form.php'; ?>
    <?php require __DIR__ . '/../partials/errors.php'; ?>
</body>

</html>