<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add product</title>
</head>
<body>
    <h1>Add product</h1>

    <form action="/me/products/create" method="post" enctype="multipart/form-data">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" maxlength="255" required value="<?= htmlspecialchars($old['name'] ?? '') ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>

        <label for="price">Price</label>
        <input type="number" id="price" name="price" min="0" step="0.01" required value="<?= htmlspecialchars($old['price'] ?? '') ?>">

        <label for="image">Image</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">

        <label for="availability_date">Available from</label>
        <input type="date" id="availability_date" name="availability_date" value="<?= htmlspecialchars($old['availability_date'] ?? '') ?>">

        <label>
            <input type="checkbox" name="in_stock" value="1" <?= !empty($old['in_stock']) ? 'checked' : '' ?>>
            In stock
        </label>

        <button type="submit">Add product</button>
    </form>

    <div>
        <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>

</body>
</html>