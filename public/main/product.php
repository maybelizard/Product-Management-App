<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($product->getName()) ?></title>
</head>
<body>
    <?php $currentUserId = Auth::isLoggedIn() ? htmlspecialchars(Auth::getUser()['id']) : null; ?>
    <?php $imageUrl = ImageHandler::get($product->getId(), $product->getImage()); ?>
    
    <h1><?= htmlspecialchars($product->getName()) ?></h1>
    <?php if ($imageUrl): ?>
        <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($product->getName()) ?>" width="400">
    <?php endif; ?>
    <p><?= htmlspecialchars($product->getDescription() ?? '') ?></p>
    <p><?= number_format((float) $product->getPrice(), 2) ?></p>
    <p>Available from <?= htmlspecialchars($product->getAvailabilityDate() ?? '-') ?></p>
    <p><?= $product->isInStock() ? 'In stock' : 'Out of stock' ?></p>

    <?php if ($currentUserId && $product->isOwnedBy($currentUserId)): ?>
        <a href="/me/product?id=<?= $product->getId() ?>">Edit</a>
    <?php endif; ?>

    <a href="/products">Go back to Products</a>
    <?php if ($currentUserId): ?>
        <a href="/me/products">Go back to My Products</a>
    <?php endif; ?>
</body>
</html>