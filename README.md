# Практическая работа №08

Каталог учебного магазина на PHP, HTML и CSS. Это продолжение работы №07 в отдельном репозитории. Товары и категории читаются из `dataset/products.json` и `dataset/categories.json`.

## Запуск

Нужен PHP 8.1 или новее. Из корня репозитория запустите:

```bash
php -S 127.0.0.1:8000 -t public
```

Откройте http://127.0.0.1:8000/catalog.

## Как устроен каталог

```text
public/index.php → Router → CatalogController → ProductRepository
                            CatalogController ← массив Product и Category
                            CatalogController → View → HTML
```

`ProductRepository` читает JSON и связывает товар с категорией по `category_id`. В контроллер он передаётся через конструктор. Контроллер передаёт объект отдельного товара или готовый список в шаблон. Суммы хранятся целыми копейками и форматируются при отображении. Классы пространства имён `App` загружаются из `src` по имени класса.

## Проверка

- `/catalog?sort=name` показывает 24 товара.
- `/catalog?category=1&sort=price` показывает шесть книг по возрастанию цены.
- `/catalog?category=99&sort=name` показывает пустой каталог.
- `/product/4` открывает карточку. `/product/99999` возвращает 404.

Команда `php tests/check_catalog.php` прогоняет сценарии из `dataset/catalog_cases.csv`.
