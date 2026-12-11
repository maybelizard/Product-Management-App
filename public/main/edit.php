<?php $title = 'Edit product';
require __DIR__ . '/../partials/header.php'; ?>

<body>
    <h1>Edit product</h1>
    <?php $isEditing = true; ?>
    <?php require __DIR__ . '/../partials/product-form.php'; ?>
    <?php require __DIR__ . '/../partials/errors.php'; ?>
    <?php require __DIR__ . '/../partials/delete-button.php'; ?>
</body>

</html>