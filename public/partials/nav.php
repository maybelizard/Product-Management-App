<h1>Hello, <?= $username ?? 'Guest' ?></h1>

<?php if($username): ?>
    <span>Not you?</span>
    <form action="/logout" method="post">
        <input type="hidden" name="_method" value="DELETE">
        <button type="submit">Log out</button>
    </form>
    <a href="<?= $mine ? '/products' : '/me/products' ?>"><?= $mine ? 'Go back to Products' : 'Go to My Products' ?></a>
    <a href="/me/products/create">Add new product</a>
<?php else: ?>
    <span>Have an account?</span>
    <a href="/login">Login</a>
<?php endif; ?>

<h1><?= $mine ? 'My Products' : 'Products' ?></h1>