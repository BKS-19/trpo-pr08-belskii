<h1>Каталог</h1>
<form class="panel filters" method="get" action="/catalog">
    <label>Категория
        <select name="category">
            <option value="">Все категории</option>
            <?php foreach ($categories as $option): ?>
                <option value="<?= $e($option->id) ?>" <?= $category === (string) $option->id ? 'selected' : '' ?>>
                    <?= $e($option->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Сортировка
        <select name="sort">
            <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>По названию</option>
            <option value="price" <?= $sort === 'price' ? 'selected' : '' ?>>По цене</option>
        </select>
    </label>
    <button class="button" type="submit">Применить</button>
    <a href="/catalog">Сбросить</a>
</form>
<?php if ($products === []): ?>
    <p>Товары не найдены.</p>
<?php else: ?>
    <p>Товаров в списке: <?= $e(count($products)) ?></p>
    <div class="grid">
        <?php foreach ($products as $product): ?>
            <article class="panel">
                <h2><a href="/product/<?= $e($product->id) ?>"><?= $e($product->name) ?></a></h2>
                <?php if ($product->category !== null): ?>
                    <p class="muted"><?= $e($product->category->name) ?></p>
                <?php endif; ?>
                <p class="price"><?= $e($money($product->price)) ?></p>
                <?php if ($product->stock !== null): ?>
                    <p><?= $product->stock > 0 ? 'В наличии: ' . $e($product->stock) : 'Нет в наличии' ?></p>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
