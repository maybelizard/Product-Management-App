<form>
    <input type="text" name="filter" id="filter" maxlength="255" value="<?= htmlspecialchars($filter) ?>" placeholder="Filter products by name...">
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
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><a href="/product?id=<?= $product->getId() ?>">
                        <?= htmlspecialchars($product->getName()) ?>
                    </a></td>
                    <td><?= htmlspecialchars($product->getDescription() ?? '') ?></td>
                    <td><?= number_format((float) $product->getPrice(), 2) ?></td>
                    <td>
                        <?php $imageUrl = ImageHandler::get($product->getId(), $product->getImage()); ?>
                        <?php if ($imageUrl): ?>
                            <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($product->getName()) ?>" width="60">
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($product->getAvailabilityDate() ?? '-') ?></td>
                    <td><?= $product->isInStock() ? 'In stock' : 'Out of stock' ?></td>
                    <td>
                        <?php if ($product->isOwnedBy($currentUserId)): ?>
                            <a href="/me/product?id=<?= $product->getId() ?>">Edit</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if (!$products): ?>
        <p>No products found.</p>
    <?php endif; ?>

    <div>
        <?php if ($page > 1): ?>
            <a href="<?= $mine? "/me" : ""?>/products?<?= http_build_query(['page' => $page - 1, 'filter' => $filter]) ?>">Previous</a>
        <?php endif; ?>

        <span>Page <?= $page ?> of <?= $pageNum ?></span>

        <?php if ($page < $pageNum): ?>
            <a href="<?= $mine? "/me" : ""?>/products?<?= http_build_query(['page' => $page + 1, 'filter' => $filter]) ?>">Next</a>
        <?php endif; ?>
    </div>
<?php endif; ?>