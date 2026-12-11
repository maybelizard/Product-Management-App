<div class="zigzag">
    <form class="prod-form" action=<?= $isEditing ? "/me/product?id=" . $product->getId() : "/me/products/create" ?>
        method="post" enctype="multipart/form-data">
        <?php if ($isEditing): ?>
            <input type="hidden" name="_method" value="PUT">
        <?php endif; ?>

        <label for="name">Name</label>
        <input type="text" id="name" name="name" maxlength="255" required
            value="<?= htmlspecialchars($old['name'] ?? '') ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description"
            rows="4"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>

        <label for="price">Price (in RON)</label>
        <input type="number" id="price" name="price" min="0" step="0.01" required
            value="<?= htmlspecialchars($old['price'] ?? '') ?>">

        <label for="image">Image</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">

        <label for="availabilityDate">Available from</label>
        <input type="date" id="availabilityDate" name="availabilityDate"
            value="<?= htmlspecialchars($old['availabilityDate'] ?? '') ?>">

        <label>
            <input type="checkbox" name="inStock" value="1" <?= !empty($old['inStock']) ? 'checked' : '' ?>>
            In stock
        </label>
        <button type="submit">Submit</button>
    </form>
</div>