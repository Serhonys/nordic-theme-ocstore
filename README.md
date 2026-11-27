# Тема NORDIC для ocStore 3 — установка через OCMOD

## Структура для установки

Создайте архив `nordic.ocmod.zip` со следующей структурой:

```
nordic.ocmod.zip
├── install.xml
└── upload/
    ├── admin/
    │   ├── controller/extension/theme/nordic.php
    │   ├── language/ru-ru/extension/theme/nordic.php
    │   ├── language/en-gb/extension/theme/nordic.php
    │   └── view/template/extension/theme/nordic.twig
    └── catalog/
        └── view/theme/nordic/
            ├── template/common/header.twig
            ├── stylesheet/
            └── image/
```

## Установка

1. Зайдите в админку → **Дополнения → Установщик**.
2. Загрузите `nordic.ocmod.zip`.
3. Перейдите в **Дополнения → Модификаторы** и нажмите **Обновить**.
4. В **Дополнения → Шаблоны** установите и включите NORDIC.
5. Заполните настройки темы.
6. В **Система → Настройки** выберите тему NORDIC.

OCMOD автоматически добавляет настройки темы в контроллер шапки — ручное редактирование ядра не требуется.
