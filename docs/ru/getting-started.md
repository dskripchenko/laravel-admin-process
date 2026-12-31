---
title: Быстрый старт
locale: ru
status: stable
---

# Быстрый старт

## 1. Установка

```bash
composer require dskripchenko/laravel-admin-process
```

Пакет зависит от `dskripchenko/laravel-process-engine`; если движок в
приложении новый, опубликуйте его конфиг и выполните его миграции
(см. [руководство по установке движка](https://github.com/dskripchenko/laravel-process-engine/blob/main/docs/ru/installation.md)):

```bash
php artisan vendor:publish --tag=process-engine-config
php artisan migrate
```

Сервис-провайдер подключается автоматически и регистрирует плагин в
`config('admin.plugins')`.

## 2. Выдайте права

Ключи появляются в редакторе ролей панели в группе **Процессы**:

| Ключ | Для кого |
|---|---|
| `admin.process.instances.view` | все, кто следит за процессами |
| `admin.process.incidents.view` | поддержка |
| `admin.process.operate` | операторы: рутинные действия |
| `admin.process.manage` | старшие операторы: действия в обход логики процесса |

У суперадминистратора (`*`) есть все права.

## 3. Откройте панель

**Процессы → Экземпляры процессов** показывает все экземпляры. Клик по ID
открывает страницу экземпляра. На дашборде появляется карточка **Процессы**.

## 4. Необязательно: конфиг

```bash
php artisan vendor:publish --tag=admin-process-config
```

```php
// config/admin-process.php
return [
    'refresh' => [
        'list' => 15,    // seconds; 0 turns the lists' auto-refresh off
        'flow' => 5,     // the diagram's poll, at least 1
        'widget' => 60,  // the dashboard card
    ],
    'journal_limit' => 200, // latest journal entries on the page
];
```

## 5. Индикатор в верхней панели и маскот

Экземпляр, который ждёт оператора, находит только тот, кто смотрит. Поэтому пакет
выводит открытые инциденты в верхней панели: предупреждение от
`health.incidents.warning` штук (по умолчанию 1), ошибка от
`health.incidents.failing` (10). Пороги те же, что у проверки здоровья. Пока
инцидентов нет, панель индикатор прячет. Клик ведёт к **Инцидентам процессов**,
а закрытый инцидент в счёт больше не входит.

Индикатор видят только люди с правом `admin.process.incidents.view`. Остальным
пакет отвечает `ok` и движок для них не опрашивает.

Ключ `admin.process` слышат фронтенд-плагины в событии `status:change` (ядро
1.85 и новее). Если установлен [маскот](https://github.com/dskripchenko/laravel-admin-mascot),
на персонаже виден значок, пока статус не `ok`, если администратор не выключил
эту реакцию, а в меню по клику появляется пункт «Ждут оператора». Маскот указан
в `composer.json` как предложение (`suggest`), а не как требование: без него
ничего не меняется.

```php
// config/admin-process.php
'indicator' => ['enabled' => true], // false убирает индикатор
'mascot_menu' => true,              // false убирает пункт из меню маскота
```
