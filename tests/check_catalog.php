<?php

declare(strict_types=1);

use App\Core\Data;
use App\Repository\ProductRepository;

require dirname(__DIR__) . '/src/bootstrap.php';

$dataset = dirname(__DIR__) . '/dataset';
$repository = new ProductRepository($dataset);

foreach (Data::csv($dataset . '/catalog_cases.csv') as $case) {
    $items = $repository->search($case['category'], $case['sort']);
    $minimum = (int) $case['expected_min'];

    if (count($items) < $minimum || ($minimum === 0 && $items !== [])) {
        throw new RuntimeException('Каталог: ' . $case['case']);
    }

    $previous = null;

    foreach ($items as $item) {
        if ($case['category'] !== '' && (string) $item->category?->id !== $case['category']) {
            throw new RuntimeException('Фильтр: ' . $case['case']);
        }

        if ($previous !== null) {
            $order = $case['sort'] === 'price'
                ? $previous->price <=> $item->price
                : strnatcasecmp($previous->name, $item->name);

            if ($order > 0) {
                throw new RuntimeException('Сортировка: ' . $case['case']);
            }
        }

        $previous = $item;
    }

    echo $case['case'] . ': ' . count($items) . PHP_EOL;
}
