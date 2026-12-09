<form>
    <input type="text" name="filter" id="filter" maxlength="255" placeholder="Filter products by name...">
    <button type="submit">Search</button>
</form>

<?php if (isset($products)): ?>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Image</th>
                <th>Available from</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= htmlspecialchars($product->getName()) ?></td>
                    <td><?= htmlspecialchars($product->getDescription() ?? '') ?></td>
                    <td><?= number_format((float) $product->getPrice(), 2) ?></td>
                    <td>
                        <?php if ($product->getImage()): ?>
                            <img src="/<?= htmlspecialchars($product->getImage()) ?>" alt="" width="60">
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($product->getAvailabilityDate() ?? '-') ?></td>
                    <td><?= $product->isInStock() ? 'In stock' : 'Out of stock' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if (!$products): ?>
        <p>No products found.</p>
    <?php endif; ?>

    <nav>
        <?php if ($page > 1): ?>
            <a href="/products?page=<?= $page - 1 ?>">Previous</a>
        <?php endif; ?>

        <span>Page <?= $page ?> of <?= $pageNum ?></span>

        <?php if ($page < $pageNum): ?>
            <a href="/products?page=<?= $page + 1 ?>">Next</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>