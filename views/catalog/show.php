<p><a href="/catalog">Вернуться в каталог</a></p>
<h1><?= $e($product->name) ?></h1>
<article class="panel">
    <?php if ($product->category !== null): ?>
        <p>Категория: <a href="/catalog?category=<?= $e($product->category->id) ?>"><?= $e($product->category->name) ?></a></p>
    <?php endif; ?>
    <p class="price"><?= $e($money($product->price)) ?></p>
    <?php if ($product->stock !== null): ?>
        <p><?= $product->stock > 0 ? 'В наличии: ' . $e($product->stock) : 'Нет в наличии' ?></p>
    <?php endif; ?>
</article>
