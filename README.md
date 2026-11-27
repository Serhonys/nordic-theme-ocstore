# Тема NORDIC для ocStore 3

Полноценная интеграция шапки из прототипа студии.

## Установка

1. Скопируйте файлы в соответствующие папки на сервере.
2. В админке: **Дополнения → Шаблоны** → установите NORDIC → включите.
3. Заполните настройки ( телефон, график, промо, город ).
4. В **Система → Настройки** выберите тему NORDIC.

## Передача данных в хедер

В контроллере каталога ( или через OCMOD / событие ) добавьте в `$data`:

```php
$data['theme_nordic_phone'] = $this->config->get('theme_nordic_phone');
$data['theme_nordic_schedule'] = $this->config->get('theme_nordic_schedule');
$data['theme_nordic_promo'] = $this->config->get('theme_nordic_promo');
$data['theme_nordic_city'] = $this->config->get('theme_nordic_city');
$data['theme_nordic_header_phone'] = $this->config->get('theme_nordic_header_phone');
```

Затем в `header.twig` они уже используются.

## Следующие шаги

- Мега-меню ( модуль )
- Живой поиск
- Мини-корзина
