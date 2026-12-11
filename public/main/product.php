<?php $title = htmlspecialchars($product->getName());
require __DIR__ . '/../partials/header.php'; ?>

<body>
    <h1>
        <?= htmlspecialchars($product->getName()) ?>
    </h1>
    <div class="zigzag">
        <div class="prod-info">
            <?php $currentUserId = Auth::isLoggedIn() ? htmlspecialchars(Auth::getUser()['id']) : null; ?>
            <?php $imageUrl = ImageHandler::get($product->getId(), $product->getImage()); ?>

            <?php if ($imageUrl): ?>
                <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($product->getName()) ?>">
            <?php endif; ?>
            <p><?= htmlspecialchars($product->getDescription() ?? '') ?></p>
            <p>Price: <?= number_format((float) $product->getPrice(), 2) ?> RON</p>
            <p>Available from: <?= htmlspecialchars($product->getAvailabilityDate() ?? '- (not specified)') ?></p>
            <p><?= $product->isInStock() ? 'In stock' : 'Out of stock' ?></p>

            <?php if ($currentUserId && $product->isOwnedBy($currentUserId)): ?>
                <a href="/me/product?id=<?= $product->getId() ?>">Edit</a>
            <?php endif; ?>

            <a href="/products">Go back to Products</a>
            <?php if ($currentUserId): ?>
                <a href="/me/products">Go back to My Products</a>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>