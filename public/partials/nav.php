<?php if ($username): ?>
    <nav class="top-bar">
        <h2 id="hello">Hello, <?=$username?></h2>
        <a href="<?= $mine ? '/products' : '/me/products' ?>"><?= $mine ? 'Go back to Products' : 'Go to My Products' ?></a>
        <a href="/me/products/create">Add new product</a>
        <form action="/logout" method="post">
            <input type="hidden" name="_method" value="DELETE">
            <button id="logout" type="submit">
                Log out
            </button>
        </form>
    </nav>

<?php else: ?>
    <nav class="top-bar">
        <h2 id="hello">Hello! Do you have an account?</h2>
        <a href="/login">Login</a>
    </nav>
<?php endif; ?>
