---
title: Getting started
locale: en
status: stable
---

# Getting started

## 1. Install

```bash
composer require dskripchenko/laravel-admin-process
```

The pack depends on `dskripchenko/laravel-process-engine`; if the engine is
new to the application, publish its config and run its migrations
(see [the engine's installation guide](https://github.com/dskripchenko/laravel-process-engine/blob/main/docs/en/installation.md)):

```bash
php artisan vendor:publish --tag=process-engine-config
php artisan migrate
```

The service provider is discovered automatically and registers the plugin in
`config('admin.plugins')`.

## 2. Grant the permissions

The keys appear in the panel's role editor under **Processes**:

| Key | For |
|---|---|
| `admin.process.instances.view` | everyone who follows processes |
| `admin.process.incidents.view` | support |
| `admin.process.operate` | operators: routine actions |
| `admin.process.manage` | senior operators: actions that bypass the process logic |

A super admin (`*`) has them all.

## 3. Open the panel

**Processes → Process instances** lists every instance. A click on the ID
opens the instance page. The dashboard gets a **Processes** card.

## 4. Optional: the config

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

## 5. The top-bar indicator and the mascot

An instance that waits for an operator is found only by somebody who looks. So
the pack puts the open incidents in the top bar of the panel: a warning from
`health.incidents.warning` of them (1 by default), an error from
`health.incidents.failing` (10), the same thresholds as the health check. The
panel hides the indicator while there are none. A click leads to **Process
incidents**; resolving an incident removes it from the count.

Only people who hold `admin.process.incidents.view` see it. Everybody else is
told `ok`, and the engine is not asked for them.

The key `admin.process` is what frontend plugins hear in the `status:change`
event of the panel (core 1.85 or newer). With
[the mascot](https://github.com/dskripchenko/laravel-admin-mascot) installed,
the character wears a badge while the status is not `ok`, unless the
administrator switched that reaction off, and the pack adds "Waiting for an
operator" to the menu that opens on a click. The mascot is a suggestion in
`composer.json`, not a requirement: without it nothing changes.

```php
// config/admin-process.php
'indicator' => ['enabled' => true], // false removes the indicator
'mascot_menu' => true,              // false keeps the item out of the mascot's menu
```
