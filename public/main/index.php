<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Products</title>
</head>
<body>
    <h1>Products</h1>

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
                    <td><?= htmlspecialchars($product->name) ?></td>
                    <td><?= htmlspecialchars($product->description ?? '') ?></td>
                    <td><?= number_format((float) $product->price, 2) ?></td>
                    <td>
                        <?php if ($product->image): ?>
                            <img src="/<?= htmlspecialchars($product->image) ?>" alt="" width="60">
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($product->availabilityDate ?? '-') ?></td>
                    <td><?= $product->inStock ? 'In stock' : 'Out of stock' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <nav>
        <?php if ($page > 1): ?>
            <a href="/products?page=<?= $page - 1 ?>">Previous</a>
        <?php endif; ?>

        <span>Page <?= $page ?> of <?= $pageNum ?></span>

        <?php if ($page < $pageNum): ?>
            <a href="/products?page=<?= $page + 1 ?>">Next</a>
        <?php endif; ?>
    </nav>
</body>
</html>