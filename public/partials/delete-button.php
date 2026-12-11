<form class="delete-form" action="/me/product?id=<?= $product->getId() ?>" method="post" style="display:inline"
    onsubmit="return confirm('Delete this product permanently? This action cannot be undone.')">
    <input type="hidden" name="_method" value="DELETE">
    <button type="submit">Delete</button>
</form>